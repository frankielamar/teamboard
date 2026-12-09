<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamBoardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/announcements')->assertRedirect('/login');
    }

    public function test_staff_can_view_announcements(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->get('/announcements')->assertOk();
    }

    public function test_staff_cannot_post_announcement(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)
            ->post('/announcements', ['title' => 'Hack', 'body' => 'Nope'])
            ->assertForbidden();
    }

    public function test_admin_can_post_announcement(): void
    {
        $this->actingAs($this->admin())
            ->post('/announcements', ['title' => 'Hello', 'body' => 'World'])
            ->assertRedirect('/announcements');

        $this->assertDatabaseHas('announcements', ['title' => 'Hello']);
    }

    public function test_announcement_requires_title(): void
    {
        $this->actingAs($this->admin())
            ->post('/announcements', ['title' => '', 'body' => 'World'])
            ->assertSessionHasErrors('title');
    }

    public function test_staff_can_upload_document(): void
    {
        Storage::fake('local');
        $staff = User::factory()->create();

        $this->actingAs($staff)->post('/documents', [
            'title' => 'Policy',
            'file' => UploadedFile::fake()->create('policy.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/documents');

        $this->assertDatabaseHas('documents', ['title' => 'Policy']);
    }
}
