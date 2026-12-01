<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '+62 812-0000-1111',
            'subject' => 'booking',
            'message' => 'Apakah villa tersedia untuk akhir pekan ini?',
        ], $overrides);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    public function test_guest_can_send_message(): void
    {
        $this->post('/contact', $this->payload())
            ->assertRedirect(route('contact').'#kirim-pesan')
            ->assertSessionHas('contact_sent', ['name' => 'Budi Santoso', 'email' => 'budi@example.com']);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'subject' => 'booking',
            'is_read' => false,
            'user_id' => null,
        ]);
    }

    public function test_logged_in_user_is_linked_to_message(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/contact', $this->payload());

        $this->assertDatabaseHas('contact_messages', ['user_id' => $user->id]);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->post('/contact', $this->payload(['email' => 'bukan-email', 'subject' => 'hack', 'message' => 'pendek']))
            ->assertSessionHasErrors(['email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_admin_sees_message_and_it_is_marked_read(): void
    {
        $this->post('/contact', $this->payload());
        $msg = ContactMessage::first();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.messages'))
            ->assertOk()->assertSee('Budi Santoso')->assertSee('Apakah villa tersedia');

        $this->actingAs($admin)->get(route('admin.message.show', $msg))
            ->assertOk()->assertSee('budi@example.com');
        $this->assertTrue($msg->fresh()->is_read);

        $this->actingAs($admin)->post(route('admin.message.unread', $msg));
        $this->assertFalse($msg->fresh()->is_read);

        $this->actingAs($admin)->delete(route('admin.message.delete', $msg));
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_opening_message_records_who_read_it_and_when(): void
    {
        $this->post('/contact', $this->payload());
        $msg = ContactMessage::first();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.message.show', $msg))
            ->assertOk()->assertSee('Sudah dibaca')->assertSee($admin->name);

        $msg->refresh();
        $this->assertTrue($msg->is_read);
        $this->assertNotNull($msg->read_at);
        $this->assertSame($admin->id, $msg->read_by);

        $this->actingAs($admin)->post(route('admin.message.unread', $msg));
        $msg->refresh();
        $this->assertNull($msg->read_at);
        $this->assertNull($msg->read_by);
    }

    public function test_admin_can_mark_one_or_all_messages_as_read(): void
    {
        $this->post('/contact', $this->payload());
        $this->post('/contact', $this->payload(['name' => 'Ani']));
        $first = ContactMessage::oldest('id')->first();
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.message.read', $first))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertTrue($first->fresh()->is_read);
        $this->assertSame(1, ContactMessage::where('is_read', false)->count());

        $this->actingAs($admin)->post(route('admin.messages.read-all'))
            ->assertRedirect(route('admin.messages'));
        $this->assertSame(0, ContactMessage::where('is_read', false)->count());
        $this->assertSame($admin->id, ContactMessage::latest('id')->first()->read_by);

        $this->actingAs($admin)->get(route('admin.messages'))
            ->assertOk()->assertSee('Sudah dibaca');
    }

    public function test_customer_cannot_access_admin_messages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.messages'))
            ->assertRedirect('/');
    }
}
