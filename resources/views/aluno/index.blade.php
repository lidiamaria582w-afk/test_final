@extends('layouts.app')
@section('title', 'Lista de Aluno')
@section('content')
    <h1>Lista de Aluno</h1>
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Matricula</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Data De Nascimento</th>
            <th>Opções</th>
        </thead>
        <tbody>
            <tr>
            @foreach($alunos as $aluno)
            <td>{{$aluno->matricula}}</td>
            <td>{{$aluno->nome}}</td>
            <td>{{$aluno->email}}</td>
            <td>{{$aluno->data_nascimento}}</td>
            <td>
                <a class="btn btn-success" href="{{ route('aluno.edit', $aluno->id) }}">Editar</a></td>
            <td>
                <a class="btn btn-info" href="{{ route('aluno.show', $aluno->id) }}">Visualizar</a></td>
            
            <td>
                <form action="{{ route('aluno.destroy',$aluno->id) }}" method="post">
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