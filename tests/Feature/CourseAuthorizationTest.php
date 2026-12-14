<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function courseData(): array
    {
        return [
            'name' => 'Laravel Basics',
            'description' => 'Intro course',
            'duration' => 10,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }

    private function courseFor(User $user): Course
    {
        return $user->courses()->create($this->courseData());
    }

    public function test_registration_hashes_password_and_ignores_submitted_role(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/courses');
        $this->assertAuthenticated();

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_invalid_login_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.submit'), ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guests_cannot_access_courses_or_students(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_logged_in_users_visiting_guest_pages_are_sent_to_courses(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect('/courses');
        $this->actingAs($user)->get(route('register'))->assertRedirect('/courses');
    }

    public function test_logout_blocks_protected_pages(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect('/login');

        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_created_course_is_owned_by_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), [...$this->courseData(), 'user_id' => $otherUser->id])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', ['name' => 'Laravel Basics', 'user_id' => $user->id]);
    }

    public function test_user_cannot_view_edit_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $course = $this->courseFor($owner);

        $this->actingAs($intruder);
        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseData())->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();
        $this->get(route('courses.index'))->assertDontSee('Laravel Basics');

        $this->assertModelExists($course);
    }

    public function test_admin_can_manage_any_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $this->courseFor(User::factory()->create());

        $this->actingAs($admin);
        $this->get(route('courses.index'))->assertSee('Laravel Basics');
        $this->get(route('courses.show', $course))->assertOk();
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));

        $this->assertModelMissing($course);
    }
}
