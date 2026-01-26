<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamworkEvento extends Model
{
    protected $connection = 'teamwork'; 
    protected $table = 'evento';        
    public $timestamps = false;

    protected $fillable = [
        'colaborador_id',
        'tipo_contrato',
        'tipo_actividad',
        'fecha',
    ];
}
