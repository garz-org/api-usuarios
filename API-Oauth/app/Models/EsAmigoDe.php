<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EsAmigoDe extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'es_amigo_de';

    protected $fillable = [
        'persona1_id',
        'persona2_id'
    ];

    public function Persona() {
        return $this->belongsTo(Persona::class);
    }
}
