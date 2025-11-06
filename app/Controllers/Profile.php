<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\DepartmentModel;
use App\Models\SystemLogModel;

class Profile extends BaseController
{
    protected $accountModel;
    protected $departmentModel;
    protected $systemLogModel;
    protected $session;

    public function __construct()
    {
        $this->accountModel = new AccountModel();
        $this->departmentModel = new DepartmentModel();
        $this->systemLogModel = new SystemLogModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Get user information with department
        $user = $this->accountModel->getAccountWithDepartment($userId);

        // Get all departments for admin users
        $departments = [];
        if ($userRole === 'admin' || $userRole === 'dev') {
            $departments = $this->departmentModel->findAll();
            usort($departments, function($a, $b) {
                return strcmp($a['office_name'], $b['office_name']);
            });
        }

        $data = [
            'title' => 'Edit Profile',
            'user' => $user,
            'departments' => $departments,
            'userRole' => $userRole
        ];

        return view('profile/edit', $data);
    }

    public function update()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        try {
            // Get POST data
            $data = [];
            
            // Basic fields - always updatable
            $data['first_name'] = $this->request->getPost('first_name');
            $data['last_name'] = $this->request->getPost('last_name');
            $data['middle_name'] = $this->request->getPost('middle_name') ?: null;
            $data['suffix'] = $this->request->getPost('suffix') ?: null;
            $data['birthday'] = $this->request->getPost('birthday') ?: null;

            // Validate required fields
            if (empty($data['first_name']) || empty($data['last_name'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'First name and last name are required'
                ]);
            }

            // Admin/Dev can update additional fields
            if ($userRole === 'admin' || $userRole === 'dev') {
                $employeeNumber = $this->request->getPost('employee_number');
                $role = $this->request->getPost('role');
                $departmentId = $this->request->getPost('department_id');
                
                if (!empty($employeeNumber)) {
                    $data['employee_number'] = $employeeNumber;
                }
                if (!empty($role)) {
                    $data['role'] = $role;
                }
                if (!empty($departmentId)) {
                    $data['department_id'] = (int)$departmentId;
                }
            }

            // Handle password if provided
            $password = $this->request->getPost('password');
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Password must be at least 6 characters long'
                    ]);
                }
                $data['password'] = $password;
            }

            // Use Query Builder directly to bypass all model validation
            $db = \Config\Database::connect();
            $builder = $db->table('account');
            
            // Hash password if provided
            if (isset($data['password'])) {
                if (defined('PASSWORD_ARGON2ID')) {
                    $data['password'] = password_hash($data['password'], PASSWORD_ARGON2ID, [
                        'memory_cost' => 65536,
                        'time_cost' => 4,
                        'threads' => 3
                    ]);
                } else {
                    $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
                }
            }
            
            // Update the record
            $builder->where('id', $userId);
            $updateResult = $builder->update($data);

            if ($updateResult) {
                // Update session
                $this->session->set('first_name', $data['first_name']);
                $this->session->set('last_name', $data['last_name']);
                if (isset($data['role'])) {
                    $this->session->set('role', $data['role']);
                }
                if (isset($data['department_id'])) {
                    $this->session->set('department_id', $data['department_id']);
                }

                // Log activity
                try {
                    $this->systemLogModel->logActivity(
                        'profile_updated',
                        'User updated their profile',
                        $userId
                    );
                } catch (\Exception $e) {
                    log_message('error', 'Failed to log: ' . $e->getMessage());
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Profile updated successfully'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update profile. Please try again.'
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Profile update error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
