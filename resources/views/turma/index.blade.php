@extends('layouts.app')
@section('title', 'Lista de turmas')
@section('content')
    <h1>Lista de turmas</h1>
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Descrição</th>
        </thead>
        <tbody>
            <tr>
            @foreach($turmas as $turma)
            <td>{{$turma->descricao}}</td>
             <td>
                <a class="btn btn-success" href="{{ route('turma.edit', $turma->id) }}">Editar</a>
            </td>
                <form action="{{ route('turma.destroy',$turma->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Excluir</button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection'