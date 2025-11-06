<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAuthorizedDepartmentsToDocuments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('documents', [
            'authorized_departments' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array of department names authorized to access this document'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', 'authorized_departments');
    }
}
