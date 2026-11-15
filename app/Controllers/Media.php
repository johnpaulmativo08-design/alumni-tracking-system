<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Serves alumni photos from writable/uploads (outside the web root) to signed-in users who may
 * see them: the owner, staff with alumni.view, or other alumni when the owner is listed in the
 * directory.
 */
class Media extends BaseController
{
    public function photo(int $profileId): ResponseInterface
    {
        $p = db_connect()->table('alumni_profiles')->select('user_id, photo_path, privacy_show_in_directory, verification_status')
            ->where('id', $profileId)->where('deleted_at', null)->get()->getRow();
        if (! $p || ! $p->photo_path) {
            throw PageNotFoundException::forPageNotFound();
        }

        $user    = auth()->user();
        $allowed = (int) $p->user_id === (int) $user->id
            || $user->can('alumni.view')
            || ($user->inGroup('alumni') && $p->privacy_show_in_directory && $p->verification_status === 'verified');

        $path = realpath(WRITEPATH . 'uploads/' . $p->photo_path);
        if (! $allowed || ! $path || ! str_starts_with($path, realpath(WRITEPATH . 'uploads/photos'))) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($path) ?: 'application/octet-stream')
            ->setHeader('Cache-Control', 'private, max-age=86400')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($path));
    }
}
