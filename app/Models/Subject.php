<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'subjects';
    protected $fillable = ['subject_name'];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_subject')
            ->withPivot(['score', 'registered_at'])
            ->withTimestamps();
    }
}
