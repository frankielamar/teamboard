<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('me.png', base64_decode(self::PNG));
    }

    public function test_user_can_upload_a_photo(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/photo', ['photo' => $this->photo()])->assertRedirect('/profile');

        $path = $user->fresh()->avatar_path;
        $this->assertNotNull($path);
        Storage::disk('local')->assertExists($path);
    }

    public function test_non_image_is_rejected(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/profile/photo', ['photo' => UploadedFile::fake()->create('shell.php', 10)])
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_user_can_remove_the_photo(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/photo', ['photo' => $this->photo()]);
        $this->actingAs($user)->delete('/profile/photo')->assertRedirect('/profile');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_guest_cannot_view_photos(): void
    {
        $user = User::factory()->create();

        $this->get('/avatars/' . $user->id)->assertRedirect('/login');
    }

    public function test_user_without_photo_gets_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs(User::factory()->create())->get('/avatars/' . $user->id)->assertNotFound();
    }
}
