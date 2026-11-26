<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function register()
    {
        return view('auth/register', [
            'title' => 'Sign Up - Submeter Billing System'
        ]);
    }

    public function registerSubmit()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'mother_name'      => 'required|min_length[2]|max_length[100]',
            'birthday'         => 'required|valid_date',
        ];

        $messages = [
            'password_confirm' => [
                'matches' => 'Password confirmation does not match the password.'
            ],
            'email' => [
                'is_unique' => 'That email address is already registered.'
            ],
            'mother_name' => [
                'required' => 'Secret Question 1 (Mother\'s First Name) is required.'
            ],
            'birthday' => [
                'required'   => 'Secret Question 2 (Birthday) is required.',
                'valid_date' => 'Please enter a valid birthday date.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $userData = [
            'name'        => trim($this->request->getPost('name')),
            'email'       => strtolower(trim($this->request->getPost('email'))),
            'password'    => $this->request->getPost('password'),
            'mother_name' => trim($this->request->getPost('mother_name')),
            'birthday'    => $this->request->getPost('birthday'),
        ];

            $role = 'user';
            $userData['role'] = $role;
            $userId = $userModel->insert($userData);

            if ($userId) {
                // Automatically initialize 1 electricity and 1 water main meter for this user
                $userModel->setupDefaultMeters($userId);

                // Log user in
                session()->set([
                    'userId'     => $userId,
                    'userName'   => $userData['name'],
                    'userEmail'  => $userData['email'],
                    'userRole'   => $role,
                    'isLoggedIn' => true,
                ]);

            return redirect()->to('/dashboard')->with('success', 'Account created successfully! Your Electricity and Water main meters are ready.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to register. Please try again.');
    }

    public function login()
    {
        return view('auth/login', [
            'title' => 'Sign In - Submeter Billing System'
        ]);
    }

    public function loginSubmit()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Make sure default meters exist (in case of legacy/imported user)
            $userModel->setupDefaultMeters($user['id']);

            session()->set([
                'userId'     => $user['id'],
                'userName'   => $user['name'],
                'userEmail'  => $user['email'],
                'userRole'   => $user['role'] ?? 'user',
                'isLoggedIn' => true,
            ]);

            return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . esc($user['name']) . '!');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password', [
            'title' => 'Reset Password - Submeter Billing System'
        ]);
    }

    public function forgotPasswordSubmit()
    {
        $rules = [
            'email'            => 'required|valid_email',
            'mother_name'      => 'required|min_length[2]',
            'birthday'         => 'required|valid_date',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'password_confirm' => [
                'matches' => 'Password confirmation does not match the new password.'
            ],
            'mother_name' => [
                'required' => 'Answer to Secret Question 1 (Mother\'s First Name) is required.'
            ],
            'birthday' => [
                'required'   => 'Answer to Secret Question 2 (Birthday) is required.',
                'valid_date' => 'Please provide a valid date for birthday.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email          = strtolower(trim($this->request->getPost('email')));
        $motherName     = trim($this->request->getPost('mother_name'));
        $birthday       = trim($this->request->getPost('birthday'));
        $newPassword    = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'No account found with that email address.');
        }

        if (empty($user['mother_name']) || empty($user['birthday'])) {
            return redirect()->back()->withInput()->with('error', 'Security questions are not configured for this account. Please contact an administrator.');
        }

        // Verify Secret Question 1: Mother's first name (case-insensitive)
        if (strcasecmp($motherName, trim($user['mother_name'])) !== 0) {
            return redirect()->back()->withInput()->with('error', 'Security verification failed: Mother\'s first name does not match our records.');
        }

        // Verify Secret Question 2: Birthday
        $formattedInputBday = date('Y-m-d', strtotime($birthday));
        $formattedDbBday    = date('Y-m-d', strtotime($user['birthday']));
        if ($formattedInputBday !== $formattedDbBday) {
            return redirect()->back()->withInput()->with('error', 'Security verification failed: Birthday does not match our records.');
        }

        // Update password (UserModel hashes password in beforeUpdate)
        $userModel->update($user['id'], [
            'password' => $newPassword,
        ]);

        return redirect()->to('/login')->with('success', 'Your password has been successfully reset! Please sign in with your new password.');
    }
}
