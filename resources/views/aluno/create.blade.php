@extends('layouts.app')
@section('title', 'Dados do aluno')
@section('content')
<h1>Cadastro Do Aluno</h1> 
   <form action="{{ route("aluno.store") }}" method="post"enctype="multipart/form-data">
    @csrf
    <label for="">Matrícula</label>
    <input type="text" name="matricula" id="matricula">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome">
    <label for="Email"></label>
     <input type="text" name="email" id="email">
    <label for="Data De Nascimento"></label>
    <input type="date" name="data_nascimento" id="data_nascimento">
    <div class="row mb-3">
    <div class="col-md-6"
    <label for="foto" class="form-label">Foto</label>
    <input type="file" name="foto" id="foto">
    </div>
    </div>
    <button type="submit">Salvar</button>
    </form>