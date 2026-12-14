<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMatchesTable extends Migration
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
            'job_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'match_score' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
            ],
            'score_breakdown' => [
                'type' => 'JSON',
            ],
            'matched_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['candidate_id', 'job_id'], 'uq_matches_candidate_job');
        $this->forge->addKey('job_id', false, false, 'idx_matches_job_id');
        $this->forge->addKey('matched_at', false, false, 'idx_matches_matched_at');
        $this->forge->createTable('matches', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('matches', true);
    }
}
