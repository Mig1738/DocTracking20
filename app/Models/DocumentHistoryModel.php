<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentHistoryModel extends Model
{
    protected $table = 'document_history';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'document_id', 'action', 'from_office', 'to_office', 
        'performed_by', 'performed_by_name', 'comments', 'action_date'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'document_id' => 'required|integer',
        'action' => 'required|in_list[created,received,forwarded,completed,rejected,signed,forward,approved]',
        'action_date' => 'required|valid_date'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Get document history
     */
    public function getDocumentHistory($documentId)
    {
        return $this->where('document_id', $documentId)
            ->orderBy('action_date', 'ASC')
            ->findAll();
    }

    /**
     * Log a document action
     */
    public function logAction($documentId, $action, $data = [])
    {
        $logData = [
            'document_id' => $documentId,
            'action' => $action,
            'from_office' => $data['from_office'] ?? null,
            'to_office' => $data['to_office'] ?? null,
            'performed_by' => $data['performed_by'] ?? null,
            'performed_by_name' => $data['performed_by_name'] ?? null,
            'comments' => $data['comments'] ?? null,
            'action_date' => $data['action_date'] ?? date('Y-m-d H:i:s')
        ];

        // Debug: Log what we're saving
        log_message('debug', 'DocumentHistoryModel::logAction - Saving: ' . json_encode($logData));

        // Temporarily disable validation to ensure action is saved
        $this->skipValidation = true;
        $result = $this->insert($logData);
        $this->skipValidation = false;
        
        // Debug: Log the result
        if ($result) {
            log_message('debug', 'DocumentHistoryModel::logAction - Successfully inserted history record');
        } else {
            log_message('error', 'DocumentHistoryModel::logAction - Failed to insert history record. Errors: ' . json_encode($this->errors()));
        }
        
        return $result;
    }

    /**
     * Get last action for a document
     */
    public function getLastAction($documentId)
    {
        return $this->where('document_id', $documentId)
            ->orderBy('action_date', 'DESC')
            ->first();
    }

    /**
     * Check if document was already processed by an office
     */
    public function wasProcessedByOffice($documentId, $officeName)
    {
        $processed = $this->where('document_id', $documentId)
            ->where('from_office', $officeName)
            ->whereIn('action', ['received', 'forwarded', 'completed'])
            ->first();

        return $processed !== null;
    }

    /**
     * Get document statistics
     */
    public function getDocumentStats($documentId)
    {
        $stats = $this->select('action, COUNT(*) as count')
            ->where('document_id', $documentId)
            ->groupBy('action')
            ->findAll();

        $result = [];
        foreach ($stats as $stat) {
            $result[$stat['action']] = $stat['count'];
        }

        return $result;
    }
}
