@extends('layouts.app')
@section('title', 'Dados do Professor')
@section('content')
<h1>Cadastro Do Professor</h1> 
   <form action="{{ route("Professor.store") }}" method="post"enctype="multipart/form-data">
    @csrf
    <label for="">ID</label>
    <input type="text" name="ID" id="ID">
    <label for="">Nome</label>
    <input type="text" name="nome" id="nome">
    <button type="submit">Salvar</button>
    </form>