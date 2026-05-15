@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-success text-white">
        Cadastrar Aluno
    </div>

    <div class="card-body">
        <form action="{{ route('alunos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome do aluno</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Turma</label>
                <select name="turma_id" class="form-select" required>
                    <option value="">Selecione uma turma</option>

                    @foreach($turmas as $turma)
                        <option value="{{ $turma->id }}">
                            {{ $turma->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Salvar</button>

            <a href="{{ route('turmas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</div>

@endsection