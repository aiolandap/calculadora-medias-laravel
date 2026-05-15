@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Editar Notas - {{ $nota->aluno->nome }}
    </div>

    <div class="card-body">
        <form action="{{ route('notas.update', $nota->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 1</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="10" 
                        name="nota1" 
                        class="form-control" 
                        value="{{ $nota->nota1 }}" 
                        required
                    >
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 2</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="10" 
                        name="nota2" 
                        class="form-control" 
                        value="{{ $nota->nota2 }}" 
                        required
                    >
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 3</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="10" 
                        name="nota3" 
                        class="form-control" 
                        value="{{ $nota->nota3 }}" 
                        required
                    >
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 4</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="10" 
                        name="nota4" 
                        class="form-control" 
                        value="{{ $nota->nota4 }}" 
                        required
                    >
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nota da recuperação</label>
                <input 
                    type="number" 
                    step="0.01" 
                    min="0" 
                    max="10" 
                    name="recuperacao" 
                    class="form-control" 
                    value="{{ $nota->recuperacao }}"
                >

                <small class="text-muted">
                    Preencha apenas se o aluno estiver em recuperação.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                Atualizar Notas
            </button>

            <a href="{{ route('turmas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</div>

@endsection