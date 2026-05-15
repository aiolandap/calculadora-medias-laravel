@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Turmas</h2>

    <div>
        <a href="{{ route('turmas.create') }}" class="btn btn-primary">
            Nova Turma
        </a>

        <a href="{{ route('alunos.create') }}" class="btn btn-success">
            Novo Aluno
        </a>
    </div>
</div>

@if($turmas->count() == 0)
    <div class="alert alert-info">
        Nenhuma turma cadastrada ainda.
    </div>
@endif

@foreach($turmas as $turma)

    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">

            <div>
                <strong>{{ $turma->nome }}</strong>

                @if($turma->fechada)
                    <span class="badge bg-danger">Fechada</span>
                @else
                    <span class="badge bg-success">Aberta</span>
                @endif
            </div>

            <div>
                @if(!$turma->fechada)
                    <a href="{{ route('turmas.edit', $turma->id) }}" class="btn btn-sm btn-warning">
                        Editar Turma
                    </a>

                    <form action="{{ route('turmas.fechar', $turma->id) }}" method="POST" class="d-inline">
                        @csrf

                        <button type="submit" class="btn btn-sm btn-dark">
                            Fechar Turma
                        </button>
                    </form>
                @endif
            </div>

        </div>

        <div class="card-body">

            @if($turma->alunos->count() == 0)

                <p class="text-muted mb-0">
                    Nenhum aluno cadastrado nesta turma.
                </p>

            @else

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle table-sm">
                        <thead>
                            <tr>
                                <th>Aluno</th>
                                <th>Média</th>
                                <th>Conceito</th>
                                <th>Mensagem</th>
                                <th>Recuperação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($turma->alunos as $aluno)
                                <tr>
                                    <td>{{ $aluno->nome }}</td>

                                    @if($aluno->nota)
                                        <td>
                                            {{ number_format($aluno->nota->media(), 2, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ $aluno->nota->conceito() }}
                                        </td>

                                        <td>
                                            {{ $aluno->nota->mensagem() }}
                                        </td>

                                        <td>
                                            @if($aluno->nota->conceito() == 'C')
                                                @if($aluno->nota->recuperacao)
                                                    Nota: {{ number_format($aluno->nota->recuperacao, 2, ',', '.') }}
                                                    <br>
                                                    {{ $aluno->nota->resultadoRecuperacao() }}
                                                @else
                                                    Aguardando nota
                                                @endif
                                            @else
                                                Não se aplica
                                            @endif
                                        </td>
                                    @else
                                        <td>-</td>
                                        <td>-</td>
                                        <td>Notas não cadastradas</td>
                                        <td>-</td>
                                    @endif

                                    <td>
                                        @if(!$turma->fechada)

                                            <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-sm btn-warning mb-1">
                                                Editar Aluno
                                            </a>

                                            @if($aluno->nota)
                                                <a href="{{ route('notas.edit', $aluno->nota->id) }}" class="btn btn-sm btn-primary mb-1">
                                                    Editar Notas
                                                </a>
                                            @else
                                                <a href="{{ route('notas.create', ['aluno_id' => $aluno->id]) }}" class="btn btn-sm btn-success mb-1">
                                                    Lançar Notas
                                                </a>
                                            @endif

                                            <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                    Excluir
                                                </button>
                                            </form>

                                        @else

                                            <span class="text-muted">Bloqueado</span>

                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

@endforeach

@endsection