<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';
    protected $primaryKey = 'iddepartamento';
    protected $fillable = ['nombredepartamento', 'codigodepartamento'];

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'iddepartamento');
    }
}
