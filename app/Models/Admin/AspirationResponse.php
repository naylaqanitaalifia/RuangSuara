<?php

namespace App\Models\Admin;

use App\Models\Student\Aspiration;
use Illuminate\Database\Eloquent\Model;

class AspirationResponse extends Model
{
    protected $fillable = [
        'admin_id',
        'aspiration_id',
        'status',
        'feedback',
    ];

    protected $attributes = [
        'status' => 'Menunggu'
    ];

    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    public function aspiration() {
        return $this->belongsTo(Aspiration::class);
    }
}
