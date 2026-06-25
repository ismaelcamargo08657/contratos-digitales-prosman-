<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoModel extends Model
{

    use HasFactory;
    protected $table = 'contratos';
    protected $ident = 'id'; 
    protected $fillable = [
        'idColaborador',
        'idCallCenter',
        'correo',
        'status',
        'status_ine',
        'created_at',
        'updated_at',
      
    ];

    protected $hidden = [
        'password',
    ];
    public function getAuthIdentifierName()
    {
        return 'correo';
    }
}
