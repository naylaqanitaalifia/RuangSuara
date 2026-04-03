<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Rayon extends Model
{
    protected $fillable = [
        'name',
    ];

    public function students() {
        return $this->hasMany(Student::class);
    }
}
