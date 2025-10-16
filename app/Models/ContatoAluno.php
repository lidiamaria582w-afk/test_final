<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContatoAluno extends Model
{
    protected $table= 'contato_Aluno';
    protected $fillable = ['Aluno_id', 'telefone'];
    public $timestamps = false;

    public function aluno()
    {
        return $this->belongTo(aluno::class);
    }
}
