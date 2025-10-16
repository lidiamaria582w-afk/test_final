@extends('layouts.app')
@section('title', 'Editar Professor')
@section('content')
     <h1>Editar Professor</h1> 
   <form action="{{  route("Professor.update",$Professor) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">ID</label>
    <input type="text" name="ID" id="ID" value="{{ $Curso->Disciplina }}">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome" value="{{ $Curso->nome }}">
    <button type="submit">Salvar</button>
   </form>
@endsection