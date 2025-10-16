<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professor;


class ProfessorController extends Controller
{
    //
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Professores=Professor::all();
        return view ('Professor.index', compact('Professores'));
        
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Professor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo. '-' . time() . '.' . $extensao_arquivo;

        $request->foto->move(public_path('imagens'), $foto);
        
        Professor::create([
            'Disciplina'=> $request->Disciplina,
             'nome'=> $request->nome,
                'foto'=> 'imagens/'. $foto,
        ]);

        return redirect()->route('Professor.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Profressor = Professor::find($id);
        return view('Professor.show', compact('Professor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $Profressor = Aluno::find($id);
        return view ('Professor.edit', compact('Professor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
          $Professor = Professor::find($id);
        $Professor->delete();
        return redirect()->route('Professor.index');

    }
}
