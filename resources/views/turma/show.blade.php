@extends('layouts.app')
@section('title', 'Dados Do turma')
@section('content')
    <h1>Dados Do turma</h1>
    <p>descricao: {{$turma->descricao}}</p>
    <p>Curso: {{$turma->turma->curso->nome}}</p>
@endsection