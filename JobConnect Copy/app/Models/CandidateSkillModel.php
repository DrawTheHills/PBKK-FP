<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateSkillModel extends Model
{
    protected $table            = 'candidate_skills';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'candidate_id',
        'skill_id',
    ];

    protected $useTimestamps = false;
}
