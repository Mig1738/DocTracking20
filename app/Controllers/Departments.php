<?php

namespace App\Controllers;

use App\Models\DepartmentModel;
use App\Models\SignatoryModel;
use App\Models\SystemLogModel;
use CodeIgniter\Controller;

class Departments extends Controller
{
    protected $departmentModel;
    protected $signatoryModel;
    protected $systemLogModel;
    protected $session;

    public function __construct()
    {
        $this->departmentModel = new DepartmentModel();
        $this->signatoryModel = new SignatoryModel();
        $this->systemLogModel = new SystemLogModel();
        $this->session = \Config\Services::session();
    }

    private function checkAdminAccess()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        return null;
    }

    public function list()
    {
        $adminCheck = $this->checkAdminAccess();
        if ($adminCheck) {
            return $adminCheck;
        }

        // Get all departments
        $allDepartments = $this->departmentModel->getDepartmentsWithSignatories();
        
        // Get current user's department to exclude it from workflow options
        $currentUserDepartment = null;
        $userId = $this->session->get('user_id');
        if ($userId) {
            $accountModel = new \App\Models\AccountModel();
            $userInfo = $accountModel->getAccountWithDepartment($userId);
            if ($userInfo && !empty($userInfo['office_name'])) {
                $currentUserDepartment = $userInfo['office_name'];
            }
        }
        
        // Filter out current user's department from workflow options
        $departments = [];
        foreach ($allDepartments as $dept) {
            if ($currentUserDepartment && $dept['office_name'] === $currentUserDepartment) {
                continue; // Skip current user's department
            }
            $departments[] = $dept;
        }

        // Get presets for document type management
        $presetModel = new \App\Models\PresetModel();
        $presets = $presetModel->findAll();

        $data = [
            'title' => 'Departments',
            'departments' => $departments,
            'currentUserDepartment' => $currentUserDepartment,
            'presets' => $presets
        ];

        return view('Admin/departments/department_list', $data);
    }

    public function show($id)
    {
        $adminCheck = $this->checkAdminAccess();
        if ($adminCheck) {
            return $adminCheck;
        }

        $department = $this->departmentModel->find($id);
        if (!$department) {
            return redirect()->to('/departments')->with('error', 'Department not found');
        }

        // Get documents currently in this department
        $documentModel = new \App\Models\DocumentModel();
        $documents = $documentModel->where('current_office', $department['office_name'])
            ->whereNotIn('status', ['completed', 'rejected'])
            ->findAll();

        // Get department statistics
        // Pending = documents currently in department that haven't been forwarded
        $stats = [
            'pending_documents' => count($documents)
        ];

        $data = [
            'title' => $department['office_name'],
            'department' => $department,
            'documents' => $documents,
            'stats' => $stats
        ];

        return view('Admin/departments/department_details', $data);
    }

    public function data()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'data' => []
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'data' => []
            ]);
        }

        // Get limit and search parameters
        $limit = 500;
        $searchTerm = $this->request->getGet('search');

        // Get departments with document counts
        $departments = $this->departmentModel->getDepartmentsWithSignatories();

        // Apply advanced search filter if provided
        if (!empty($searchTerm)) {
            $departments = array_filter($departments, function($dept) use ($searchTerm) {
                return stripos($dept['office_name'], $searchTerm) !== false || 
                       (isset($dept['acronym']) && stripos($dept['acronym'], $searchTerm) !== false);
            });
            // Re-index array after filtering
            $departments = array_values($departments);
        }

        // Apply limit
        $departments = array_slice($departments, 0, $limit);

        return $this->response->setJSON([
            'data' => $departments
        ]);
    }

    public function getDepartments()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        $departments = $this->departmentModel->getDepartmentsWithSignatories();

        return $this->response->setJSON([
            'success' => true,
            'data' => $departments
        ]);
    }

    public function store()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        $rules = [
            'office_name' => 'required|max_length[100]',
            'acronym' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $acronym = $this->request->getPost('acronym');
        $data = [
            'office_name' => $this->request->getPost('office_name'),
            'acronym' => !empty($acronym) ? $acronym : null
        ];

        if ($this->departmentModel->insert($data)) {
            $this->systemLogModel->logActivity('department_created', 'Department created: ' . $data['office_name'], $this->session->get('user_id'));
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Department created successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Department creation failed'
        ]);
    }

    public function update($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        $rules = [
            'office_name' => 'required|max_length[100]',
            'acronym' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $acronym = $this->request->getPost('acronym');
        $data = [
            'office_name' => $this->request->getPost('office_name'),
            'acronym' => !empty($acronym) ? $acronym : null
        ];

        if ($this->departmentModel->update($id, $data)) {
            $this->systemLogModel->logActivity('department_updated', 'Department updated: ' . $data['office_name'], $this->session->get('user_id'));
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Department updated successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Department update failed'
        ]);
    }

    public function delete($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        $department = $this->departmentModel->find($id);
        
        if (!$department) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Department not found'
            ]);
        }

        if ($this->departmentModel->delete($id)) {
            $this->systemLogModel->logActivity('department_deleted', 'Department deleted: ' . $department['office_name'], $this->session->get('user_id'));
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Department deleted successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Department deletion failed'
        ]);
    }

    public function archive($id)
    {
        $adminCheck = $this->checkAdminAccess();
        if ($adminCheck) {
            return $adminCheck;
        }

        $department = $this->departmentModel->find($id);
        if (!$department) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Department not found'
            ]);
        }

        // Check if department has active documents
        $documentModel = new \App\Models\DocumentModel();
        $activeDocuments = $documentModel->where('current_office', $department['office_name'])
            ->whereNotIn('status', ['completed', 'rejected'])
            ->countAllResults();

        if ($activeDocuments > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot archive department with active documents. Please transfer documents first.'
            ]);
        }

        // Archive the department (soft delete by updating status)
        $data = [
            'status' => 'archived',
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        if ($this->departmentModel->update($id, $data)) {
            $this->systemLogModel->logActivity('department_archived', 'Department archived: ' . $department['office_name'], $this->session->get('user_id'));
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Department archived successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to archive department'
        ]);
    }

    public function createPreset()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if ($this->session->get('role') !== 'admin' && $this->session->get('role') !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        $rules = [
            'preset_name' => 'required|max_length[100]',
            'preset_description' => 'required|max_length[250]',
            'workflow_departments' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $presetName = $this->request->getPost('preset_name');
        $presetDescription = $this->request->getPost('preset_description');
        $workflowDepartments = $this->request->getPost('workflow_departments');

        if (!is_array($workflowDepartments) || empty($workflowDepartments)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'At least one department must be selected for the workflow'
            ]);
        }

        // Validate that all departments exist
        foreach ($workflowDepartments as $deptId) {
            $department = $this->departmentModel->find($deptId);
            if (!$department) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid department selected'
                ]);
            }
        }

        // Create the preset
        $presetModel = new \App\Models\PresetModel();
        $presetData = [
            'name' => $presetName,
            'description' => $presetDescription
        ];

        if (!$presetModel->insert($presetData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create preset'
            ]);
        }

        $presetId = $presetModel->getInsertID();

        // Create signatories for each department in the workflow
        foreach ($workflowDepartments as $index => $deptId) {
            $signatoryData = [
                'presets_id' => $presetId,
                'department_id' => $deptId,
                'order' => $index + 1
            ];

            if (!$this->signatoryModel->insert($signatoryData)) {
                // If signatory creation fails, clean up the preset
                $presetModel->delete($presetId);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create workflow for preset'
                ]);
            }
        }

        // Log the activity
        $this->systemLogModel->logActivity('preset_created', 'Custom preset created: ' . $presetName, $this->session->get('user_id'));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Custom preset created successfully.'
        ]);
    }

    /**
     * Update an existing preset
     */
    public function updatePreset()
    {
        $adminCheck = $this->checkAdminAccess();
        if ($adminCheck) {
            return $adminCheck;
        }

        $presetId = $this->request->getPost('preset_id');
        $presetName = $this->request->getPost('preset_name');
        $presetDescription = $this->request->getPost('preset_description');
        $workflowDepartments = $this->request->getPost('workflow_departments');

        if (!$presetId || !$presetName || !$presetDescription || !$workflowDepartments) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing required fields'
            ]);
        }

        $presetModel = new \App\Models\PresetModel();
        
        // Check if preset exists
        $existingPreset = $presetModel->find($presetId);
        if (!$existingPreset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Preset not found'
            ]);
        }

        // Update preset name and description
        $presetModel->update($presetId, [
            'name' => $presetName,
            'description' => $presetDescription
        ]);

        // Delete existing signatories for this preset
        $this->signatoryModel->where('presets_id', $presetId)->delete();

        // Add new signatories
        foreach ($workflowDepartments as $index => $departmentId) {
            $signatoryData = [
                'presets_id' => $presetId,
                'department_id' => $departmentId,
                'order' => $index + 1
            ];
            $this->signatoryModel->insert($signatoryData);
        }

        // Log the activity
        $this->systemLogModel->logActivity('preset_updated', 'Updated preset: ' . $presetName, $this->session->get('user_id'));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Preset updated successfully'
        ]);
    }

    /**
     * Delete a preset
     */
    public function deletePreset()
    {
        $adminCheck = $this->checkAdminAccess();
        if ($adminCheck) {
            return $adminCheck;
        }

        $presetId = $this->request->getPost('preset_id');

        if (!$presetId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Preset ID is required'
            ]);
        }

        $presetModel = new \App\Models\PresetModel();
        
        // Check if preset exists
        $preset = $presetModel->find($presetId);
        if (!$preset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Preset not found'
            ]);
        }

        // Check if preset is being used by any documents
        $documentModel = new \App\Models\DocumentModel();
        $documentsUsingPreset = $documentModel->where('presets_id', $presetId)->countAllResults();
        
        if ($documentsUsingPreset > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Cannot delete preset. It is being used by {$documentsUsingPreset} document(s). Please reassign those documents first."
            ]);
        }

        // Delete signatories first
        $this->signatoryModel->where('presets_id', $presetId)->delete();
        
        // Delete the preset
        $presetModel->delete($presetId);

        // Log the activity
        $this->systemLogModel->logActivity('preset_deleted', 'Deleted preset: ' . $preset['name'], $this->session->get('user_id'));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Preset deleted successfully'
        ]);
    }
}
