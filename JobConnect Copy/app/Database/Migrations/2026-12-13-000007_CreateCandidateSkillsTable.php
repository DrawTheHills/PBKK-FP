<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCandidateSkillsTable extends Migration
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
            'candidate_id' => [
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
        $this->forge->addUniqueKey(['candidate_id', 'skill_id'], 'uq_candidate_skills_pair');
        $this->forge->addKey('skill_id', false, false, 'idx_candidate_skills_skill_id');
        $this->forge->createTable('candidate_skills', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('candidate_skills', true);
    }
}
