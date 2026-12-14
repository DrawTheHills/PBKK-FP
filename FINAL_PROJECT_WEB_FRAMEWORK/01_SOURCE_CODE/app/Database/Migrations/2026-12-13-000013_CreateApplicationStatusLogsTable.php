<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApplicationStatusLogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'application_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'from_status' => [
                'type'       => 'ENUM',
                'constraint' => ['baru', 'penyaringan', 'wawancara', 'penawaran', 'diterima', 'ditolak', 'dibatalkan'],
                'null'       => true,
                'default'    => null,
            ],
            'to_status' => [
                'type'       => 'ENUM',
                'constraint' => ['baru', 'penyaringan', 'wawancara', 'penawaran', 'diterima', 'ditolak', 'dibatalkan'],
            ],
            'changed_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
            'note' => [
                'type'    => 'TEXT',
                'null'    => true,
                'default' => null,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('application_id', false, false, 'idx_app_status_logs_app_id');
        $this->forge->addKey('changed_by', false, false, 'idx_app_status_logs_changed_by');
        $this->forge->createTable('application_status_logs', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('application_status_logs', true);
    }
}
