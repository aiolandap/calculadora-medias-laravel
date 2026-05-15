@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        Editar Turma
    </div>

    <div class="card-body">
        <form action="{{ route('turmas.update', $turma->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nome da turma</label>
                <input 
                    type="text" 
                    name="nome" 
                    class="form-control" 
                    value="{{ $turma->nome }}" 
                    required
                >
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