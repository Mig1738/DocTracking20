<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLastLoginToAccount extends Migration
{
    public function up()
    {
        $this->forge->addColumn('account', [
            'last_login' => [
                'type' => 'DATETIME',
                'null' => true,
                'comment' => 'Last login timestamp'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('account', 'last_login');
    }
}
