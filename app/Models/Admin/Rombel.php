<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $fillable = [
        'name',
    ];

    public function students() {
        return $this->hasMany(Student::class);
    }
}
