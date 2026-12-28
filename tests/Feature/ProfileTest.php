<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create(['email' => 'profile-view@cams.test']);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response
            ->assertOk()
            ->assertSee('Manage your personal information and account security.')
            ->assertSee('Save Changes')
            ->assertSee('Update Password')
            ->assertSee('Staff')
            ->assertSee('Main navigation')
            ->assertSee('lg:pl-64')
            ->assertSee('lg:pl-20')
            ->assertSeeInOrder([
                '<main ',
                'My Profile',
                'Profile Information',
                'Update Password',
                '</main>',
            ], false);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'profile-update@cams.test']);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@cams.test',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@cams.test', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_rejects_non_cams_email_addresses_without_changing_account(): void
    {
        $user = User::factory()->create(['email' => 'profile@cams.test']);

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => 'Changed Name',
                'email' => 'profile@gmail.com',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => 'profile@cams.test',
        ]);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create(['email' => 'verified@cams.test']);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_profile_deletion_is_restricted(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response->assertForbidden();
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh());
    }

    public function test_profile_deletion_does_not_bypass_password_or_admin_rules(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response->assertForbidden();
        $this->assertNotNull($user->fresh());
    }
}
