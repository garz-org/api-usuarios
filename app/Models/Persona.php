<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'personas';

    protected $fillable = [
        'user_id',
        'nombre',
        'apellido',
        'biografia',
        'foto',
        'publico'
    ];

    public function User() {
        return $this->belongsTo(User::class);
    }

    public function EsAmigoDe() {
        return $this->hasMany(EsAmigoDe::class);
    }
}
