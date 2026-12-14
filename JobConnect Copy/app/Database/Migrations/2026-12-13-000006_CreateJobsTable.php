<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJobsTable extends Migration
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
            'company_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 170,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'city' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'district' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'salary_min' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
            'salary_max' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
            'min_education' => [
                'type'       => 'ENUM',
                'constraint' => ['sma', 'd3', 's1', 's2', 's3'],
                'default'    => 'sma',
            ],
            'min_experience_years' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'work_hours' => [
                'type'       => 'ENUM',
                'constraint' => ['pagi', 'siang', 'malam', 'fleksibel'],
            ],
            'work_mode' => [
                'type'       => 'ENUM',
                'constraint' => ['wfo', 'hybrid', 'wfh'],
            ],
            'work_style' => [
                'type'       => 'ENUM',
                'constraint' => ['mandiri', 'campuran', 'kolaboratif'],
            ],
            'env_pace' => [
                'type'       => 'ENUM',
                'constraint' => ['tenang', 'seimbang', 'dinamis'],
            ],
            'overtime_expectation' => [
                'type'       => 'ENUM',
                'constraint' => ['jarang', 'sesekali', 'sering'],
            ],
            'comm_style' => [
                'type'       => 'ENUM',
                'constraint' => ['tertulis', 'campuran', 'lisan'],
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['draft', 'published', 'archived'],
                'default'    => 'draft',
            ],
            'view_count' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'published_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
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
        $this->forge->addUniqueKey('slug', 'uq_jobs_slug');
        $this->forge->addKey('company_id', false, false, 'idx_jobs_company_id');
        $this->forge->addKey('category_id', false, false, 'idx_jobs_category_id');
        $this->forge->addKey('status', false, false, 'idx_jobs_status');
        $this->forge->addKey('published_at', false, false, 'idx_jobs_published_at');
        $this->forge->createTable('jobs', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('jobs', true);
    }
}
