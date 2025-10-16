@extends('layouts.app')
@section('title', 'Editar Aluno')
@section('content')
     <h1>Editar Aluno</h1> 
   <form action="{{  route("aluno.update",$aluno) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">Matrícula</label>
    <input type="text" name="matricula" id="matricula" value="{{ $aluno->matricula }}">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome" value="{{ $aluno->nome }}">
    <label for="Email"></label>
     <input type="text" name="email" id="email" value="{{ $aluno->email }}">
    <label for="Data De Nascimento"></label>
    <input type="date" name="data_nascimento" id="data_nascimento" value="{{ $aluno->data_nascimento }}">
    <button type="submit">Salvar</button>
   </form>
@endsection