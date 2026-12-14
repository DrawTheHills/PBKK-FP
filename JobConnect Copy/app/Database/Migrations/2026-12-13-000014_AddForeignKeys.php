<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddForeignKeys extends Migration
{
    /**
     * Daftar seluruh relasi kunci asing sesuai plan.md bagian 4.3 dan Pasal VIII.1.
     *
     * @var list<array{table: string, name: string, column: string, ref_table: string, ref_column: string, on_delete: string}>
     */
    private array $foreignKeys = [
        [
            'table'      => 'users',
            'name'       => 'fk_users_company_id',
            'column'     => 'company_id',
            'ref_table'  => 'companies',
            'ref_column' => 'id',
            'on_delete'  => 'SET NULL',
        ],
        [
            'table'      => 'candidate_profiles',
            'name'       => 'fk_candidate_profiles_user_id',
            'column'     => 'user_id',
            'ref_table'  => 'users',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'jobs',
            'name'       => 'fk_jobs_company_id',
            'column'     => 'company_id',
            'ref_table'  => 'companies',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'jobs',
            'name'       => 'fk_jobs_category_id',
            'column'     => 'category_id',
            'ref_table'  => 'job_categories',
            'ref_column' => 'id',
            'on_delete'  => 'RESTRICT',
        ],
        [
            'table'      => 'candidate_skills',
            'name'       => 'fk_candidate_skills_candidate_id',
            'column'     => 'candidate_id',
            'ref_table'  => 'candidate_profiles',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'candidate_skills',
            'name'       => 'fk_candidate_skills_skill_id',
            'column'     => 'skill_id',
            'ref_table'  => 'skills',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'job_skills',
            'name'       => 'fk_job_skills_job_id',
            'column'     => 'job_id',
            'ref_table'  => 'jobs',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'job_skills',
            'name'       => 'fk_job_skills_skill_id',
            'column'     => 'skill_id',
            'ref_table'  => 'skills',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'candidate_interests',
            'name'       => 'fk_candidate_interests_candidate_id',
            'column'     => 'candidate_id',
            'ref_table'  => 'candidate_profiles',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'candidate_interests',
            'name'       => 'fk_candidate_interests_category_id',
            'column'     => 'category_id',
            'ref_table'  => 'job_categories',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'swipes',
            'name'       => 'fk_swipes_candidate_id',
            'column'     => 'candidate_id',
            'ref_table'  => 'candidate_profiles',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'swipes',
            'name'       => 'fk_swipes_job_id',
            'column'     => 'job_id',
            'ref_table'  => 'jobs',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'matches',
            'name'       => 'fk_matches_candidate_id',
            'column'     => 'candidate_id',
            'ref_table'  => 'candidate_profiles',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'matches',
            'name'       => 'fk_matches_job_id',
            'column'     => 'job_id',
            'ref_table'  => 'jobs',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'applications',
            'name'       => 'fk_applications_match_id',
            'column'     => 'match_id',
            'ref_table'  => 'matches',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'applications',
            'name'       => 'fk_applications_candidate_id',
            'column'     => 'candidate_id',
            'ref_table'  => 'candidate_profiles',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'applications',
            'name'       => 'fk_applications_job_id',
            'column'     => 'job_id',
            'ref_table'  => 'jobs',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'application_status_logs',
            'name'       => 'fk_app_status_logs_application_id',
            'column'     => 'application_id',
            'ref_table'  => 'applications',
            'ref_column' => 'id',
            'on_delete'  => 'CASCADE',
        ],
        [
            'table'      => 'application_status_logs',
            'name'       => 'fk_app_status_logs_changed_by',
            'column'     => 'changed_by',
            'ref_table'  => 'users',
            'ref_column' => 'id',
            'on_delete'  => 'SET NULL',
        ],
    ];

    public function up()
    {
        foreach ($this->foreignKeys as $fk) {
            $sql = sprintf(
                'ALTER TABLE `%s` ADD CONSTRAINT `%s` FOREIGN KEY (`%s`) REFERENCES `%s`(`%s`) ON DELETE %s ON UPDATE CASCADE',
                $fk['table'],
                $fk['name'],
                $fk['column'],
                $fk['ref_table'],
                $fk['ref_column'],
                $fk['on_delete']
            );
            $this->db->query($sql);
        }
    }

    public function down()
    {
        foreach (array_reverse($this->foreignKeys) as $fk) {
            $sql = sprintf(
                'ALTER TABLE `%s` DROP FOREIGN KEY `%s`',
                $fk['table'],
                $fk['name']
            );
            $this->db->query($sql);
        }
    }
}
