<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $table = 'teachers';

    protected $fillable = [
        'nip',
        'name',
        'email',
        'phone',
        'subject_id',
        'role',
    ];

    public function subjects()
    {
        return $this->hasMany(Mapel::class, 'teacher_id');
    }
}
