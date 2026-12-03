<?php

namespace App\Http\Controllers;

use App\Models\EvaluationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationRequestController extends Controller
{
    private const TEACHER_LEVEL = 5;

    public function index(Request $request)
    {
        if ((int) $request->user()->level >= self::TEACHER_LEVEL) {
            return redirect()->route('evaluations.requests');
        }

        $evaluationRequests = EvaluationRequest::query()
            ->where('student_user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('evaluations.index', compact('evaluationRequests'));
    }

    public function store(Request $request)
    {
        abort_if((int) $request->user()->level >= self::TEACHER_LEVEL, 403);

        $validated = $request->validate([
            'evaluation_name' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request, $validated) {
            User::query()->lockForUpdate()->findOrFail($request->user()->id);

            $hasOpenRequest = EvaluationRequest::query()
                ->where('student_user_id', $request->user()->id)
                ->where('evaluation_name', $validated['evaluation_name'])
                ->whereIn('status', [
                    EvaluationRequest::STATUS_START_REQUESTED,
                    EvaluationRequest::STATUS_IN_PROGRESS,
                    EvaluationRequest::STATUS_FINISH_REQUESTED,
                ])
                ->exists();

            if ($hasOpenRequest) {
                abort(409, 'Já existe uma solicitação em andamento para esta avaliação.');
            }

            EvaluationRequest::create([
                'student_user_id' => $request->user()->id,
                'evaluation_name' => $validated['evaluation_name'],
                'status' => EvaluationRequest::STATUS_START_REQUESTED,
                'start_requested_at' => now(),
            ]);
        });

        return redirect()->route('evaluations.index')
            ->with('success', 'Solicitação de início enviada ao professor.');
    }

    public function requests(Request $request)
    {
        $this->authorizeTeacher($request);

        $evaluationRequests = EvaluationRequest::query()
            ->with('student')
            ->whereIn('status', [
                EvaluationRequest::STATUS_START_REQUESTED,
                EvaluationRequest::STATUS_FINISH_REQUESTED,
            ])
            ->orderBy('start_requested_at')
            ->get();

        return view('evaluations.requests', compact('evaluationRequests'));
    }

    public function authorizeStart(Request $request, int $id)
    {
        $this->authorizeTeacher($request);

        DB::transaction(function () use ($request, $id) {
            $evaluationRequest = EvaluationRequest::query()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $evaluationRequest->status === EvaluationRequest::STATUS_START_REQUESTED,
                409
            );

            $evaluationRequest->update([
                'status' => EvaluationRequest::STATUS_IN_PROGRESS,
                'authorized_by_user_id' => $request->user()->id,
                'authorized_at' => now(),
            ]);
        });

        return redirect()->route('evaluations.requests')
            ->with('success', 'Início da avaliação autorizado.');
    }

    public function requestFinish(Request $request, int $id)
    {
        abort_if((int) $request->user()->level >= self::TEACHER_LEVEL, 403);

        DB::transaction(function () use ($request, $id) {
            $evaluationRequest = EvaluationRequest::query()
                ->where('student_user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $evaluationRequest->status === EvaluationRequest::STATUS_IN_PROGRESS,
                409
            );

            $evaluationRequest->update([
                'status' => EvaluationRequest::STATUS_FINISH_REQUESTED,
                'finish_requested_at' => now(),
            ]);
        });

        return redirect()->route('evaluations.index')
            ->with('success', 'Pedido de encerramento enviado ao professor.');
    }

    public function finalize(Request $request, int $id)
    {
        $this->authorizeTeacher($request);

        $validated = $request->validate([
            'final_grade' => 'required|numeric|min:0|max:10',
        ]);

        DB::transaction(function () use ($request, $id, $validated) {
            $evaluationRequest = EvaluationRequest::query()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $evaluationRequest->status === EvaluationRequest::STATUS_FINISH_REQUESTED,
                409
            );

            $evaluationRequest->update([
                'status' => EvaluationRequest::STATUS_COMPLETED,
                'final_grade' => $validated['final_grade'],
                'finalized_by_user_id' => $request->user()->id,
                'completed_at' => now(),
            ]);
        });

        return redirect()->route('evaluations.requests')
            ->with('success', 'Avaliação finalizada e nota registrada.');
    }

    private function authorizeTeacher(Request $request): void
    {
        abort_unless((int) $request->user()->level >= self::TEACHER_LEVEL, 403);
    }
}
