<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use App\Models\AccountModel;
use App\Models\SystemLogModel;
use App\Models\DepartmentModel;
use App\Models\PresetModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $documentModel;
    protected $accountModel;
    protected $systemLogModel;
    protected $departmentModel;
    protected $presetModel;
    protected $session;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->accountModel = new AccountModel();
        $this->systemLogModel = new SystemLogModel();
        $this->departmentModel = new DepartmentModel();
        $this->presetModel = new PresetModel();        
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Get user information
        $user = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $user['office_name'] ?? '';
        
        // Get dashboard data
        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'recentActivity' => $this->systemLogModel->getRecentActivityByDepartment($userDepartment, 10),
            'userRole' => $userRole
        ];

        // Get user-specific data based on role
        if ($userRole === 'admin') {
            $data['documentStats'] = $this->documentModel->getDocumentStats();
            $data['recentDocuments'] = $this->documentModel->getDocumentsWithDetails();
            // Get departments and sort them alphabetically
            $departments = $this->departmentModel->findAll();
            usort($departments, function($a, $b) {
                return strcmp($a['office_name'], $b['office_name']);
            });
            $data['departments'] = $departments;
            $data['presets'] = $this->presetModel->findAll();
        } else {
            // For employees, show only their own documents
            $data['documentStats'] = $this->documentModel->getDocumentStatsByAccount($userId);
            $data['recentDocuments'] = $this->documentModel->getDocumentsByAccount($userId);
        }

        // Get additional dashboard data
        $data['departmentStats'] = $this->documentModel->getDepartmentStats();
        $data['pendingApprovals'] = $this->documentModel->getPendingApprovals($userId, $userRole); 

        return view('dashboard/index', $data);
    }

        public function getStats()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Get user-specific or global stats based on role
        if ($userRole === 'admin') {
            $documentStats = $this->documentModel->getDocumentStats();
        } else {
            $documentStats = $this->documentModel->getDocumentStatsByAccount($userId);
        }

        $stats = [
            'documents' => $documentStats,
            'activity' => $this->systemLogModel->getActivityStats(30)
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function getRecentActivity()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $user = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $user['office_name'] ?? '';
        
        $limit = $this->request->getGet('limit') ?? 10;
        $activity = $this->systemLogModel->getRecentActivityByDepartment($userDepartment, $limit);

        return $this->response->setJSON([
            'success' => true,
            'data' => $activity
        ]);
    }

    public function getChartData()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        $days = $this->request->getGet('days') ?? 30;
        $startDate = date('Y-m-d', strtotime("-{$days} days"));
        $endDate = date('Y-m-d');

        // Get document creation data for chart
        $documentQuery = $this->documentModel->select('DATE(dt_created) as date, COUNT(*) as count')
            ->where('dt_created >=', $startDate);
        
        // Filter by user for employees
        if ($userRole !== 'admin') {
            $documentQuery->where('account_id', $userId);
        }
        
        $documentData = $documentQuery->groupBy('DATE(dt_created)')
            ->orderBy('date', 'ASC')
            ->findAll();

        // Get activity data for chart
        $activityData = $this->systemLogModel->select('DATE(activity_date) as date, COUNT(*) as count')
            ->where('activity_date >=', $startDate)
            ->groupBy('DATE(activity_date)')
            ->orderBy('date', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'documents' => $documentData,
                'activity' => $activityData
            ]
        ]);
    }
}
