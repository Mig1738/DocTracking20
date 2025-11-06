<?php

namespace App\Models;

use CodeIgniter\Model;

class PresetModel extends Model
{
    protected $table = 'presets';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['name', 'description'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'name' => 'required|max_length[100]',
        'description' => 'required|max_length[250]'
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
     * Get all presets with their usage count
     */
    public function getPresetsWithUsage()
    {
        return $this->select('presets.*, COUNT(documents.id) as document_count')
            ->join('documents', 'presets.id = documents.presets_id', 'left')
            ->groupBy('presets.id')
            ->findAll();
    }

    /**
     * Get preset by ID with associated documents
     */
    public function getPresetWithDocuments($id)
    {
        return $this->select('presets.*, documents.id as document_id, documents.title, documents.status, documents.barcode_number')
            ->join('documents', 'presets.id = documents.presets_id', 'left')
            ->where('presets.id', $id)
            ->findAll();
    }
}
