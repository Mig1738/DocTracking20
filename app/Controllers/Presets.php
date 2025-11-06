<?php

namespace App\Controllers;

use App\Models\PresetModel;
use App\Models\SignatoryModel;
use App\Models\DepartmentModel;
use CodeIgniter\Controller;

class Presets extends Controller
{
    protected $presetModel;
    protected $signatoryModel;
    protected $departmentModel;

    public function __construct()
    {
        $this->presetModel = new PresetModel();
        $this->signatoryModel = new SignatoryModel();
        $this->departmentModel = new DepartmentModel();
    }

    /**
     * Display the presets management page
     */
    public function index()
    {
        // Check if user is authenticated and is admin
        if (!session()->get('user_id')) {
            return redirect()->to('/auth');
        }

        $role = session()->get('role');
        if ($role !== 'admin' && $role !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        $data = [
            'title' => 'Presets Management'
        ];

        return view('Admin/presets/presets_list', $data);
    }

    /**
     * Get all presets data for DataTable
     */
    public function getData()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        try {
            // Get limit and search parameters
            $limit = $this->request->getGet('limit') ?? 250; // Default to 1
            
            // Enforce maximum limit of 1
            if ($limit > 100) {
                $limit = 100;
                }
 
            $search = $this->request->getGet('search') ?? '';
            
            // Build query
            $builder = $this->presetModel->builder();
            
            // Apply search filter if provided
            if (!empty($search)) {
                $builder->groupStart()
                    ->like('name', $search)
                    ->orLike('description', $search)
                    ->groupEnd();
            }
            
            // Apply limit
            $builder->limit($limit);
            
            // Order by name
            $builder->orderBy('name', 'ASC');
            
            $presets = $builder->get()->getResultArray();
            
            // Add workflow data to each preset
            foreach ($presets as &$preset) {
                $signatories = $this->signatoryModel->getSignatoriesByPreset($preset['id']);
                
                // Format the workflow data
                $workflow = [];
                foreach ($signatories as $signatory) {
                    $workflow[] = [
                        'id' => $signatory['id'],
                        'order' => $signatory['order'],
                        'department_name' => $signatory['office_name'],
                        'department_id' => $signatory['department_id']
                    ];
                }
                
                $preset['workflow'] = $workflow;
                $preset['workflow_count'] = count($workflow);
            }
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $presets
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting presets data: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving presets data'
            ]);
        }
    }

    /**
     * Get all presets with workflow data
     */
    public function getPresets()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        $presets = $this->presetModel->findAll();
        
        // Add workflow data to each preset
        foreach ($presets as &$preset) {
            $signatories = $this->signatoryModel->getSignatoriesByPreset($preset['id']);
            
            // Format the workflow data
            $workflow = [];
            foreach ($signatories as $signatory) {
                $workflow[] = [
                    'id' => $signatory['id'],
                    'order' => $signatory['order'],
                    'department_name' => $signatory['office_name'],
                    'department_id' => $signatory['department_id']
                ];
            }
            
            $preset['workflow'] = $workflow;
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $presets
        ]);
    }

    /**
     * Get workflow for a specific preset
     */
    public function getWorkflow($presetId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        try {
            // Get the preset details
            $preset = $this->presetModel->find($presetId);
            
            if (!$preset) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Preset not found'
                ]);
            }

            // Get signatories (workflow steps) for this preset
            $signatories = $this->signatoryModel->getSignatoriesByPreset($presetId);
            
            // Format the workflow data
            $workflowData = [];
            foreach ($signatories as $signatory) {
                $workflowData[] = [
                    'id' => $signatory['id'],
                    'order' => $signatory['order'],
                    'department_name' => $signatory['office_name'],
                    'preset_name' => $preset['name'],
                    'department_id' => $signatory['department_id']
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $workflowData,
                'preset' => $preset
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting workflow: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving workflow data'
            ]);
        }
    }

    /**
     * Get preset details with workflow
     */
    public function getPreset($id)
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        $preset = $this->presetModel->find($id);
        
        if (!$preset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Preset not found'
            ]);
        }

        // Get signatories (workflow steps) for this preset
        $signatories = $this->signatoryModel->getSignatoriesByPreset($id);
        
        // Format the workflow data
        $workflow = [];
        foreach ($signatories as $signatory) {
            $workflow[] = [
                'id' => $signatory['id'],
                'order' => $signatory['order'],
                'department_name' => $signatory['office_name'],
                'department_id' => $signatory['department_id']
            ];
        }

        // Add workflow to preset data
        $preset['workflow'] = $workflow;

        return $this->response->setJSON([
            'success' => true,
            'data' => $preset
        ]);
    }

    /**
     * Delete a preset
     */
    public function delete($id)
    {
        // Check if user is authenticated and is admin
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $role = session()->get('role');
        if ($role !== 'admin' && $role !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ]);
        }

        try {
            // Check if preset exists
            $preset = $this->presetModel->find($id);
            if (!$preset) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Preset not found'
                ]);
            }

            // Check if preset is being used by any documents
            $documentModel = new \App\Models\DocumentModel();
            $documentsUsingPreset = $documentModel->where('presets_id', $id)->countAllResults();
            
            if ($documentsUsingPreset > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Cannot delete preset. It is being used by {$documentsUsingPreset} document(s)."
                ]);
            }

            // Delete signatories first
            $this->signatoryModel->where('presets_id', $id)->delete();
            
            // Delete the preset
            if ($this->presetModel->delete($id)) {
                // Log the activity
                $systemLogModel = new \App\Models\SystemLogModel();
                $systemLogModel->logActivity('preset_deleted', 'Preset deleted: ' . $preset['name'], session()->get('user_id'));

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Preset deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete preset'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting preset: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting preset'
            ]);
        }
    }
}
