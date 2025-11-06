<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixPresetsIdNullable extends Migration
{
    public function up()
    {
        // Make presets_id nullable in documents table
        $this->forge->modifyColumn('documents', [
            'presets_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
        ]);

        // Update foreign key constraint to allow NULL values
        $this->forge->dropForeignKey('documents', 'documents_presets_id_foreign');
        $this->forge->addForeignKey('presets_id', 'presets', 'id', 'CASCADE', 'SET NULL', 'documents_presets_id_foreign');
    }

    public function down()
    {
        // Revert presets_id to NOT NULL
        $this->forge->modifyColumn('documents', [
            'presets_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
        ]);

        // Restore original foreign key constraint
        $this->forge->dropForeignKey('documents', 'documents_presets_id_foreign');
        $this->forge->addForeignKey('presets_id', 'presets', 'id', 'CASCADE', 'RESTRICT', 'documents_presets_id_foreign');
    }
}
