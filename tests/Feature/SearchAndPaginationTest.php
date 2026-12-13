<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function courseFor(User $user, string $name): Course
    {
        return $user->courses()->create([
            'name' => $name,
            'description' => 'Course description',
            'duration' => 10,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    private function createStudents(int $count, string $namePrefix = 'Student'): void
    {
        for ($index = 1; $index <= $count; $index++) {
            Student::create([
                'name' => "{$namePrefix} {$index}",
                'email' => strtolower($namePrefix)."{$index}@example.com",
                'phone' => '9800000000',
            ]);
        }
    }

    public function test_course_search_returns_only_matching_courses_owned_by_user(): void
    {
        $user = User::factory()->create();
        $this->courseFor($user, 'Laravel Basics');
        $this->courseFor($user, 'Python Intro');
        $this->courseFor(User::factory()->create(), 'Advanced Laravel');

        $response = $this->actingAs($user)->getJson(route('courses.search', ['search' => 'laravel']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Basics');
    }

    public function test_admin_course_search_includes_all_users_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->courseFor(User::factory()->create(), 'Laravel Basics');
        $this->courseFor(User::factory()->create(), 'Advanced Laravel');

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_guest_cannot_use_search_or_data_endpoints(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));
    }

    public function test_student_index_returns_page_without_students(): void
    {
        $this->createStudents(1);

        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('student1@example.com');
    }

    public function test_student_data_is_paginated(): void
    {
        $this->createStudents(23);
        $this->actingAs(User::factory()->create());

        $this->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3);

        $this->getJson(route('students.data', ['page' => 3]))
            ->assertJsonCount(3, 'students')
            ->assertJsonPath('current_page', 3);
    }

    public function test_student_data_applies_search_and_reports_single_page_when_empty(): void
    {
        $this->createStudents(5, 'John');
        $this->createStudents(15, 'Alice');
        $this->actingAs(User::factory()->create());

        $this->getJson(route('students.data', ['search' => 'john', 'page' => 1]))
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('last_page', 1);

        $this->getJson(route('students.data', ['search' => 'nobody']))
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }
}
