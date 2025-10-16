@extends('layouts.app')
@section('title', 'Editar turma')
@section('content')
     <h1>Editar turma</h1> 
   <form action="{{  route("turma.update",$turma->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label for="">Descricao</label>
    <input type="text" name="descricao" id="descricao" value="{{ $curso->descricao }}">
    <button type="submit">Salvar</button>
   </form>
@endsection