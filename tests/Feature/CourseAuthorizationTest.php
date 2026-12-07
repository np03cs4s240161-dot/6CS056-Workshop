<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private const COURSE = [
        'name' => 'API Development',
        'duration' => 4,
        'fee' => '150.00',
        'difficulty' => 'Medium',
        'is_active' => true,
    ];

    public function test_regular_users_cannot_manage_another_users_course(): void
    {
        [$owner, $viewer] = User::factory()->count(2)->create();
        $course = $owner->courses()->create(self::COURSE);
        $this->actingAs($viewer);

        $this->get('/courses')->assertOk()->assertDontSee($course->name);
        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course))->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->getJson('/api/courses')->assertExactJson(['data' => []]);
        $this->getJson("/api/courses/{$course->id}")->assertForbidden();
        $this->patchJson("/api/courses/{$course->id}")->assertForbidden();
        $this->deleteJson("/api/courses/{$course->id}")->assertForbidden();
        $this->assertModelExists($course);
    }

    public function test_admins_can_manage_courses_from_multiple_owners(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$first, $second] = User::factory()->count(2)->create();
        $course = $first->courses()->create(self::COURSE);
        $other = $second->courses()->create([...self::COURSE, 'name' => 'Database Design']);

        $this->actingAs($admin);
        $this->get('/courses')->assertOk()->assertSee($course->name)->assertSee($other->name);
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), [...self::COURSE, 'name' => 'Updated by admin'])
            ->assertRedirect(route('courses.show', $course));
        $this->assertSame('Updated by admin', $course->refresh()->name);
        $this->assertSame($first->id, $course->user_id);
        $this->delete(route('courses.destroy', $other))->assertRedirect(route('courses.index'));
        $this->assertModelMissing($other);
    }

    public function test_new_courses_belong_to_the_signed_in_user(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $this->actingAs($owner);

        $this->post('/courses', [...self::COURSE, 'user_id' => $other->id])
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['name' => 'API Development', 'user_id' => $owner->id]);

        $this->postJson('/api/courses', [...self::COURSE, 'name' => 'Advanced PHP', 'user_id' => $other->id])
            ->assertCreated();
        $this->assertDatabaseHas('courses', ['name' => 'Advanced PHP', 'user_id' => $owner->id]);
        $this->assertDatabaseMissing('courses', ['user_id' => $other->id]);
    }
}
