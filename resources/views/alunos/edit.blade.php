@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        Editar Aluno
    </div>

    <div class="card-body">
        <form action="{{ route('alunos.update', $aluno->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nome do aluno</label>
                <input 
                    type="text" 
                    name="nome" 
                    class="form-control" 
                    value="{{ $aluno->nome }}" 
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Turma</label>
                <select name="turma_id" class="form-select" required>
                    @foreach($turmas as $turma)
                        <option value="{{ $turma->id }}" @if($aluno->turma_id == $turma->id) selected @endif>
                            {{ $turma->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-warning">
                Atualizar
            </button>

            <a href="{{ route('turmas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</div>

@endsection