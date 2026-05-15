<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function create()
    {
        $turmas = Turma::all();

        return view('alunos.create', compact('turmas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'turma_id' => 'required|exists:turmas,id',
        ]);

        $turma = Turma::findOrFail($request->turma_id);

        if ($turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        Aluno::create([
            'nome' => $request->nome,
            'turma_id' => $request->turma_id,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Aluno cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $aluno = Aluno::findOrFail($id);
        $turmas = Turma::all();

        return view('alunos.edit', compact('aluno', 'turmas'));
    }

    public function update(Request $request, $id)
    {
        $aluno = Aluno::findOrFail($id);

        if ($aluno->turma && $aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'turma_id' => 'required|exists:turmas,id',
        ]);

        $novaTurma = Turma::findOrFail($request->turma_id);

        if ($novaTurma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Não é possível mover aluno para uma turma fechada.');
        }

        $aluno->update([
            'nome' => $request->nome,
            'turma_id' => $request->turma_id,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Aluno atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $aluno = Aluno::findOrFail($id);

        if ($aluno->turma && $aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $aluno->delete();

        return redirect()->route('turmas.index')->with('success', 'Aluno excluído com sucesso!');
    }
}