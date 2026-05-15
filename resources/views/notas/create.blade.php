@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Lançar Notas - {{ $aluno->nome }}
    </div>

    <div class="card-body">
        <form action="{{ route('notas.store') }}" method="POST">
            @csrf

            <input type="hidden" name="aluno_id" value="{{ $aluno->id }}">

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 1</label>
                    <input type="number" step="0.01" min="0" max="10" name="nota1" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 2</label>
                    <input type="number" step="0.01" min="0" max="10" name="nota2" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 3</label>
                    <input type="number" step="0.01" min="0" max="10" name="nota3" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 4</label>
                    <input type="number" step="0.01" min="0" max="10" name="nota4" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nota da recuperação</label>
                <input type="number" step="0.01" min="0" max="10" name="recuperacao" class="form-control">

                <small class="text-muted">
                    Preencha apenas se o aluno ficar com conceito C.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                Salvar Notas
            </button>

            <a href="{{ route('turmas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</div>

@endsection