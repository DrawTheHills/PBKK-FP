<?php

namespace App\Models;

use CodeIgniter\Model;

class SwipeModel extends Model
{
    protected $table            = 'swipes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'actor_role',
        'candidate_id',
        'job_id',
        'direction',
        'score_snapshot',
        'created_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
