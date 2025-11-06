<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\SystemLogModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $accountModel;
    protected $systemLogModel;
    protected $session;

    public function __construct()
    {
        $this->accountModel = new AccountModel();
        $this->systemLogModel = new SystemLogModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if ($this->session->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'employee_number' => 'required|min_length[3]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $employeeNumber = $this->request->getPost('employee_number');
        $password = $this->request->getPost('password');

        $user = $this->accountModel->getByEmployeeNumber($employeeNumber);

        if (!$user || !$this->accountModel->verifyPassword($password, $user['password'])) {
            $this->systemLogModel->logActivity('login_failed', 'Failed login attempt for employee number: ' . $employeeNumber, null, null, 'failed');
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid employee number or password'
            ]);
        }

        // Check if account is deactivated
        if (isset($user['account_status']) && $user['account_status'] === 'deactivated') {
            $this->systemLogModel->logActivity('login_failed', 'Login attempt on deactivated account: ' . $employeeNumber, null, null, 'failed');
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This account has been deactivated. Please contact an administrator.'
            ]);
        }

        // Set session data
        $sessionData = [
            'user_id' => $user['id'],
            'employee_number' => $user['employee_number'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'role' => $user['role'],
            'department_id' => $user['department_id']
        ];

        $this->session->set($sessionData);

        // Update last login timestamp
        $this->accountModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        // Log successful login with specific role description
        $role = $user['role'];
        $this->systemLogModel->logActivity('login', "An '{$role}' logged in successfully with employee number: {$employeeNumber}", $user['id']);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => base_url('/dashboard')
        ]);
    }

    public function logout()
    {
        $userId = $this->session->get('user_id');
        $employeeNumber = $this->session->get('employee_number');
        $role = $this->session->get('role');
        
        if ($userId) {
            $this->systemLogModel->logActivity('logout', "An '{$role}' logged out successfully with employee number: {$employeeNumber}", $userId);
        }

        $this->session->destroy();
        return redirect()->to('/auth');
    }

    public function register()
    {
        if ($this->session->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'first_name' => 'required|max_length[100]',
            'last_name' => 'required|max_length[100]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'employee_number' => 'required|is_unique[account.employee_number]',
            'role' => 'required|in_list[admin,dev,employee]',
            'department_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'middle_name' => $this->request->getPost('middle_name'),
            'suffix' => $this->request->getPost('suffix'),
            'birthday' => $this->request->getPost('birthday'),
            'employee_number' => $this->request->getPost('employee_number'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role'),
            'department_id' => $this->request->getPost('department_id')
        ];

        if ($this->accountModel->insert($data)) {
            $role = $data['role'];
            $this->systemLogModel->logActivity('user_registered', "A new '{$role}' registered with employee number: {$data['employee_number']}", $this->accountModel->getInsertID());
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Registration successful',
                'redirect' => base_url('/auth')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Registration failed'
        ]);
    }

    public function changePassword()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $userId = $this->session->get('user_id');
        $user = $this->accountModel->find($userId);
        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        if (!$this->accountModel->verifyPassword($currentPassword, $user['password'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Current password is incorrect'
            ]);
        }

        if ($this->accountModel->update($userId, ['password' => $newPassword])) {
            $role = $this->session->get('role');
            $this->systemLogModel->logActivity('password_changed', "A {$role} changed their password", $userId);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Password change failed'
        ]);
    }
}