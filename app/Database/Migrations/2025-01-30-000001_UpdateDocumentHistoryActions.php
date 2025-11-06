<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateDocumentHistoryActions extends Migration
{
    public function up()
    {
        // Update the action ENUM to include new actions
        $this->forge->modifyColumn('document_history', [
            'action' => [
                'type' => 'ENUM',
                'constraint' => ['created', 'received', 'forwarded', 'completed', 'rejected', 'signed', 'forward'],
                'null' => false,
                'comment' => 'Action performed on the document'
            ]
        ]);
    }

    public function down()
    {
        // Revert to original ENUM values
        $this->forge->modifyColumn('document_history', [
            'action' => [
                'type' => 'ENUM',
                'constraint' => ['created', 'received', 'forwarded', 'completed', 'rejected'],
                'null' => false,
                'comment' => 'Action performed on the document'
            ]
        ]);
    }
}
