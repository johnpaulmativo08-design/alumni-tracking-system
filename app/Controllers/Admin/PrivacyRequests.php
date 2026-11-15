<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Data Protection Officer queue for alumni correction/deletion requests.
 * Completing a deletion removes the profile and career records, keeps anonymous survey totals,
 * and disables the login.
 */
class PrivacyRequests extends BaseController
{
    public function index(): string
    {
        return view('admin/privacy/index', [
            'title' => 'Privacy requests',
            'rows'  => db_connect()->table('privacy_requests pr')
                ->select('pr.*, ai.secret AS email, ap.id AS alumni_id, ap.first_name, ap.last_name, ap.student_no')
                ->join('auth_identities ai', "ai.user_id = pr.user_id AND ai.type = 'email_password'", 'left')
                ->join('alumni_profiles ap', 'ap.user_id = pr.user_id', 'left')
                ->orderBy("FIELD(pr.status, 'pending', 'completed', 'declined')", '', false)->orderBy('pr.created_at', 'DESC')->limit(200)->get()->getResult(),
        ]);
    }

    public function resolve(int $id, string $action): RedirectResponse
    {
        $db = db_connect();
        $r  = $db->table('privacy_requests')->where('id', $id)->where('status', 'pending')->get()->getRow();
        if (! $r) {
            throw PageNotFoundException::forPageNotFound();
        }
        $note = mb_substr(trim((string) $this->request->getPost('note')), 0, 255) ?: null;
        $now  = date('Y-m-d H:i:s');

        $db->transStart();
        if ($action === 'complete' && $r->type === 'deletion') {
            $ap = $db->table('alumni_profiles')->where('user_id', $r->user_id)->get()->getRow();
            if ($ap) {
                foreach (['employment_records', 'further_education', 'eligibilities', 'event_rsvps'] as $t) {
                    $db->table($t)->where('alumni_id', $ap->id)->delete();
                }
                if ($ap->photo_path && is_file(WRITEPATH . 'uploads/' . $ap->photo_path)) {
                    @unlink(WRITEPATH . 'uploads/' . $ap->photo_path);
                }
                // Keep the row (survey responses reference it) but strip personal data
                $db->table('alumni_profiles')->where('id', $ap->id)->update([
                    'first_name' => 'Deleted', 'last_name' => 'Alumnus', 'middle_name' => null, 'contact_no' => null, 'address' => null,
                    'city' => null, 'province' => null, 'photo_path' => null, 'privacy_show_in_directory' => 0, 'privacy_show_contact' => 0,
                    'deleted_at' => $now, 'updated_at' => $now,
                ]);
            }
            $user = auth()->getProvider()->findById($r->user_id);
            if ($user) {
                $user->ban('Account deleted at the owner\'s request.');
                $db->table('auth_identities')->where('user_id', $r->user_id)->update(['secret' => 'deleted-' . $r->user_id . '@invalid', 'secret2' => null]);
                $db->table('user_oauth')->where('user_id', $r->user_id)->delete();
            }
        }
        $db->table('privacy_requests')->where('id', $id)->update([
            'status' => $action === 'complete' ? 'completed' : 'declined', 'resolved_by' => auth()->id(), 'resolved_at' => $now, 'note' => $note,
        ]);
        $db->transComplete();
        Audit::log('privacy.' . $action, 'privacy_requests', $id, ['type' => $r->type]);

        return redirect()->to('admin/privacy-requests')->with('message', $action === 'complete' ? 'Request completed.' : 'Request declined.');
    }
}
