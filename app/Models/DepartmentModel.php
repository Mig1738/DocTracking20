<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'department';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['office_name', 'acronym'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'office_name' => 'required|max_length[100]'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get all departments with their signatories
     */
    public function getDepartmentsWithSignatories()
    {
        $departments = $this->select('department.*')
            ->orderBy('office_name', 'ASC')
            ->findAll();
        
        // Add counts for each department
        foreach ($departments as &$department) {
            // Count signatories
            $signatoryModel = new \App\Models\SignatoryModel();
            $department['signatory_count'] = $signatoryModel->where('department_id', $department['id'])->countAllResults();
            
            // Count employees
            $accountModel = new \App\Models\AccountModel();
            $department['employee_count'] = $accountModel->where('department_id', $department['id'])->countAllResults();
            
            // Count documents currently in this department
            $documentModel = new \App\Models\DocumentModel();
            $department['document_count'] = $documentModel->where('current_office', $department['office_name'])
                ->whereNotIn('status', ['completed', 'rejected'])
                ->countAllResults();
        }
        
        return $departments;
    }

    /**
     * Get department by ID with signatories
     */
    public function getDepartmentWithSignatories($id)
    {
        return $this->select('department.*, signatories.id as signatory_id, signatories.order, presets.name as preset_name')
            ->join('signatories', 'department.id = signatories.department_id', 'left')
            ->join('presets', 'signatories.presets_id = presets.id', 'left')
            ->where('department.id', $id)
            ->orderBy('signatories.order', 'ASC')
            ->findAll();
    }
}
