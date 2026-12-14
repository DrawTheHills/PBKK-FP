<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJobSkillsTable extends Migration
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
            'job_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'skill_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['job_id', 'skill_id'], 'uq_job_skills_pair');
        $this->forge->addKey('skill_id', false, false, 'idx_job_skills_skill_id');
        $this->forge->createTable('job_skills', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('job_skills', true);
    }
}
