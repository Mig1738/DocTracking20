<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArchivedDocumentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'document_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'information' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'document_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'barcode_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'current_office' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'authorized_departments' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'presets_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'archived_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'archived_at' => [
                'type' => 'DATETIME',
            ],
            'reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'dt_created' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'dt_updated' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('document_id');
        $this->forge->addKey('archived_by');
        $this->forge->addKey('account_id');
        $this->forge->createTable('archived_documents');
    }

    public function down()
    {
        $this->forge->dropTable('archived_documents');
    }
}
