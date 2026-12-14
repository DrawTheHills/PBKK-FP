<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCandidateProfilesTable extends Migration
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
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'headline' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'default'    => null,
            ],
            'bio' => [
                'type'    => 'TEXT',
                'null'    => true,
                'default' => null,
            ],
            'photo_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
            ],
            'city' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
            ],
            'district' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
            ],
            'education_level' => [
                'type'       => 'ENUM',
                'constraint' => ['sma', 'd3', 's1', 's2', 's3'],
                'null'       => true,
                'default'    => null,
            ],
            'experience_years' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'productive_hours' => [
                'type'       => 'ENUM',
                'constraint' => ['pagi', 'siang', 'malam', 'fleksibel'],
                'null'       => true,
                'default'    => null,
            ],
            'work_mode' => [
                'type'       => 'ENUM',
                'constraint' => ['wfo', 'hybrid', 'wfh'],
                'null'       => true,
                'default'    => null,
            ],
            'work_style' => [
                'type'       => 'ENUM',
                'constraint' => ['mandiri', 'campuran', 'kolaboratif'],
                'null'       => true,
                'default'    => null,
            ],
            'env_pace' => [
                'type'       => 'ENUM',
                'constraint' => ['tenang', 'seimbang', 'dinamis'],
                'null'       => true,
                'default'    => null,
            ],
            'overtime_tolerance' => [
                'type'       => 'ENUM',
                'constraint' => ['jarang', 'sesekali', 'sering'],
                'null'       => true,
                'default'    => null,
            ],
            'comm_style' => [
                'type'       => 'ENUM',
                'constraint' => ['tertulis', 'campuran', 'lisan'],
                'null'       => true,
                'default'    => null,
            ],
            'max_commute_minutes' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
            'is_complete' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('user_id', 'uq_candidate_profiles_user_id');
        $this->forge->addKey('is_complete', false, false, 'idx_candidate_profiles_is_complete');
        $this->forge->createTable('candidate_profiles', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('candidate_profiles', true);
    }
}
