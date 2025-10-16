<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    //
      protected $table ='Professor';
    protected $fillable = ['nome', 'Disciplina', 'foto'];
    public $timestamps = false;
}
