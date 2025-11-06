<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDocumentHistoryTable extends Migration
{
    public function up()
    {
        // Create document_history table for tracking document actions
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'document_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'action' => [
                'type' => 'ENUM',
                'constraint' => ['created', 'received', 'forwarded', 'completed', 'rejected'],
                'null' => false,
                'comment' => 'Action performed on the document'
            ],
            'from_office' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Office that performed the action'
            ],
            'to_office' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Office that will receive the document (for forwarding)'
            ],
            'performed_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'User who performed the action'
            ],
            'performed_by_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Name of person who performed the action'
            ],
            'comments' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Comments or notes about the action'
            ],
            'action_date' => [
                'type' => 'DATETIME',
                'null' => false,
                'comment' => 'Date and time when action was performed'
            ]
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('document_id', false, false);
        $this->forge->addKey('action', false, false);
        $this->forge->addKey('action_date', false, false);
        $this->forge->addKey('performed_by', false, false);

        $this->forge->createTable('document_history');
    }

    public function down()
    {
        $this->forge->dropTable('document_history');
    }
}
