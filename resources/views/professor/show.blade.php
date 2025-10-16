@extends('layouts.app')
@section('title', 'Dados do aluno')
@section('content')
    <h1>Dados do Professor</h1>
    <p>Disciplina {{$Professor->Disciplina}}</p>
    <p>Nome: {{$Professor->nome}}</p>
    <img src="{{ asset($Professor->foto) }}" alt="" style="max-width: 400px">
@endsection