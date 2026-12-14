<?php

namespace App\Models;

use CodeIgniter\Model;

class JobSkillModel extends Model
{
    protected $table            = 'job_skills';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'job_id',
        'skill_id',
    ];

    protected $useTimestamps = false;
}
