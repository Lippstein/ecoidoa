@extends('layouts.app')

@section('title', 'Solicitações de avaliações')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Solicitações de avaliações</h1>
    <p>Autorize o início da prova ou registre a nota final após o pedido de encerramento do aluno.</p>

    @forelse($evaluationRequests as $evaluationRequest)
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h5">{{ $evaluationRequest->evaluation_name }}</h2>
                <p class="mb-3">
                    Aluno: <strong>{{ $evaluationRequest->student->name }}</strong><br>
                    @if($evaluationRequest->status === \App\Models\EvaluationRequest::STATUS_START_REQUESTED)
                        Pedido de início em {{ $evaluationRequest->start_requested_at->format('d/m/Y H:i') }}
                    @else
                        Pedido de encerramento em {{ $evaluationRequest->finish_requested_at->format('d/m/Y H:i') }}
                    @endif
                </p>

                @if($evaluationRequest->status === \App\Models\EvaluationRequest::STATUS_START_REQUESTED)
                    <form method="POST" action="{{ route('evaluations.authorize-start', $evaluationRequest->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">Autorizar início da prova</button>
                    </form>
                @elseif($evaluationRequest->status === \App\Models\EvaluationRequest::STATUS_FINISH_REQUESTED)
                    <form method="POST" action="{{ route('evaluations.finalize', $evaluationRequest->id) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-sm-4 col-md-3">
                            <label for="final_grade_{{ $evaluationRequest->id }}" class="form-label">Nota final (0 a 10)</label>
                            <input
                                type="number"
                                class="form-control"
                                id="final_grade_{{ $evaluationRequest->id }}"
                                name="final_grade"
                                min="0"
                                max="10"
                                step="0.01"
                                value="{{ old('final_grade') }}"
                                required
                            >
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Registrar nota e finalizar</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p>Não há solicitações aguardando atendimento.</p>
    @endforelse
</div>
@endsection
