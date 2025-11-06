<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use App\Models\SystemLogModel;
use App\Models\AccountModel;
use App\Models\DepartmentModel;
use CodeIgniter\Controller;

class Reports extends Controller
{
    protected $documentModel;
    protected $systemLogModel;
    protected $accountModel;
    protected $departmentModel;
    protected $session;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->systemLogModel = new SystemLogModel();
        $this->accountModel = new AccountModel();
        $this->departmentModel = new DepartmentModel();
        $this->session = \Config\Services::session();
    }

    public function dashboard()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Get departments and sort them alphabetically
        $departments = $this->departmentModel->findAll();
        usort($departments, function($a, $b) {
            return strcmp($a['office_name'], $b['office_name']);
        });
        
        $data = [
            'departments' => $departments,
            'user' => $this->accountModel->getAccountWithDepartment($this->session->get('user_id'))
        ];

        return view('Admin/reports_index', $data);
    }

    public function getDocumentReport()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $status = $this->request->getGet('status');
        $departmentId = $this->request->getGet('department_id');

        $query = $this->documentModel->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name')
            ->join('presets', 'documents.presets_id = presets.id')
            ->join('account', 'documents.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left');

        if ($startDate) {
            $query->where('documents.dt_created >=', $startDate);
        }
        if ($endDate) {
            $query->where('documents.dt_created <=', $endDate . ' 23:59:59');
        }
        if ($status) {
            $query->where('documents.status', $status);
        }
        if ($departmentId) {
            $query->where('account.department_id', $departmentId);
        }

        $documents = $query->orderBy('documents.dt_created', 'DESC')->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $documents
        ]);
    }

    public function getActivityReport()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $activityType = $this->request->getGet('activity_type');
        $userId = $this->request->getGet('user_id');

        $query = $this->systemLogModel->select('system_logs.*, account.first_name, account.last_name, account.role, department.office_name, documents.title as document_title')
            ->join('account', 'system_logs.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left')
            ->join('documents', 'system_logs.documents_id = documents.id', 'left');

        if ($startDate) {
            $query->where('system_logs.activity_date >=', $startDate);
        }
        if ($endDate) {
            $query->where('system_logs.activity_date <=', $endDate . ' 23:59:59');
        }
        if ($activityType) {
            $query->where('system_logs.activity_type', $activityType);
        }
        if ($userId) {
            $query->where('system_logs.account_id', $userId);
        }

        $activities = $query->orderBy('system_logs.activity_date', 'DESC')->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data' => $activities
        ]);
    }

    public function getStatistics()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $days = $this->request->getGet('days') ?? 30;
        
        $stats = [
            'documents' => $this->documentModel->getDocumentStats(),
            'activity' => $this->systemLogModel->getActivityStats($days),
            'departments' => $this->departmentModel->countAllResults(),
            'users' => $this->accountModel->countAllResults()
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get monthly statistics for reports
     */
    public function getMonthlyStats()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $month = $this->request->getGet('month') ?? date('Y-m');
        $startDate = $month . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        $stats = [
            'month' => $month,
            'total_documents' => $this->getTotalDocumentsForMonth($startDate, $endDate),
            'department_performance' => $this->getDepartmentPerformanceStats($startDate, $endDate),
            'department_workload' => $this->getDepartmentWorkloadStats($startDate, $endDate),
            'slowest_departments' => $this->getSlowestDepartments($startDate, $endDate),
            'busiest_departments' => $this->getBusiestDepartments($startDate, $endDate)
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get total documents for a specific month
     */
    private function getTotalDocumentsForMonth($startDate, $endDate)
    {
        return $this->documentModel
            ->where('dt_created >=', $startDate)
            ->where('dt_created <=', $endDate . ' 23:59:59')
            ->countAllResults();
    }

    /**
     * Get department performance statistics (average processing time)
     */
    private function getDepartmentPerformanceStats($startDate, $endDate)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                dh.from_office as department,
                AVG(TIMESTAMPDIFF(HOUR, dh.action_date, 
                    (SELECT dh2.action_date 
                     FROM document_history dh2 
                     WHERE dh2.document_id = dh.document_id 
                     AND dh2.action = 'forwarded' 
                     AND dh2.from_office = dh.from_office 
                     ORDER BY dh2.action_date ASC 
                     LIMIT 1)
                )) as avg_processing_hours,
                COUNT(DISTINCT dh.document_id) as documents_processed
            FROM document_history dh
            WHERE dh.action = 'received'
            AND dh.action_date >= ?
            AND dh.action_date <= ?
            AND dh.from_office IS NOT NULL
            GROUP BY dh.from_office
            ORDER BY avg_processing_hours DESC
        ", [$startDate, $endDate . ' 23:59:59']);

        return $query->getResultArray();
    }

    /**
     * Get department workload statistics (documents assigned to each department)
     */
    private function getDepartmentWorkloadStats($startDate, $endDate)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                dh.to_office as department,
                COUNT(DISTINCT dh.document_id) as documents_assigned,
                COUNT(DISTINCT CASE WHEN dh.action = 'completed' THEN dh.document_id END) as documents_completed,
                ROUND(
                    (COUNT(DISTINCT CASE WHEN dh.action = 'completed' THEN dh.document_id END) * 100.0 / 
                     COUNT(DISTINCT dh.document_id)), 2
                ) as completion_rate
            FROM document_history dh
            WHERE dh.action IN ('forwarded', 'completed')
            AND dh.action_date >= ?
            AND dh.action_date <= ?
            AND dh.to_office IS NOT NULL
            GROUP BY dh.to_office
            ORDER BY documents_assigned DESC
        ", [$startDate, $endDate . ' 23:59:59']);

        return $query->getResultArray();
    }

    /**
     * Get departments that take the longest to process documents
     */
    private function getSlowestDepartments($startDate, $endDate)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                dh.from_office as department,
                AVG(TIMESTAMPDIFF(HOUR, dh.action_date, 
                    (SELECT dh2.action_date 
                     FROM document_history dh2 
                     WHERE dh2.document_id = dh.document_id 
                     AND dh2.action = 'forwarded' 
                     AND dh2.from_office = dh.from_office 
                     ORDER BY dh2.action_date ASC 
                     LIMIT 1)
                )) as avg_processing_hours,
                COUNT(DISTINCT dh.document_id) as documents_processed
            FROM document_history dh
            WHERE dh.action = 'received'
            AND dh.action_date >= ?
            AND dh.action_date <= ?
            AND dh.from_office IS NOT NULL
            GROUP BY dh.from_office
            HAVING documents_processed > 0
            ORDER BY avg_processing_hours DESC
            LIMIT 5
        ", [$startDate, $endDate . ' 23:59:59']);

        return $query->getResultArray();
    }

    /**
     * Get departments with the most assigned documents
     */
    private function getBusiestDepartments($startDate, $endDate)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                dh.to_office as department,
                COUNT(DISTINCT dh.document_id) as documents_assigned,
                COUNT(DISTINCT CASE WHEN dh.action = 'completed' THEN dh.document_id END) as documents_completed
            FROM document_history dh
            WHERE dh.action IN ('forwarded', 'completed')
            AND dh.action_date >= ?
            AND dh.action_date <= ?
            AND dh.to_office IS NOT NULL
            GROUP BY dh.to_office
            ORDER BY documents_assigned DESC
            LIMIT 5
        ", [$startDate, $endDate . ' 23:59:59']);

        return $query->getResultArray();
    }

    /**
     * Get monthly report data for the main reports page
     */
    public function monthlyReport()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'Monthly Reports',
            'departments' => $this->departmentModel->findAll(),
            'user' => $this->accountModel->getAccountWithDepartment($this->session->get('user_id'))
        ];

        return view('Admin/monthly_reports', $data);
    }
}
