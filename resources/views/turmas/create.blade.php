@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Cadastrar Turma
    </div>

    <div class="card-body">
        <form action="{{ route('turmas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome da turma</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Salvar</button>

            <a href="{{ route('turmas.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</div>

@endsection