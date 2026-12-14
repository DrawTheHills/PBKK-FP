<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCandidateInterestsTable extends Migration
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
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['candidate_id', 'category_id'], 'uq_candidate_interests_pair');
        $this->forge->addKey('category_id', false, false, 'idx_candidate_interests_category_id');
        $this->forge->createTable('candidate_interests', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('candidate_interests', true);
    }
}
