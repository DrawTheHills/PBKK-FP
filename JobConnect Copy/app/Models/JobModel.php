<?php

namespace App\Models;

use CodeIgniter\Model;

class JobModel extends Model
{
    protected $table            = 'jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id',
        'category_id',
        'title',
        'slug',
        'description',
        'city',
        'district',
        'salary_min',
        'salary_max',
        'min_education',
        'min_experience_years',
        'work_hours',
        'work_mode',
        'work_style',
        'env_pace',
        'overtime_expectation',
        'comm_style',
        'status',
        'view_count',
        'published_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
