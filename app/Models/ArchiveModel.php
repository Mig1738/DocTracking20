<?php

namespace App\Models;

use CodeIgniter\Model;

class ArchiveModel extends Model
{
    protected $table = 'archives';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'first_name',
        'last_name',
        'middle_name',
        'suffix',
        'employee_number',
        'birthday',
        'role',
        'department_id',
        'archived_by',
        'archived_at',
        'reason',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Archive a user by copying their data to the archives table
     */
    public function archiveUser($userData, $archivedBy, $reason = null)
    {
        $archiveData = [
            'user_id' => $userData['id'],
            'first_name' => $userData['first_name'],
            'last_name' => $userData['last_name'],
            'middle_name' => $userData['middle_name'] ?? null,
            'suffix' => $userData['suffix'] ?? null,
            'employee_number' => $userData['employee_number'],
            'birthday' => $userData['birthday'] ?? null,
            'role' => $userData['role'],
            'department_id' => $userData['department_id'] ?? null,
            'archived_by' => $archivedBy,
            'archived_at' => date('Y-m-d H:i:s'),
            'reason' => $reason,
            'created_at' => $userData['created_at'] ?? null,
            'updated_at' => $userData['updated_at'] ?? null
        ];

        return $this->insert($archiveData);
    }

    /**
     * Get all archived users
     */
    public function getArchivedUsers()
    {
        return $this->select('archives.*, department.office_name as department_name')
            ->join('department', 'department.id = archives.department_id', 'left')
            ->orderBy('archives.archived_at', 'DESC')
            ->findAll();
    }

    /**
     * Check if a user is already archived
     */
    public function isUserArchived($userId)
    {
        return $this->where('user_id', $userId)->first() !== null;
    }
}
