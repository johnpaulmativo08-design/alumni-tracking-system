<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni stories (editorial content for the website and portal). One story can be featured.
 */
class Stories extends BaseController
{
    public function index(): string
    {
        return view('admin/stories/index', ['title' => 'Alumni stories',
            'rows' => db_connect()->table('alumni_stories s')->select('s.*, p.code AS program')->join('programs p', 'p.id = s.program_id', 'left')
                ->orderBy('s.is_featured', 'DESC')->orderBy('s.updated_at', 'DESC')->get()->getResult()]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/stories/form', [
            'title' => $id ? 'Edit story' : 'New story', 's' => $id ? $this->find($id) : null,
            'programs' => array_column(db_connect()->table('programs')->orderBy('code')->get()->getResultArray(), 'name', 'id'),
        ]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        $old   = $id ? $this->find($id) : null;
        $rules = [
            'title'       => 'required|max_length[200]',
            'excerpt'     => 'required|max_length[300]',
            'body'        => 'required|min_length[50]',
            'person_name' => 'permit_empty|max_length[120]',
            'person_role' => 'permit_empty|max_length[160]',
            'program_id'  => 'permit_empty|is_not_unique[programs.id]',
            'batch_year'  => 'permit_empty|is_natural|greater_than[1949]|less_than_equal_to[' . date('Y') . ']',
            'status'      => 'required|in_list[draft,published]',
            'image'       => 'permit_empty|is_image[image]|max_size[image,3072]|mime_in[image,image/jpeg,image/png,image/webp]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('field_errors', $this->validator->getErrors())->with('error', 'Please fix the highlighted fields.');
        }
        $p    = fn ($k) => ($v = trim((string) $this->request->getPost($k))) === '' ? null : $v;
        $now  = date('Y-m-d H:i:s');
        $data = [
            'title' => $p('title'), 'excerpt' => $p('excerpt'), 'body' => $p('body'), 'person_name' => $p('person_name'), 'person_role' => $p('person_role'),
            'program_id' => $p('program_id'), 'batch_year' => $p('batch_year'), 'status' => $p('status'),
            'is_featured' => (int) $this->request->getPost('is_featured'), 'updated_at' => $now,
            'published_at' => $p('status') === 'published' ? ($old->published_at ?? $now) : null,
        ];
        $img = $this->request->getFile('image');
        if ($img && $img->isValid() && ! $img->hasMoved()) {
            $dir = FCPATH . 'uploads/stories';
            is_dir($dir) || mkdir($dir, 0775, true);
            $name = $img->getRandomName();
            $img->move($dir, $name);
            $data['image_path'] = $name;
            if ($old && $old->image_path && is_file($dir . '/' . basename($old->image_path))) {
                @unlink($dir . '/' . basename($old->image_path));
            }
        }
        $db = db_connect();
        $db->transStart();
        if ($data['is_featured']) {
            $db->table('alumni_stories')->where('id !=', $id ?? 0)->update(['is_featured' => 0]);
        }
        if ($id) {
            $db->table('alumni_stories')->where('id', $id)->update($data);
        } else {
            $data['slug'] = $this->slug($data['title']);
            $db->table('alumni_stories')->insert($data + ['created_by' => auth()->id(), 'created_at' => $now]);
            $id = (int) $db->insertID();
        }
        $db->transComplete();
        Audit::log('story.save', 'alumni_stories', $id, ['status' => $data['status']]);

        return redirect()->to('admin/stories')->with('message', 'Story saved.');
    }

    public function delete(int $id): RedirectResponse
    {
        $s = $this->find($id);
        if ($s->image_path && is_file(FCPATH . 'uploads/stories/' . basename($s->image_path))) {
            @unlink(FCPATH . 'uploads/stories/' . basename($s->image_path));
        }
        db_connect()->table('alumni_stories')->where('id', $id)->delete();
        Audit::log('story.delete', 'alumni_stories', $id);

        return redirect()->to('admin/stories')->with('message', 'Story deleted.');
    }

    private function slug(string $title): string
    {
        $base = url_title($title, '-', true) ?: 'story';
        $slug = $base;
        for ($i = 2; db_connect()->table('alumni_stories')->where('slug', $slug)->countAllResults(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }

    private function find(int $id): object
    {
        $s = db_connect()->table('alumni_stories')->where('id', $id)->get()->getRow();
        if (! $s) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $s;
    }
}
