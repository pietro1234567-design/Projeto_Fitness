<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nome', 'email', 'telefone', 'especialidade', 'senha'])]
#[Hidden(['senha'])]
class Professor extends Model
{
    protected $table = 'professores';
}
