<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    //
    protected $table = "turma";
    protected $fillable = ['descricao', 'curso_id'];
    public $timestamps = false;

    public function Curso()

    {
    return $this->belongsTo(curso::class);
    }
     public function alunos()

    {
    return $this->belongsTo(aluno::class, 'turma_aluno');
    }
}