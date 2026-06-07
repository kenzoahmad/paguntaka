<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'nisn',
        'name',
        'email',
        'birth_place',
        'birth_date',
        'gender',
        'phone',
        'address',
        'major_id',
        'class_id',
        'guardian_name',
        'guardian_phone',
        'status',
    ];

    public function major()
    {
        return $this->belongsTo(Jurusan::class, 'major_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    public function grades()
    {
        return $this->hasMany(Nilai::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }
}
