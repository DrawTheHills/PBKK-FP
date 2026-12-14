<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSwipesTable extends Migration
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
            'actor_role' => [
                'type'       => 'ENUM',
                'constraint' => ['candidate', 'recruiter'],
            ],
            'candidate_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'job_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'direction' => [
                'type'       => 'ENUM',
                'constraint' => ['right', 'left'],
            ],
            'score_snapshot' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['actor_role', 'candidate_id', 'job_id'], 'uq_swipes_actor_candidate_job');
        $this->forge->addKey('candidate_id', false, false, 'idx_swipes_candidate_id');
        $this->forge->addKey('job_id', false, false, 'idx_swipes_job_id');
        $this->forge->addKey(['job_id', 'actor_role', 'direction'], false, false, 'idx_swipes_job_actor_dir');
        $this->forge->createTable('swipes', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('swipes', true);
    }
}
