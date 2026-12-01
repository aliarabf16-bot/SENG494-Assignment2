<?php
namespace Tests\Feature;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CatalogTest extends TestCase {
    use RefreshDatabase;
    public function test_catalog_and_details(): void {
        $this->seed();
        $this->assertDatabaseCount('instructors', 3);
        $this->assertDatabaseCount('courses', 10);
        $course = Course::firstOrFail();
        $this->get('/courses')->assertOk()->assertSee($course->title);
        $this->get('/courses/'.$course->id)->assertOk()->assertSee($course->instructor->name);
        $this->assertTrue($course->instructor->courses->contains($course));
        $this->get('/courses/99999')->assertNotFound();
    }
    public function test_empty_catalog(): void { $this->get('/courses')->assertOk()->assertSee('No courses are available yet.'); }
}
