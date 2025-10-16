<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    //
    protected $table ='Aluno';
    protected $fillable = ['matricula', 'nome', 'email', 'data_nascimcrudcrudento', 'foto'];
    public $timestamps = false;

 public function turmas()

    {
    return $this->belongsTo(turma::class);
    }

    public function ContatoAluno()
    {
        return $this->hasOne(ContatoAluno::class);
    }
}
