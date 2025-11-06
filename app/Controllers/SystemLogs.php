<?php

namespace App\Controllers;

use App\Models\SystemLogModel;

class SystemLogs extends BaseController
{
    protected $systemLogModel;

    public function __construct()
    {
        helper(['url', 'form', 'text']);
        
        // Check if user is logged in
        if (!session()->get('user_id')) {
            return redirect()->to('/auth');
        }
        
        // Load the model
        $this->systemLogModel = new SystemLogModel();
    }

    public function logs()
    {
        // Check if user has permission to access system logs (admin or dev only)
        $userRole = session()->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

            try {
            // Get filter parameters from URL
            $dateFrom = $this->request->getGet('date_from');
            $dateTo = $this->request->getGet('date_to');
            $activityType = $this->request->getGet('activity_type');
            $status = $this->request->getGet('status');

            // Get all logs with filters (now excludes developers)
            $logs = $this->getAllLogsWithFilters($dateFrom, $dateTo, $activityType, $status);
            
            // Update statistics to exclude developers too
            $totalLogs = $this->systemLogModel->where("account_id NOT IN (SELECT id FROM account WHERE role = 'dev')")->countAllResults();
            $todaysLogs = $this->systemLogModel->where('DATE(activity_date)', date('Y-m-d'))->where("account_id NOT IN (SELECT id FROM account WHERE role = 'dev')")->countAllResults();
            $successLogs = $this->systemLogModel->where('status', 'success')->where("account_id NOT IN (SELECT id FROM account WHERE role = 'dev')")->countAllResults();
            $errorLogs = $this->systemLogModel->where('status', 'error')->where("account_id NOT IN (SELECT id FROM account WHERE role = 'dev')")->countAllResults();

            $data = [
                'title' => 'System Logs',
                'logs' => $logs,
                'totalLogs' => $totalLogs,
                'todaysLogs' => $todaysLogs,
                'successLogs' => $successLogs,
                'errorLogs' => $errorLogs,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'activityType' => $activityType,
                'status' => $status
            ];

            return view('Admin/systemlogs', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'SystemLogs controller error: ' . $e->getMessage());
            return redirect()->to('/dashboard')->with('error', 'Error loading system logs: ' . $e->getMessage());
        }
    }

    /**
    * Get all logs with filters (excluding developer activities) with employee information
    * Limited to 1000 entries maximum
    */
    private function getAllLogsWithFilters($dateFrom = null, $dateTo = null, $activityType = null, $status = null)
    {
        $builder = $this->systemLogModel->builder();
        
        // Select with employee and department information
        $builder->select('system_logs.*, account.first_name, account.last_name, account.employee_number, department.office_name as department_name')
                ->join('account', 'system_logs.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left');
        
        // Apply filters
        if (!empty($dateFrom)) {
            $builder->where('DATE(activity_date) >=', date('Y-m-d', strtotime($dateFrom)));
        }
        
        if (!empty($dateTo)) {
            $builder->where('DATE(activity_date) <=', date('Y-m-d', strtotime($dateTo)));
        }
        
        // Apply other filters
        if (!empty($activityType) && $activityType !== 'all') {
            $builder->where('activity_type', $activityType);
        }
        
        if (!empty($status) && $status !== 'all') {
            $builder->where('status', $status);
        }

        // EXCLUDE developer activities
        $builder->where("account_id NOT IN (SELECT id FROM account WHERE role = 'dev')");

        // Order by latest first and limit to 1000 entries
        return $builder->orderBy('activity_date', 'DESC')
                    ->limit(1000) // Add this line to limit results
                    ->get()
                    ->getResultArray();
    }
    
    /**
     * Clear old logs (admin only)
     */
    public function clear()
    {
        // Check permission
        $userRole = session()->get('role');
        if ($userRole !== 'admin') {
            return redirect()->to('/error/access-denied');
        }

        try {
            $days = 30; // Clear logs older than 30 days
            $deleted = $this->systemLogModel->where('activity_date <', date('Y-m-d', strtotime("-$days days")))->delete();
            
            return redirect()->to('/system-logs')->with('success', "Cleared $deleted old log entries.");
            
        } catch (\Exception $e) {
            return redirect()->to('/system-logs')->with('error', 'Error clearing logs: ' . $e->getMessage());
        }
    }
}