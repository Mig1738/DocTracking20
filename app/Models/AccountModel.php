<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table = 'account';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'last_name', 'first_name', 'middle_name', 'suffix', 'birthday',
        'employee_number', 'password', 'role', 'account_status', 'department_id', 'last_login'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'last_name' => 'required|max_length[100]',
        'first_name' => 'required|max_length[100]',
        'middle_name' => 'permit_empty|max_length[100]',
        'suffix' => 'permit_empty|max_length[100]',
        'birthday' => 'permit_empty|valid_date',
        'employee_number' => 'required|max_length[100]|is_unique[account.employee_number]',
        'password' => 'required|min_length[6]',
        'role' => 'required|max_length[100]',
        'department_id' => 'permit_empty|integer'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['hashPassword'];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Hash password before insert/update using Argon2
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            // Check if Argon2ID is available (PHP 7.2+)
            if (defined('PASSWORD_ARGON2ID')) {
                // Use Argon2ID for maximum security
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_ARGON2ID, [
                    'memory_cost' => 65536, // 64 MB
                    'time_cost' => 4,       // 4 iterations
                    'threads' => 3          // 3 threads
                ]);
            } elseif (defined('PASSWORD_ARGON2I')) {
                // Fallback to Argon2I if Argon2ID is not available
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_ARGON2I, [
                    'memory_cost' => 65536, // 64 MB
                    'time_cost' => 4,       // 4 iterations
                    'threads' => 3          // 3 threads
                ]);
            } else {
                // Fallback to bcrypt if Argon2 is not available
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT, [
                    'cost' => 12 // High cost for better security
                ]);
            }
        }
        return $data;
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Get information about the current password hashing algorithm
     */
    public function getPasswordHashingInfo()
    {
        $info = [];
        
        if (defined('PASSWORD_ARGON2ID')) {
            $info['algorithm'] = 'Argon2ID';
            $info['available'] = true;
            $info['description'] = 'Most secure - resistant to both time and memory attacks';
        } elseif (defined('PASSWORD_ARGON2I')) {
            $info['algorithm'] = 'Argon2I';
            $info['available'] = true;
            $info['description'] = 'Secure - resistant to time attacks';
        } else {
            $info['algorithm'] = 'bcrypt';
            $info['available'] = true;
            $info['description'] = 'Fallback - still secure but less resistant to modern attacks';
        }
        
        return $info;
    }

    /**
     * Test password hashing performance
     */
    public function testPasswordHashing($password = 'testpassword123')
    {
        $start = microtime(true);
        $hash = password_hash($password, PASSWORD_ARGON2ID ?? PASSWORD_ARGON2I ?? PASSWORD_BCRYPT);
        $end = microtime(true);
        
        return [
            'hash_time' => round(($end - $start) * 1000, 2), // milliseconds
            'hash_length' => strlen($hash),
            'algorithm_used' => password_get_info($hash)['algoName'] ?? 'Unknown'
        ];
    }


    /**
     * Get account by employee number
     */
    public function getByEmployeeNumber($employeeNumber)
    {
        return $this->where('employee_number', $employeeNumber)->first();
    }

    /**
     * Get account with department information
     */
    public function getAccountWithDepartment($id)
    {
        return $this->select('account.*, department.office_name')
            ->join('department', 'account.department_id = department.id', 'left')
            ->where('account.id', $id)
            ->first();
    }

    /**
     * Get all accounts with department information
     */
    public function getAccountsWithDepartment()
    {
        return $this->select('account.*, department.office_name')
            ->join('department', 'account.department_id = department.id', 'left')
            ->orderBy('account.last_name', 'ASC')
            ->findAll();
    }

    /**
     * Get accounts by department
     */
    public function getAccountsByDepartment($departmentId)
    {
        return $this->where('department_id', $departmentId)->findAll();
    }

    /**
     * Get accounts by role
     */
    public function getAccountsByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }

    /**
     * Get users with department information
     */
    public function getUsersWithDepartments($search = '', $roleFilter = '', $statusFilter = '', $includeDevUsers = false)
    {
        $builder = $this->select('account.*, department.office_name as department_name, department.office_name')
            ->join('department', 'account.department_id = department.id', 'left');
            
        // Only exclude dev users if not specifically requested
        if (!$includeDevUsers) {
            $builder->where('account.role !=', 'dev'); // Exclude dev users from the list
        }

        if (!empty($search)) {
            $builder->groupStart()
                ->like('account.first_name', $search)
                ->orLike('account.last_name', $search)
                ->orLike('account.employee_number', $search)
                ->groupEnd();
        }

        if (!empty($roleFilter)) {
            $builder->where('account.role', $roleFilter);
        }

        if (!empty($statusFilter)) {
            $builder->where('account.account_status', $statusFilter);
        }

        $users = $builder->orderBy('account.dt_created', 'DESC')->findAll();
        
        return $users;
    }

    /**
     * Get user statistics
     */
    public function getUserStats()
    {
        $stats = [];
        
        // Total users
        $stats['total'] = $this->countAllResults();
        
        // Users by role
        $roleCounts = $this->select('role, COUNT(*) as count')
            ->groupBy('role')
            ->findAll();
        
        foreach ($roleCounts as $role) {
            $stats['by_role'][$role['role']] = $role['count'];
        }
        
        // Users by status
        $statusCounts = $this->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->findAll();
        
        foreach ($statusCounts as $status) {
            $stats['by_status'][$status['status']] = $status['count'];
        }
        
        return $stats;
    }
}
