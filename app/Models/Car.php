<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'client_id',
        'type',
        'registered',
        'ownbrand',
        'accident',
    ];

    protected $casts = [
        'registered' => 'datetime',
        'ownbrand' => 'boolean',
        'accident' => 'integer',
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function services() {
        return $this->hasMany(Service::class);
    }
}
