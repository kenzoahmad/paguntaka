<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'majors';
    protected $fillable = ['name', 'code', 'description'];

    public function classes()
    {
        return $this->hasMany(Kelas::class, 'major_id');
    }
}
