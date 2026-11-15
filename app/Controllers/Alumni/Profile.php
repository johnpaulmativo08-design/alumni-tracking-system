<?php

namespace App\Controllers\Alumni;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * The alumnus edits contact details, address, photo and privacy choices.
 * Name, student number, program and batch come from the Registrar and are read-only here.
 */
class Profile extends AlumniController
{
    public function edit(): string|RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }

        return view('alumni/profile', ['title' => 'My profile', 'profile' => $profile]);
    }

    public function update(): RedirectResponse
    {
        if (! $profile = $this->profile()) {
            return $this->noProfile();
        }

        $opts  = config('Alumni');
        $rules = [
            'civil_status'              => 'required|in_list[' . implode(',', array_keys($opts->civilStatus)) . ']',
            'contact_no'                => 'permit_empty|max_length[20]|regex_match[/^[0-9+()\- ]{7,20}$/]',
            'address'                   => 'permit_empty|max_length[255]',
            'city'                      => 'permit_empty|max_length[80]',
            'province'                  => 'permit_empty|max_length[80]',
            'country'                   => 'required|max_length[80]',
            'privacy_show_in_directory' => 'permit_empty|in_list[0,1]',
            'privacy_show_contact'      => 'permit_empty|in_list[0,1]',
            'privacy_public'            => 'permit_empty|in_list[0,1]',
            'headline'                  => 'permit_empty|max_length[160]',
            'photo'                     => 'permit_empty|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpeg,image/png,image/webp]|max_dims[photo,4000,4000]',
        ];
        $messages = ['contact_no' => ['regex_match' => 'Use digits only, e.g. 0917 123 4567.']];

        if (! $this->validate($rules, $messages)) {
            return $this->invalid($this->validator->getErrors());
        }

        $data = [
            'civil_status'              => $this->request->getPost('civil_status'),
            'contact_no'                => trim((string) $this->request->getPost('contact_no')) ?: null,
            'address'                   => trim((string) $this->request->getPost('address')) ?: null,
            'city'                      => trim((string) $this->request->getPost('city')) ?: null,
            'province'                  => trim((string) $this->request->getPost('province')) ?: null,
            'country'                   => trim((string) $this->request->getPost('country')),
            'privacy_show_in_directory' => (int) $this->request->getPost('privacy_show_in_directory'),
            'privacy_show_contact'      => (int) $this->request->getPost('privacy_show_contact'),
            'privacy_public'            => (int) $this->request->getPost('privacy_public'),
            'headline'                  => trim((string) $this->request->getPost('headline')) ?: null,
            'updated_at'                => date('Y-m-d H:i:s'),
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $dir  = WRITEPATH . 'uploads/photos';
            $name = $photo->getRandomName();
            $photo->move($dir, $name);
            $data['photo_path'] = 'photos/' . $name;
            if ($profile->photo_path && is_file(WRITEPATH . 'uploads/' . $profile->photo_path)) {
                @unlink(WRITEPATH . 'uploads/' . $profile->photo_path);
            }
        }

        db_connect()->table('alumni_profiles')->where('id', $profile->id)->update($data);

        return redirect()->to('alumni/profile')->with('message', 'Profile saved.');
    }
}
