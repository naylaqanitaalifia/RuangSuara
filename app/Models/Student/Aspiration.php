<?php

namespace App\Models\Student;

use App\Models\Admin\AspirationResponse;
use App\Models\Admin\Category;
use App\Models\Admin\Student;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    protected $fillable = [
        'student_id',
        'category_id',
        'title',
        'description',
        'location',
        'proof',
    ];

    protected $casts = [
        'proof' => 'array'
    ];

    public function student() {
        return $this->belongsTo(Student::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function responses() {
        return $this->hasMany(AspirationResponse::class);
    }
}
