<?php

namespace App\Controllers;

use App\Models\AccountModel;
use App\Models\DepartmentModel;
use App\Models\SystemLogModel;

class Users extends BaseController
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

    public function management2()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Check if user is admin or dev
        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        try {
            // Get search parameter
            $searchTerm = $this->request->getGet('search') ?? '';
            
            // Determine if dev users should be included based on current user role
            $includeDevUsers = ($this->session->get('role') === 'dev');
            $users = $this->accountModel->getUsersWithDepartments($searchTerm, '', '', $includeDevUsers);
            
            // Get current user ID
            $currentUserId = $this->session->get('user_id');
            
            // Filter out current user
            $filteredUsers = [];
            foreach ($users as $user) {
                // Skip the currently logged-in user
                if ($user['id'] == $currentUserId) {
                    continue;
                }
                
                $filteredUsers[] = $user;
            }
            
            $users = $filteredUsers;
            
            // Get limit from request with default
            $limit = $this->request->getGet('limit') ?? 250; // Default to 250
            
            // Enforce maximum limit of 100
            if ($limit > 100) {
                $limit = 100;
            }
            
            $users = array_slice($users, 0, $limit);
            
            // Get departments and sort them alphabetically
            $allDepartments = $this->departmentModel->findAll();
            usort($allDepartments, function($a, $b) {
                return strcmp($a['office_name'], $b['office_name']);
            });
            
            $data = [
                'title' => 'User Management',
                'users' => $users,
                'departments' => $allDepartments
            ];
        } catch (\Exception $e) {
            log_message('error', 'User Management Error: ' . $e->getMessage());
            return redirect()->to('/dashboard')->with('error', 'Error loading user management page: ' . $e->getMessage());
        }

        return view('Admin/users_management2', $data);
    }

    public function data()
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        $search = $this->request->getPost('search')['value'] ?? '';
        $roleFilter = $this->request->getPost('role_filter') ?? '';
        $statusFilter = $this->request->getPost('status_filter') ?? '';

        $users = $this->accountModel->getUsersWithDepartments($search, $roleFilter, $statusFilter);

        return $this->response->setJSON([
            'data' => $users,
            'recordsTotal' => count($users),
            'recordsFiltered' => count($users)
        ]);
    }

    public function get($id)
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        $user = $this->accountModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $user
        ]);
    }

    public function create()
    {
        // Add CORS headers for debugging
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'POST, GET, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type');
        
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        // Debug: Log all POST data
        log_message('debug', 'POST data received: ' . json_encode($this->request->getPost()));
        
        // Validate required fields
        $rules = [
            'first_name' => 'required|max_length[100]',
            'last_name' => 'required|max_length[100]',
            'employee_number' => 'required|max_length[100]|is_unique[account.employee_number]',
            'password' => 'required|min_length[6]',
            'role' => 'required|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Validation failed: ' . json_encode($validationErrors));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validationErrors
            ]);
        }

        // Check role restrictions - only dev can create admin/dev users
        $requestedRole = $this->request->getPost('role');
        $currentUserRole = $this->session->get('role');
        
        if ($currentUserRole === 'admin' && $requestedRole !== 'employee') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Admin users can only create employee accounts'
            ]);
        }

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'middle_name' => $this->request->getPost('middle_name') ?: null,
            'suffix' => $this->request->getPost('suffix') ?: null,
            'employee_number' => $this->request->getPost('employee_number'),
            'birthday' => $this->request->getPost('birthday') ?: null,
            'password' => $this->request->getPost('password'), // Let AccountModel handle hashing
            'role' => $this->request->getPost('role'),
            'department_id' => $this->request->getPost('department_id') ?: null
        ];

        // Log the data being inserted for debugging
        log_message('debug', 'Attempting to create user with data: ' . json_encode($data));
        
        // Test database connection
        try {
            $db = \Config\Database::connect();
            if (!$db->connID) {
                throw new \Exception('Database connection failed');
            }
            log_message('debug', 'Database connection successful');
        } catch (\Exception $dbError) {
            log_message('error', 'Database connection error: ' . $dbError->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database connection failed: ' . $dbError->getMessage()
            ]);
        }

        try {
            if ($this->accountModel->insert($data)) {
                $userId = $this->accountModel->getInsertID();
                
                // Log the successful creation (with error handling)
                try {
                    $this->systemLogModel->logActivity('user_created', 'User created: ' . $data['first_name'] . ' ' . $data['last_name'], $this->session->get('user_id'));
                } catch (\Exception $logError) {
                    // Don't fail user creation if logging fails
                    log_message('warning', 'Failed to log user creation activity: ' . $logError->getMessage());
                }
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User created successfully',
                    'user_id' => $userId
                ]);
            }

            // Get detailed error information
            $errors = $this->accountModel->errors();
            $errorMessage = 'User creation failed';
            
            if ($errors) {
                $errorMessage .= ': ' . implode(', ', $errors);
            }
            
            // Log the error for debugging
            log_message('error', 'User creation failed: ' . $errorMessage . ' | Data: ' . json_encode($data));
            
            return $this->response->setJSON([
                'success' => false,
                'message' => $errorMessage,
                'errors' => $errors
            ]);
            
        } catch (\Exception $e) {
            // Log the exception for debugging
            log_message('error', 'User creation exception: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error occurred: ' . $e->getMessage(),
                'errors' => ['exception' => $e->getMessage()]
            ]);
        }
    }

    // Simple test method for debugging
    public function test()
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Users controller is working',
            'session_user' => $this->session->get('user_id'),
            'session_role' => $this->session->get('role')
        ]);
    }

    public function update($id)
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        $user = $this->accountModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        // Validate the input data with custom rules for update
        $rules = [
            'first_name' => 'required|max_length[100]',
            'last_name' => 'required|max_length[100]',
            'middle_name' => 'permit_empty|max_length[100]',
            'suffix' => 'permit_empty|max_length[100]',
            'employee_number' => "required|max_length[100]|is_unique[account.employee_number,id,{$id}]",
            'role' => 'required|max_length[100]',
            'department_id' => 'permit_empty|integer'
        ];
        
        $messages = [
            'employee_number' => [
                'required' => 'Employee number is required.',
                'is_unique' => 'This employee number is already in use by another user. Please use a different employee number.'
            ]
        ];
        
        // Add password validation only if password is provided
        if ($this->request->getPost('password')) {
            $rules['password'] = 'required|min_length[6]';
        }
        
        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }
        
        // Debug: Log all POST data
        log_message('debug', 'User Update POST data: ' . json_encode($this->request->getPost()));
        
        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'middle_name' => $this->request->getPost('middle_name') ?: null,
            'suffix' => $this->request->getPost('suffix') ?: null,
            'employee_number' => $this->request->getPost('employee_number'),
            'birthday' => $this->request->getPost('birthday') ?: null,
            'role' => $this->request->getPost('role'),
            'department_id' => $this->request->getPost('department_id') ?: null
        ];
        
        // Debug: Log the data being updated
        log_message('debug', 'User Update data: ' . json_encode($data));

        // Only update password if provided
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password'); // Let AccountModel handle hashing
        }

        // Skip model validation since we already validated above
        $this->accountModel->skipValidation(true);
        $updateResult = $this->accountModel->update($id, $data);
        
        // Debug: Log update result
        log_message('debug', 'User Update result: ' . ($updateResult ? 'success' : 'failed'));
        
        if ($updateResult) {
            $this->systemLogModel->logActivity(
                'user_updated', 
                'User updated: ' . $data['first_name'] . ' ' . $data['last_name'], 
                $this->session->get('user_id'), 
                $id
            );
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User updated successfully'
            ]);
        } else {
            // Debug: Log any model errors
            $errors = $this->accountModel->errors();
            log_message('debug', 'User Update errors: ' . json_encode($errors));
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'User update failed'
        ]);
    }

    public function delete($id)
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        // Prevent deleting own account
        if ($id == $this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete your own account'
            ]);
        }

        $user = $this->accountModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        // Prevent admin from deleting another admin (only dev can delete admin)
        $currentUserRole = $this->session->get('role');
        if ($currentUserRole === 'admin' && $user['role'] === 'admin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Admins cannot delete other admin accounts'
            ]);
        }

        // Archive user instead of deleting
        $archiveModel = new \App\Models\ArchiveModel();
        
        // Archive the user data
        if ($archiveModel->archiveUser($user, $this->session->get('user_id'), 'User deleted by admin')) {
            // Now delete from the main account table
            if ($this->accountModel->delete($id)) {
                // Log as "deleted" in system logs
                $this->systemLogModel->logActivity(
                    'user_deleted', 
                    'User deleted: ' . $user['first_name'] . ' ' . $user['last_name'], 
                    $this->session->get('user_id'), 
                    $id
                );
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'User deletion failed'
        ]);
    }

    // Note: toggleStatus method removed since status field doesn't exist in database yet

    /**
     * Create staff user (admin can only create staff)
     */
    public function createEmployee()
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        // Validate required fields
        $rules = [
            'first_name' => 'required|max_length[100]',
            'last_name' => 'required|max_length[100]',
            'employee_number' => 'required|max_length[100]|is_unique[account.employee_number]',
            'password' => 'required|min_length[6]',
            'role' => 'required|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Validation failed: ' . json_encode($validationErrors));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validationErrors
            ]);
        }

        // Get role from form submission (can be 'staff' or 'admin')
        $requestedRole = $this->request->getPost('role');
        
        // Validate that the role is either 'staff' or 'admin'
        if (!in_array($requestedRole, ['staff', 'admin'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid role selected. Please select either Staff or Admin.'
            ]);
        }

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'middle_name' => $this->request->getPost('middle_name') ?: null,
            'suffix' => $this->request->getPost('suffix') ?: null,
            'employee_number' => $this->request->getPost('employee_number'),
            'birthday' => $this->request->getPost('birthday') ?: null,
            'password' => $this->request->getPost('password'),
            'role' => $requestedRole,
            'department_id' => $this->request->getPost('department_id') ?: null
        ];

        if ($this->accountModel->insert($data)) {
            $userId = $this->accountModel->getInsertID();
            
            // Log the activity
            $this->systemLogModel->logActivity('user_created', 'Staff user created', $this->session->get('user_id'), [
                'created_user_id' => $userId,
                'created_user_name' => $data['first_name'] . ' ' . $data['last_name'],
                'role' => $data['role']
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Staff user created successfully',
                'user_id' => $userId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create staff user'
            ]);
        }
    }

    /**
     * Create admin user (admin and dev users can create admin accounts)
     */
    public function createAdmin()
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Only admin and dev users can create admin accounts.'
            ]);
        }

        // Validate required fields
        $rules = [
            'first_name' => 'required|max_length[100]',
            'last_name' => 'required|max_length[100]',
            'employee_number' => 'required|max_length[100]|is_unique[account.employee_number]',
            'password' => 'required|min_length[6]',
            'role' => 'required|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            $validationErrors = $this->validator->getErrors();
            log_message('error', 'Validation failed: ' . json_encode($validationErrors));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validationErrors
            ]);
        }

        // Automatically set role to admin
        $requestedRole = 'admin';

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'middle_name' => $this->request->getPost('middle_name') ?: null,
            'suffix' => $this->request->getPost('suffix') ?: null,
            'employee_number' => $this->request->getPost('employee_number'),
            'birthday' => $this->request->getPost('birthday') ?: null,
            'password' => $this->request->getPost('password'),
            'role' => $requestedRole,
            'department_id' => null // Admin/dev users don't need departments
        ];

        if ($this->accountModel->insert($data)) {
            $userId = $this->accountModel->getInsertID();
            
            // Log the activity
            $this->systemLogModel->logActivity('user_created', 'Admin user created', $this->session->get('user_id'), [
                'created_user_id' => $userId,
                'created_user_name' => $data['first_name'] . ' ' . $data['last_name'],
                'role' => $data['role']
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Admin user created successfully',
                'user_id' => $userId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create admin user'
            ]);
        }
    }

    /**
     * View archived users page (dev only)
     */
    public function archive()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Only dev users can view archived users
        if ($this->session->get('role') !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        try {
            $archiveModel = new \App\Models\ArchiveModel();
            
            // Get search parameter
            $searchTerm = $this->request->getGet('search') ?? '';
            
            // Get archived users with optional search
            if (!empty($searchTerm)) {
                // Search in database
                $archivedUsers = $archiveModel
                    ->select('archives.*, department.office_name as department_name')
                    ->join('department', 'department.id = archives.department_id', 'left')
                    ->groupStart()
                        ->like('archives.first_name', $searchTerm)
                        ->orLike('archives.last_name', $searchTerm)
                        ->orLike('archives.middle_name', $searchTerm)
                        ->orLike('archives.employee_number', $searchTerm)
                        ->orLike('department.office_name', $searchTerm)
                    ->groupEnd()
                    ->orderBy('archives.archived_at', 'DESC')
                    ->findAll();
            } else {
                $archivedUsers = $archiveModel->getArchivedUsers();
            }

            // Get user who archived each record
            foreach ($archivedUsers as &$archivedUser) {
                $archivedBy = $this->accountModel->find($archivedUser['archived_by']);
                $archivedUser['archived_by_name'] = $archivedBy 
                    ? $archivedBy['first_name'] . ' ' . $archivedBy['last_name']
                    : 'Unknown';
            }

            $data = [
                'title' => 'User Archive',
                'archivedUsers' => $archivedUsers
            ];

            return view('Dev/users_archive', $data);
        } catch (\Exception $e) {
            log_message('error', 'User Archive Error: ' . $e->getMessage());
            return redirect()->to('/dashboard')->with('error', 'Error loading archived users: ' . $e->getMessage());
        }
    }

    /**
     * Restore archived user (dev only)
     */
    public function restore($archiveId)
    {
        if (!$this->session->get('user_id') || $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Only dev users can restore archived users.'
            ]);
        }

        try {
            $archiveModel = new \App\Models\ArchiveModel();
            $archivedUser = $archiveModel->find($archiveId);

            if (!$archivedUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Archived user not found'
                ]);
            }

            // Check if user already exists in account table
            $existingUser = $this->accountModel->where('employee_number', $archivedUser['employee_number'])->first();
            if ($existingUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User with this employee number already exists'
                ]);
            }

            // Restore user to account table
            $restoreData = [
                'first_name' => $archivedUser['first_name'],
                'last_name' => $archivedUser['last_name'],
                'middle_name' => $archivedUser['middle_name'],
                'suffix' => $archivedUser['suffix'],
                'employee_number' => $archivedUser['employee_number'],
                'birthday' => $archivedUser['birthday'],
                'password' => 'password123', // Will be hashed by model
                'role' => $archivedUser['role'],
                'department_id' => $archivedUser['department_id']
            ];

            // Skip validation since we're restoring a previously valid user
            $this->accountModel->skipValidation(true);
            
            if ($this->accountModel->insert($restoreData)) {
                // Delete from archive
                $archiveModel->delete($archiveId);

                // Log the activity
                $this->systemLogModel->logActivity(
                    'user_restored',
                    'User restored from archive: ' . $archivedUser['first_name'] . ' ' . $archivedUser['last_name'],
                    $this->session->get('user_id')
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User restored successfully. Default password: password123'
                ]);
            } else {
                // Get detailed error information
                $errors = $this->accountModel->errors();
                $errorMessage = 'Failed to restore user';
                
                if ($errors) {
                    $errorMessage .= ': ' . implode(', ', $errors);
                }
                
                log_message('error', 'User restore failed: ' . $errorMessage . ' | Data: ' . json_encode($restoreData));
                
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => $errors
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'User Restore Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error restoring user: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Toggle account status (activate/deactivate)
     */
    public function toggleStatus($id)
    {
        if (!$this->session->get('user_id') || ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev')) {
            log_message('error', 'Toggle Status - Access denied for user: ' . ($this->session->get('user_id') ?? 'not logged in'));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied'
            ]);
        }

        // Prevent toggling own account status
        if ($id == $this->session->get('user_id')) {
            log_message('error', 'Toggle Status - User tried to toggle own account: ' . $id);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot change your own account status'
            ]);
        }

        $user = $this->accountModel->find($id);
        if (!$user) {
            log_message('error', 'Toggle Status - User not found: ' . $id);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        // Get current status or default to 'active'
        $currentStatus = $user['account_status'] ?? 'active';
        $newStatus = ($currentStatus === 'active') ? 'deactivated' : 'active';

        log_message('debug', 'Toggle Status - User ID: ' . $id . ', Current Status: ' . $currentStatus . ', New Status: ' . $newStatus);

        // Skip validation for status updates
        $this->accountModel->skipValidation(true);

        try {
            $updateResult = $this->accountModel->update($id, ['account_status' => $newStatus]);
            
            if ($updateResult) {
                $actionText = ($newStatus === 'deactivated') ? 'deactivated' : 'activated';
                
                $this->systemLogModel->logActivity(
                    'account_status_changed',
                    'User account ' . $actionText . ': ' . $user['first_name'] . ' ' . $user['last_name'],
                    $this->session->get('user_id'),
                    $id
                );

                log_message('info', 'Toggle Status - Success: User ' . $id . ' ' . $actionText);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Account ' . $actionText . ' successfully',
                    'new_status' => $newStatus
                ]);
            }

            // Get model errors if update failed
            $errors = $this->accountModel->errors();
            $errorMessage = 'Failed to update account status';
            if (!empty($errors)) {
                $errorMessage .= ': ' . implode(', ', $errors);
            }
            
            log_message('error', 'Toggle Status - Update failed for user ' . $id . ': ' . $errorMessage);

            return $this->response->setJSON([
                'success' => false,
                'message' => $errorMessage
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Toggle Status - Exception: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }
}
