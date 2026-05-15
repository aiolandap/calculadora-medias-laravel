<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function media()
{
    $nota1 = (float) $this->nota1;
    $nota2 = (float) $this->nota2;
    $nota3 = (float) $this->nota3;
    $nota4 = (float) $this->nota4;

    return ($nota1 + $nota2 + $nota3 + $nota4) / 4;
}
    public function create(Request $request)
{
    $aluno = Aluno::findOrFail($request->aluno_id);

    return view('notas.create', compact('aluno'));
}

    public function store(Request $request)
    {
        $request->validate([
            'aluno_id' => 'required|exists:alunos,id',
            'nota1' => 'required|numeric|min:0|max:10',
            'nota2' => 'required|numeric|min:0|max:10',
            'nota3' => 'required|numeric|min:0|max:10',
            'nota4' => 'required|numeric|min:0|max:10',
            'recuperacao' => 'nullable|numeric|min:0|max:10',
        ]);

        $aluno = Aluno::findOrFail($request->aluno_id);

        if ($aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        Nota::updateOrCreate(
            ['aluno_id' => $request->aluno_id],
            [
                'nota1' => $request->nota1,
                'nota2' => $request->nota2,
                'nota3' => $request->nota3,
                'nota4' => $request->nota4,
                'recuperacao' => $request->recuperacao,
            ]
        );

        return redirect()->route('turmas.index')->with('success', 'Notas salvas com sucesso!');
    }

    public function edit(Nota $nota)
    {
        if ($nota->aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        return view('notas.edit', compact('nota'));
    }

    public function update(Request $request, Nota $nota)
    {
        if ($nota->aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $request->validate([
            'nota1' => 'required|numeric|min:0|max:10',
            'nota2' => 'required|numeric|min:0|max:10',
            'nota3' => 'required|numeric|min:0|max:10',
            'nota4' => 'required|numeric|min:0|max:10',
            'recuperacao' => 'nullable|numeric|min:0|max:10',
        ]);

        $nota->update([
            'nota1' => $request->nota1,
            'nota2' => $request->nota2,
            'nota3' => $request->nota3,
            'nota4' => $request->nota4,
            'recuperacao' => $request->recuperacao,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Notas atualizadas com sucesso!');
    }

    public function destroy(Nota $nota)
    {
        if ($nota->aluno->turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $nota->delete();

        return redirect()->route('turmas.index')->with('success', 'Notas excluídas com sucesso!');
    }
}