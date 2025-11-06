<?php

namespace App\Models;

use CodeIgniter\Model;

class ArchivedDocumentModel extends Model
{
    protected $table = 'archived_documents';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_id',
        'title',
        'information',
        'document_type',
        'barcode_number',
        'status',
        'current_office',
        'authorized_departments',
        'presets_id',
        'account_id',
        'archived_by',
        'archived_at',
        'reason',
        'dt_created',
        'dt_updated'
    ];
    protected $useTimestamps = false;

    /**
     * Archive a document by copying its data to the archived_documents table
     */
    public function archiveDocument($documentData, $archivedBy, $reason = null)
    {
        $archiveData = [
            'document_id' => $documentData['id'],
            'title' => $documentData['title'],
            'information' => $documentData['information'] ?? null,
            'document_type' => $documentData['document_type'],
            'barcode_number' => $documentData['barcode_number'],
            'status' => $documentData['status'],
            'current_office' => $documentData['current_office'] ?? null,
            'authorized_departments' => $documentData['authorized_departments'] ?? null,
            'presets_id' => $documentData['presets_id'] ?? null,
            'account_id' => $documentData['account_id'],
            'archived_by' => $archivedBy,
            'archived_at' => date('Y-m-d H:i:s'),
            'reason' => $reason,
            'dt_created' => $documentData['dt_created'] ?? null,
            'dt_updated' => $documentData['dt_updated'] ?? null
        ];

        return $this->insert($archiveData);
    }

    /**
     * Get all archived documents with creator information
     */
    public function getArchivedDocuments()
    {
        return $this->select('archived_documents.*, account.first_name, account.last_name, account.employee_number')
            ->join('account', 'account.id = archived_documents.account_id', 'left')
            ->orderBy('archived_documents.archived_at', 'DESC')
            ->findAll();
    }

    /**
     * Check if a document is already archived
     */
    public function isDocumentArchived($documentId)
    {
        return $this->where('document_id', $documentId)->first() !== null;
    }

    /**
     * Search archived documents
     */
    public function searchArchivedDocuments($searchTerm)
    {
        return $this->select('archived_documents.*, account.first_name, account.last_name, account.employee_number')
            ->join('account', 'account.id = archived_documents.account_id', 'left')
            ->groupStart()
                ->like('archived_documents.title', $searchTerm)
                ->orLike('archived_documents.barcode_number', $searchTerm)
                ->orLike('archived_documents.document_type', $searchTerm)
                ->orLike('archived_documents.information', $searchTerm)
            ->groupEnd()
            ->orderBy('archived_documents.archived_at', 'DESC')
            ->findAll();
    }
}
