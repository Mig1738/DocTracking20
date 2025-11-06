<?php

namespace App\Models;

use CodeIgniter\Model;

class SystemLogModel extends Model
{
    protected $table = 'system_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'activity_type', 'activity_description', 'activity_date', 'status',
        'ip_address', 'user_agent', 'account_id', 'documents_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'activity_type' => 'required|max_length[100]',
        'activity_description' => 'required',
        'activity_date' => 'required|valid_date',
        'status' => 'required|max_length[100]',
        'ip_address' => 'permit_empty|max_length[100]',
        'user_agent' => 'permit_empty|max_length[500]',
        'account_id' => 'permit_empty|integer',
        'documents_id' => 'permit_empty|integer'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['setActivityDate', 'setIpAddress'];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Set activity date if not provided
     */
    protected function setActivityDate(array $data)
    {
        if (empty($data['data']['activity_date'])) {
            $data['data']['activity_date'] = date('Y-m-d H:i:s');
        }
        return $data;
    }

    /**
     * Set IP address if not provided
     */
    protected function setIpAddress(array $data)
    {
        if (empty($data['data']['ip_address'])) {
            // Get the real client IP address
            $ipAddress = $this->getClientIp();
            $data['data']['ip_address'] = $ipAddress;
        }
        return $data;
    }

    /**
     * Get client IP address
     */
    private function getClientIp()
    {
        // Check for shared internet/ISP IP
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        }
        // Check for IPs passing through proxies
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // Check if multiple IPs exist in var
            $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            foreach ($ipList as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        elseif (!empty($_SERVER['HTTP_X_FORWARDED'])) {
            return $_SERVER['HTTP_X_FORWARDED'];
        }
        elseif (!empty($_SERVER['HTTP_X_CLUSTER_CLIENT_IP'])) {
            return $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'];
        }
        elseif (!empty($_SERVER['HTTP_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_FORWARDED_FOR'];
        }
        elseif (!empty($_SERVER['HTTP_FORWARDED'])) {
            return $_SERVER['HTTP_FORWARDED'];
        }
        // Return remote address
        else {
            return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }
    }

    /**
     * Log activity
     */
    public function logActivity($activityType, $description, $accountId = null, $documentId = null, $status = 'success')
    {
        $data = [
            'activity_type' => $activityType,
            'activity_description' => $description,
            'activity_date' => date('Y-m-d H:i:s'),
            'status' => $status,
            'ip_address' => $this->getClientIp(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'account_id' => $accountId, // Can be null for failed logins
            'documents_id' => $documentId
        ];

        return $this->insert($data);
    }

    

    /**
     * Get logs by account
     */
    public function getLogsByAccount($accountId, $limit = 50)
    {
        return $this->select('system_logs.*, documents.title as document_title, documents.barcode_number')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left')
            ->where('system_logs.account_id', $accountId)
            ->orderBy('system_logs.activity_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get logs by document
     */
    public function getLogsByDocument($documentId)
    {
        return $this->select('system_logs.*, account.first_name, account.last_name')
            ->join('account', 'system_logs.account_id = account.id')
            ->where('system_logs.documents_id', $documentId)
            ->orderBy('system_logs.activity_date', 'ASC')
            ->findAll();
    }

    /**
     * Get logs by activity type
     */
    public function getLogsByActivityType($activityType, $limit = 100)
    {
        return $this->select('system_logs.*, account.first_name, account.last_name, documents.title as document_title')
            ->join('account', 'system_logs.account_id = account.id', 'left')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left')
            ->where('system_logs.activity_type', $activityType)
            ->orderBy('system_logs.activity_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get recent activity
     */
    public function getRecentActivity($limit = 20)
    {
        return $this->select('system_logs.*, account.first_name, account.last_name, account.role, documents.title as document_title, documents.barcode_number')
            ->join('account', 'system_logs.account_id = account.id', 'left')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left')
            ->orderBy('system_logs.activity_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get recent activity by department
     */
    public function getRecentActivityByDepartment($departmentName, $limit = 20)
    {
        return $this->select('system_logs.*, account.first_name, account.last_name, account.role, documents.title as document_title, documents.barcode_number, department.office_name')
            ->join('account', 'system_logs.account_id = account.id', 'left')
            ->join('department', 'account.department_id = department.id', 'left')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left')
            ->where('department.office_name', $departmentName)
            ->orderBy('system_logs.activity_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get activity statistics
     */
    public function getActivityStats($days = 30)
    {
        $startDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        $stats = [];
        
        // Total activities
        $stats['total'] = $this->where('activity_date >=', $startDate)->countAllResults();
        
        // Activities by type
        $typeCounts = $this->select('activity_type, COUNT(*) as count')
            ->where('activity_date >=', $startDate)
            ->groupBy('activity_type')
            ->findAll();
        
        foreach ($typeCounts as $type) {
            $stats['by_type'][$type['activity_type']] = $type['count'];
        }
        
        // Activities by status
        $statusCounts = $this->select('status, COUNT(*) as count')
            ->where('activity_date >=', $startDate)
            ->groupBy('status')
            ->findAll();
        
        foreach ($statusCounts as $status) {
            $stats['by_status'][$status['status']] = $status['count'];
        }
        
        return $stats;
    }

    /**
     *Get all logs with filters (add this method to your existing model)
     */
    public function getAllLogsWithFilters($dateFrom = null, $dateTo = null, $activityType = null, $status = null)
    {
        $builder = $this->builder();
        
        // Apply filters
        if (!empty($dateFrom)) {
            $builder->where('DATE(activity_date) >=', date('Y-m-d', strtotime($dateFrom)));
        }
        
        if (!empty($dateTo)) {
            $builder->where('DATE(activity_date) <=', date('Y-m-d', strtotime($dateTo)));
        }
        
        if (!empty($activityType) && $activityType !== 'all') {
            $builder->where('activity_type', $activityType);
        }
        
        if (!empty($status) && $status !== 'all') {
            $builder->where('status', $status);
        }

        return $builder->orderBy('activity_date', 'DESC')
                    ->get()
                    ->getResultArray();
    }

    /**
     * Get user activity log with department info
     */
    public function getUserActivityLog($limit = 50)
    {
        return $this->select('system_logs.*, account.first_name, account.last_name, account.role, department.office_name, documents.title as document_title')
            ->join('account', 'system_logs.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left')
            ->orderBy('system_logs.activity_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Clean old logs (older than specified days)
     */
    public function cleanOldLogs($days = 365)
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return $this->where('activity_date <', $cutoffDate)->delete();
    }
}