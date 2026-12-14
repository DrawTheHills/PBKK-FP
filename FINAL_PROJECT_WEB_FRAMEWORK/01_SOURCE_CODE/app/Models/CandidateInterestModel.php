<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateInterestModel extends Model
{
    protected $table            = 'candidate_interests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'candidate_id',
        'category_id',
    ];

    protected $useTimestamps = false;
}
