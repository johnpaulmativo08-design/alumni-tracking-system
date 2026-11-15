<?php

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\RegisterController as ShieldRegister;
use App\Libraries\AlumniRegistration;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Validation\ValidationRules;

/**
 * Alumni self-registration. Same flow as Shield's, but instead of a username the graduate gives
 * their student number + birthdate (matched against the registrar's list) and must accept the
 * privacy notice. The profile itself is created in App\Libraries\AlumniRegistration.
 */
class RegisterController extends ShieldRegister
{
    public function registerAction(): RedirectResponse
    {
        AlumniRegistration::$pending = [
            'student_no' => (string) $this->request->getPost('student_no'),
            'birthdate'  => (string) $this->request->getPost('birthdate'),
            'ip'         => $this->request->getIPAddress(),
        ];

        return parent::registerAction();
    }

    protected function getValidationRules(): array
    {
        $rules = (new ValidationRules())->getRegistrationRules();
        unset($rules['username']);

        return [
            'student_no' => [
                'label'  => 'Student number',
                'rules'  => 'required|max_length[20]|regex_match[/^\d{4}-\d{5}$/]|graduate_match[birthdate]',
                'errors' => ['regex_match' => 'Student number must look like 2018-00123.'],
            ],
            'birthdate' => ['label' => 'Birthdate', 'rules' => 'required|valid_date[Y-m-d]'],
        ] + $rules + [
            'consent' => [
                'label'  => 'Privacy consent',
                'rules'  => 'required',
                'errors' => ['required' => 'Please agree to the Data Privacy Notice to continue.'],
            ],
        ];
    }
}
