<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateProfileModel extends Model
{
    protected $table            = 'candidate_profiles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'headline',
        'bio',
        'photo_path',
        'city',
        'district',
        'education_level',
        'experience_years',
        'productive_hours',
        'work_mode',
        'work_style',
        'env_pace',
        'overtime_tolerance',
        'comm_style',
        'max_commute_minutes',
        'is_complete',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByUserId(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }
}
