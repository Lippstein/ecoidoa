@extends('layouts.app')

@section('title', 'Avaliações')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Minhas avaliações</h1>
    <p>Solicite o início da avaliação e aguarde a autorização do professor. Ao terminar, envie o pedido de encerramento para receber sua nota final.</p>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5">Solicitar início</h2>
            <form method="POST" action="{{ route('evaluations.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="evaluation_name" class="form-label">Avaliação ou área de conhecimento</label>
                    <input
                        type="text"
                        class="form-control"
                        id="evaluation_name"
                        name="evaluation_name"
                        value="{{ old('evaluation_name') }}"
                        maxlength="255"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-primary">Solicitar início da prova</button>
            </form>
        </div>
    </div>

    <h2 class="h5">Histórico</h2>
    @forelse($evaluationRequests as $evaluationRequest)
        @php
            $statusLabels = [
                'start_requested' => 'Aguardando autorização do professor',
                'in_progress' => 'Em andamento',
                'finish_requested' => 'Aguardando nota final do professor',
                'completed' => 'Finalizada',
            ];
        @endphp
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <h3 class="h6 mb-0">{{ $evaluationRequest->evaluation_name }}</h3>
                    <span class="badge text-bg-secondary">{{ $statusLabels[$evaluationRequest->status] }}</span>
                </div>
                @if($evaluationRequest->status === \App\Models\EvaluationRequest::STATUS_IN_PROGRESS)
                    <form method="POST" action="{{ route('evaluations.request-finish', $evaluationRequest->id) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">Solicitar encerramento da prova</button>
                    </form>
                @elseif($evaluationRequest->status === \App\Models\EvaluationRequest::STATUS_COMPLETED)
                    <p class="mb-0 mt-2">Nota final: <strong>{{ $evaluationRequest->final_grade }}</strong></p>
                @endif
            </div>
        </div>
    @empty
        <p>Você ainda não solicitou nenhuma avaliação.</p>
    @endforelse

    {{ $evaluationRequests->links() }}
</div>
@endsection
