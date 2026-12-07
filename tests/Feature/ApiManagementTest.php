<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_students_can_be_managed_via_the_api(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 29));

        $student = [
            'name' => 'Sam Student',
            'email' => 'sam@example.test',
            'phone' => '555-0100',
            'date_of_birth' => '2000-02-15',
        ];

        $id = $this->postJson('/api/students', $student)
            ->assertCreated()
            ->assertJsonPath('data.date_of_birth', '2000-02-15')
            ->assertJsonPath('data.age', 26)
            ->assertJsonPath('data.address', null)
            ->json('data.id');

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonPath('data.0.id', $id);

        $this->getJson("/api/students/$id")
            ->assertOk()
            ->assertJsonPath('data.email', $student['email']);

        $this->putJson("/api/students/$id", [...$student, 'name' => 'Sam Updated'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Sam Updated');

        $this->deleteJson("/api/students/$id")->assertNoContent();
        $this->get("/api/students/$id")->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_student_api_rejects_duplicate_emails_on_create_and_update(): void
    {
        $student = [
            'name' => 'Sam Student',
            'email' => 'sam@example.test',
            'phone' => '555-0100',
        ];
        Student::create($student);
        $other = Student::create([...$student, 'email' => 'other@example.test']);

        $this->post('/api/students', $student)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->putJson("/api/students/{$other->id}", $student)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_courses_can_be_managed_via_the_api(): void
    {
        $course = [
            'name' => 'Intro to PHP',
            'duration' => 12,
            'fee' => '75.50',
            'difficulty' => 'Easy',
            'is_active' => true,
        ];

        $id = $this->postJson('/api/courses', $course)
            ->assertCreated()
            ->assertJsonPath('data.fee', '75.50')
            ->assertJsonPath('data.is_active', true)
            ->json('data.id');

        $this->getJson('/api/courses')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson("/api/courses/$id")->assertOk()->assertJsonPath('data.duration', 12);

        $this->patchJson("/api/courses/$id", [...$course, 'is_active' => false])
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/$id")->assertNoContent();
        $this->getJson("/api/courses/$id")->assertNotFound();
    }

    public function test_course_api_rejects_invalid_values(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Intro to PHP',
            'duration' => 0,
            'fee' => '100000000.00',
            'difficulty' => 'Expert',
            'is_active' => 'yes',
        ])->assertUnprocessable()->assertJsonValidationErrors([
            'duration', 'fee', 'difficulty', 'is_active',
        ]);
    }
}
