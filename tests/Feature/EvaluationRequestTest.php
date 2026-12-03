<?php

namespace Tests\Feature;

use App\Models\EvaluationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_request_an_evaluation_start(): void
    {
        $student = User::factory()->create(['level' => 0]);

        $response = $this->actingAs($student)->post(route('evaluations.store'), [
            'evaluation_name' => 'Matemática - Ensino Médio',
        ]);

        $response->assertRedirect(route('evaluations.index'));
        $this->assertDatabaseHas('evaluation_requests', [
            'student_user_id' => $student->id,
            'evaluation_name' => 'Matemática - Ensino Médio',
            'status' => EvaluationRequest::STATUS_START_REQUESTED,
        ]);
    }

    public function test_teacher_authorizes_start_and_finalizes_after_student_requests_finish(): void
    {
        $student = User::factory()->create(['level' => 0]);
        $teacher = User::factory()->create(['level' => 5]);
        $evaluationRequest = EvaluationRequest::create([
            'student_user_id' => $student->id,
            'evaluation_name' => 'Linguagens - EF',
            'status' => EvaluationRequest::STATUS_START_REQUESTED,
            'start_requested_at' => now(),
        ]);

        $this->actingAs($teacher)
            ->get(route('evaluations.requests'))
            ->assertOk()
            ->assertSee('Linguagens - EF')
            ->assertSee('Autorizar início da prova');

        $this->actingAs($teacher)
            ->post(route('evaluations.authorize-start', $evaluationRequest->id))
            ->assertRedirect(route('evaluations.requests'));

        $this->assertDatabaseHas('evaluation_requests', [
            'id' => $evaluationRequest->id,
            'status' => EvaluationRequest::STATUS_IN_PROGRESS,
            'authorized_by_user_id' => $teacher->id,
        ]);

        $this->actingAs($student)
            ->get(route('evaluations.index'))
            ->assertOk()
            ->assertSee('Solicitar início da prova')
            ->assertSee('Em andamento');

        $this->actingAs($student)
            ->post(route('evaluations.request-finish', $evaluationRequest->id))
            ->assertRedirect(route('evaluations.index'));

        $this->actingAs($teacher)
            ->get(route('evaluations.requests'))
            ->assertOk()
            ->assertSee('Pedido de encerramento')
            ->assertSee('Nota final (0 a 10)');

        $this->actingAs($teacher)
            ->post(route('evaluations.finalize', $evaluationRequest->id), ['final_grade' => 8.5])
            ->assertRedirect(route('evaluations.requests'));

        $this->assertDatabaseHas('evaluation_requests', [
            'id' => $evaluationRequest->id,
            'status' => EvaluationRequest::STATUS_COMPLETED,
            'final_grade' => 8.5,
            'finalized_by_user_id' => $teacher->id,
        ]);
    }

    public function test_students_cannot_authorize_an_evaluation(): void
    {
        $student = User::factory()->create(['level' => 0]);
        $otherStudent = User::factory()->create(['level' => 0]);
        $evaluationRequest = EvaluationRequest::create([
            'student_user_id' => $otherStudent->id,
            'evaluation_name' => 'Ciências Humanas - EF',
            'status' => EvaluationRequest::STATUS_START_REQUESTED,
            'start_requested_at' => now(),
        ]);

        $this->actingAs($student)
            ->post(route('evaluations.authorize-start', $evaluationRequest->id))
            ->assertForbidden();

        $this->assertDatabaseHas('evaluation_requests', [
            'id' => $evaluationRequest->id,
            'status' => EvaluationRequest::STATUS_START_REQUESTED,
        ]);
    }

    public function test_student_cannot_request_finish_for_another_students_evaluation(): void
    {
        $student = User::factory()->create(['level' => 0]);
        $otherStudent = User::factory()->create(['level' => 0]);
        $evaluationRequest = EvaluationRequest::create([
            'student_user_id' => $otherStudent->id,
            'evaluation_name' => 'Matemática - Ensino Médio',
            'status' => EvaluationRequest::STATUS_IN_PROGRESS,
            'start_requested_at' => now(),
            'authorized_at' => now(),
        ]);

        $this->actingAs($student)
            ->post(route('evaluations.request-finish', $evaluationRequest->id))
            ->assertNotFound();

        $this->assertDatabaseHas('evaluation_requests', [
            'id' => $evaluationRequest->id,
            'status' => EvaluationRequest::STATUS_IN_PROGRESS,
        ]);
    }
}
