@extends('layouts.app')
@section('title', 'Lista de Professor')
@section('content')
    <h1>Lista de Professor</h1>
    <table class="table table-bordered">
     <thead class="thead-light">
            <th>Matricula</th>
            <th>Nome</th>
        </thead>
        <tbody>
            @foreach($Professores as $Professor)
            <tr>
            <td>{{$Professor->Disciplina}}</td>
            <td>{{$Professor->nome}}</td>
            <td>
                <a class="btn btn-success" href="{{ route('Professor.edit', $Professor->id) }}">Editar</a></td>
            <td>
                <a class="btn btn-info" href="{{ route('Professor.show', $Professor->id) }}">Visualizar</a></td>
            
            <td>
                <form action="{{ route('Professor.destroy',$Professor->id) }}" method="post">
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