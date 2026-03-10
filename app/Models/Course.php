<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Enrrollment;
use App\Models\Student;

class Course extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'name',
        'code',
        'description',
        'credits',
        'teacher_id',
        'academic_period_id',
        'capacity',
        'status',
    ];
    public function enrollments()
    {
        return $this->hasMany(Enrrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }
}
