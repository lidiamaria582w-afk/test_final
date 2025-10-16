@extends('layouts.app')
@section('title', 'Editar Professor')
@section('content')
     <h1>Editar Professor</h1> 
   <form action="{{  route("Professor.update",$Professor) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">Disciplina</label>
    <input type="text" name="Disciplina" id="Disciplina" value="{{ $Professor->Disciplina }}">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome" value="{{ $Professor->nome }}">
    <label for="Email"></label>
    <button type="submit">Salvar</button>
   </form>
@endsection