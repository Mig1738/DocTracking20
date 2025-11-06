<?php

namespace App\Models;

use CodeIgniter\Model;

class SignatoryModel extends Model
{
    protected $table = 'signatories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['order', 'department_id', 'presets_id'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'order' => 'required|integer',
        'department_id' => 'required|integer',
        'presets_id' => 'required|integer'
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
     * Get signatories by department
     */
    public function getSignatoriesByDepartment($departmentId)
    {
        return $this->select('signatories.*, presets.name as preset_name')
            ->join('presets', 'signatories.presets_id = presets.id')
            ->where('signatories.department_id', $departmentId)
            ->orderBy('signatories.order', 'ASC')
            ->findAll();
    }

    /**
     * Get signatories by preset
     */
    public function getSignatoriesByPreset($presetId)
    {
        return $this->select('signatories.*, department.office_name')
            ->join('department', 'signatories.department_id = department.id')
            ->where('signatories.presets_id', $presetId)
            ->orderBy('signatories.order', 'ASC')
            ->findAll();
    }

    /**
     * Get signatory workflow for a department and preset
     */
    public function getSignatoryWorkflow($departmentId, $presetId)
    {
        return $this->select('signatories.*, presets.name as preset_name, department.office_name')
            ->join('presets', 'signatories.presets_id = presets.id')
            ->join('department', 'signatories.department_id = department.id')
            ->where('signatories.department_id', $departmentId)
            ->where('signatories.presets_id', $presetId)
            ->orderBy('signatories.order', 'ASC')
            ->findAll();
    }

    /**
     * Get next signatory in order
     */
    public function getNextSignatory($departmentId, $presetId, $currentOrder)
    {
        return $this->select('signatories.*, presets.name as preset_name')
            ->join('presets', 'signatories.presets_id = presets.id')
            ->where('signatories.department_id', $departmentId)
            ->where('signatories.presets_id', $presetId)
            ->where('signatories.order >', $currentOrder)
            ->orderBy('signatories.order', 'ASC')
            ->first();
    }

    /**
     * Check if signatory exists for department and preset
     */
    public function signatoryExists($departmentId, $presetId, $order)
    {
        return $this->where('department_id', $departmentId)
            ->where('presets_id', $presetId)
            ->where('order', $order)
            ->countAllResults() > 0;
    }
}
