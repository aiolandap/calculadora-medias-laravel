<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use Illuminate\Http\Request;

class TurmaController extends Controller
{
    public function index()
{
    $turmas = Turma::with('alunos.nota')->get();

    return view('turmas.index', compact('turmas'));
}
    public function create()
    {
        return view('turmas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        Turma::create([
            'nome' => $request->nome,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Turma cadastrada com sucesso!');
    }

    public function edit(Turma $turma)
    {
        if ($turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        return view('turmas.edit', compact('turma'));
    }

    public function update(Request $request, Turma $turma)
    {
        if ($turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $turma->update([
            'nome' => $request->nome,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Turma atualizada com sucesso!');
    }

    public function destroy(Turma $turma)
    {
        if ($turma->fechada) {
            return redirect()->route('turmas.index')->with('error', 'Essa turma está fechada.');
        }

        $turma->delete();

        return redirect()->route('turmas.index')->with('success', 'Turma excluída com sucesso!');
    }

    public function fechar(Turma $turma)
    {
        $turma->update([
            'fechada' => true,
        ]);

        return redirect()->route('turmas.index')->with('success', 'Turma fechada com sucesso!');
    }
}