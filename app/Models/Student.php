<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Student extends Model
{
    protected $table = 'students';
    protected $fillable = ['student_name', 'class_id', 'active'];

    // Quan hệ
    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject')
            ->withPivot(['score', 'registered_at'])
            ->withTimestamps();
    }

    // Local Scope cho bài 5
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // Global Scope cho bài 5
    protected static function booted()
    {
        static::addGlobalScope('orderByName', function (Builder $builder) {
            $builder->orderBy('student_name', 'asc');
        });
    }
}
