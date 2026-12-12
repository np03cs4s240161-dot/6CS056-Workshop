<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_data_routes_require_authentication(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_course_search_matches_names_and_respects_ownership(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $details = ['duration' => 4, 'fee' => '150.00', 'difficulty' => 'Medium'];
        $course = $owner->courses()->create(['name' => 'Laravel Essentials', ...$details]);
        $owner->courses()->create(['name' => 'PHP 100%', ...$details]);
        $otherCourse = $other->courses()->create(['name' => 'Advanced Laravel', ...$details]);

        $this->actingAs($owner);
        $this->getJson(route('courses.search', ['search' => 'LARAVEL']))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', $course->id);
        $this->getJson(route('courses.search', ['search' => 'Advanced']))->assertExactJson([]);
        $this->getJson(route('courses.search', ['search' => '%']))
            ->assertJsonCount(1)->assertJsonPath('0.name', 'PHP 100%');
        $this->getJson(route('courses.search'))->assertJsonCount(2);

        $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()->assertJsonCount(2)->assertJsonPath('0.id', $otherCourse->id)
            ->assertJsonPath('1.id', $course->id);
    }

    public function test_student_dashboard_renders_without_querying_the_students_table(): void
    {
        $this->actingAs(User::factory()->create());
        DB::enableQueryLog();
        try {
            $this->get(route('students.index'))->assertOk()
                ->assertSee('<tbody id="student-table-body"></tbody>', false);
            $queries = array_column(DB::getQueryLog(), 'query');
            $this->assertDoesNotMatchRegularExpression('/\bstudents\b/i', implode("\n", $queries));
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }
    }

    public function test_student_pagination_and_search_use_the_filtered_count(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 12) as $number) {
            $suffix = sprintf('%02d', $number);
            Student::create([
                'name' => "John {$suffix}",
                'email' => "student{$suffix}@example.test",
                'phone' => '9800000001',
            ]);
        }
        Student::create([
            'name' => 'Zoe Rai',
            'email' => 'zoe@example.test',
            'phone' => '9800000002',
        ]);

        $this->getJson(route('students.data'))
            ->assertOk()->assertJsonCount(10, 'students')
            ->assertJsonPath('students.0.name', 'John 01')
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 2);
        $this->getJson(route('students.data', ['search' => 'JOHN', 'page' => 2]))
            ->assertOk()->assertJsonCount(2, 'students')
            ->assertJsonPath('students.0.name', 'John 11')
            ->assertJsonPath('current_page', 2)->assertJsonPath('last_page', 2);
        $this->getJson(route('students.data', ['search' => 'zoe@example.test', 'page' => 50]))
            ->assertOk()->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'Zoe Rai')
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 1);
        $this->getJson(route('students.data', ['search' => 'missing']))
            ->assertOk()->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
        $this->getJson(route('students.data', ['page' => 0]))->assertUnprocessable();
    }
}
