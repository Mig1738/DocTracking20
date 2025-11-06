<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentTypeModel extends Model
{
    protected $table = 'document_types';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['name', 'preset_id'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'name' => 'required|max_length[100]|is_unique[document_types.name,id,{id}]'
    ];
    protected $validationMessages = [
        'name' => [
            'required' => 'Document type name is required',
            'max_length' => 'Document type name cannot exceed 100 characters',
            'is_unique' => 'This document type already exists'
        ]
    ];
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
     * Get all document types ordered by name
     */
    public function getAllDocumentTypes()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    /**
     * Get all document types with preset information
     */
    public function getAllDocumentTypesWithPresets($limit = null)
    {
        $builder = $this->select('document_types.*, presets.name as preset_name')
            ->join('presets', 'presets.id = document_types.preset_id', 'left')
            ->orderBy('document_types.name', 'ASC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get document type by ID
     */
    public function getDocumentTypeById($id)
    {
        return $this->find($id);
    }

    /**
     * Check if document type exists
     */
    public function documentTypeExists($name, $excludeId = null)
    {
        $builder = $this->where('name', $name);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Search document types with presets by keyword
     */
    public function searchDocumentTypes($keyword, $limit = null)
    {
        $builder = $this->select('document_types.*, presets.name as preset_name')
            ->join('presets', 'presets.id = document_types.preset_id', 'left')
            ->groupStart()
                ->like('document_types.name', $keyword)
                ->orLike('presets.name', $keyword)
            ->groupEnd()
            ->orderBy('document_types.name', 'ASC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }
}
