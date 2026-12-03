<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_participants_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->assertFalse($user->canAccessPanel(Panel::make()->id('admin')));
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_guest_redirects_to_login_and_valid_credentials_open_portal(): void
    {
        $this->get('/peserta')->assertRedirect('/masuk');
        $user = User::factory()->create(['password' => Hash::make('password-test-123')]);
        $this->post('/masuk', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => $user->email, 'password' => 'password-test-123'])->assertRedirect('/peserta');
        $this->get('/peserta')->assertOk();
        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_materials_and_downloads_require_enrollment_and_publication(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materials/modul.pdf', 'private-content');
        $course = Course::create(['title' => 'KPBI 1A', 'slug' => 'kpbi-1a', 'is_published' => true]);
        $lesson = Lesson::create(['course_id' => $course->id, 'title' => 'Materi khusus', 'body' => '<p>Isi khusus peserta</p>', 'file_path' => 'materials/modul.pdf', 'is_published' => true]);
        $user = User::factory()->create();
        $this->actingAs($user)->get('/peserta/materi/'.$lesson->id)->assertForbidden();
        $this->get('/peserta/materi/'.$lesson->id.'/unduh')->assertForbidden();
        $user->courses()->attach($course);
        $this->get('/peserta')->assertOk()->assertSee('KPBI 1A');
        $this->get('/peserta/materi/'.$lesson->id)->assertOk()->assertSee('Isi khusus peserta');
        $this->get('/peserta/materi/'.$lesson->id.'/unduh')->assertDownload('modul.pdf');
        $lesson->update(['is_published' => false]);
        $this->get('/peserta/materi/'.$lesson->id)->assertNotFound();
        $lesson->update(['is_published' => true]);
        $course->update(['is_published' => false]);
        $this->get('/peserta/materi/'.$lesson->id)->assertNotFound();
    }

    public function test_public_forms_are_validated_and_saved_for_admin(): void
    {
        $this->post('/hubungi', ['type' => 'question'])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->post('/hubungi', ['type' => 'question', 'name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Bagaimana ikut KPBI?'])->assertSessionHas('success');
        $this->assertDatabaseHas('submissions', ['email' => 'budi@example.com', 'type' => 'question']);
    }
}
