<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'rombel_id',
        'rayon_id',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function rombel() {
        return $this->belongsTo(Rombel::class);
    }

    public function rayon() {
        return $this->belongsTo(Rayon::class);
    }

    public function aspirations() {
        return $this->hasMany(Aspiration::class);
    }
}
