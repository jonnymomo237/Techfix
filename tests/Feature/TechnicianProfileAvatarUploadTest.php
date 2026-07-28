<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TechnicianProfileAvatarUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_technician_can_upload_profile_avatar_and_get_public_url(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'technician',
            'is_verified' => true,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'phone' => '123456789',
            'city' => 'Douala',
        ]);

        $response = $this->actingAs($user)
            ->put(route('technician.profile.update'), [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'phone' => '123456789',
                'city' => 'Douala',
                'bio' => 'Skilled technician',
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertNotEmpty($user->avatar);
        $this->assertTrue(Storage::disk('public')->exists($user->avatar));
        $this->assertStringContainsString('/storage/', $user->avatar_url);
    }
}
