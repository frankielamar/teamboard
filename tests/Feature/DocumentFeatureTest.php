<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_download_counter_goes_up(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/a.txt', 'hello');

        $user = User::factory()->create();
        $document = $user->documents()->create([
            'title' => 'Handbook',
            'category' => 'HR',
            'file_path' => 'documents/a.txt',
            'original_name' => 'a.txt',
        ]);

        $this->actingAs($user)->get('/documents/' . $document->id . '/download')->assertOk();

        $this->assertSame(1, $document->fresh()->downloads);
    }

    public function test_upload_saves_the_category(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/documents', [
            'title' => 'Leave policy',
            'category' => 'Policy',
            'file' => UploadedFile::fake()->create('leave.pdf', 50, 'application/pdf'),
        ])->assertRedirect('/documents');

        $this->assertDatabaseHas('documents', ['title' => 'Leave policy', 'category' => 'Policy']);
    }

    public function test_unknown_category_is_rejected(): void
    {
        Storage::fake('local');

        $this->actingAs(User::factory()->create())->post('/documents', [
            'title' => 'Sneaky',
            'category' => 'Nope',
            'file' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('category');
    }

    public function test_category_filter_only_shows_matching_documents(): void
    {
        $user = User::factory()->create();
        $user->documents()->create(['title' => 'Payroll guide', 'category' => 'Finance', 'file_path' => 'documents/p.txt', 'original_name' => 'p.txt']);
        $user->documents()->create(['title' => 'Laptop setup', 'category' => 'IT', 'file_path' => 'documents/l.txt', 'original_name' => 'l.txt']);

        $this->actingAs($user)
            ->get('/documents?category=Finance')
            ->assertOk()
            ->assertSee('Payroll guide')
            ->assertDontSee('Laptop setup');
    }
}
