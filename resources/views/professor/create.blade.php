@extends('layouts.app')
@section('title', 'Dados do Professor')
@section('content')
<h1>Cadastro Do Professor</h1> 
   <form action="{{ route("Professor.store") }}" method="post"enctype="multipart/form-data">
    @csrf
    <label for="">Disciplina</label>
    <input type="text" name="Disciplina" id="Disciplina">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome">
    <div class="row mb-3">
    <div class="col-md-6"
    <label for="foto" class="form-label">Foto</label>
    <input type="file" name="foto" id="foto">
    </div>
    </div>
    <button type="submit">Salvar</button>
    </form>