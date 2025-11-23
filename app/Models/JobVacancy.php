<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    use HasFactory;
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'description',
        'location',
        'company',
        'logo',
        'salary',
        'job_type',
    ];
      protected $casts = [
       'salary' => 'integer',
  ];
  public function applications()
  {
      return $this->hasMany(\App\Models\Application::class, 'job_id');
  }
}
