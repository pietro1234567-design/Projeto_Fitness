<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nome', 'email', 'telefone', 'senha'])]
#[Hidden(['senha'])]
class Aluno extends Model
{
    public $timestamps = false;
}
