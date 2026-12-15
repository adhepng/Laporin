<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpdeskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    private function ticketFor(User $user, string $title): Ticket
    {
        return Ticket::query()
            ->where('user_id', $user->id)
            ->where('title', $title)
            ->firstOrFail();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('tickets.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_session_is_regenerated(): void
    {
        $response = $this->post(route('login.store'), [
            'email' => 'rina@laporin.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user('rina@laporin.id'));
        $this->assertNotEmpty(session('login_at'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Halo, Rina Putri!')
            ->assertSee('Departemen layanan')
            ->assertSee('IT Support');

        $this->get(route('departments.index'))->assertRedirect(route('dashboard'));
    }

    public function test_invalid_login_shows_validation_error(): void
    {
        $this->post(route('login.store'), [
            'email' => 'rina@laporin.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_invalidates_session_and_regenerates_token(): void
    {
        $this->actingAs($this->user('budi@laporin.id'));

        $this->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_pelapor_only_sees_own_tickets(): void
    {
        $this->actingAs($this->user('budi@laporin.id'));

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('Wi-Fi lantai 3 sering putus')
            ->assertDontSee('AC ruang meeting tidak dingin');
    }

    public function test_pelapor_cannot_access_department_management(): void
    {
        $this->actingAs($this->user('budi@laporin.id'));

        $this->get(route('departments.index'))->assertForbidden();

        $this->post(route('departments.store'), [
            'name' => 'Marketing',
            'pic_name' => 'Nadia',
        ])->assertForbidden();

        $this->assertDatabaseMissing('departments', ['name' => 'Marketing']);
    }

    public function test_pelapor_cannot_update_another_users_ticket(): void
    {
        $budi = $this->user('budi@laporin.id');
        $sariTicket = Ticket::query()->where('user_id', $this->user('sari@laporin.id')->id)->firstOrFail();

        $this->actingAs($budi)
            ->patch(route('tickets.update', $sariTicket), [
                'department_id' => $sariTicket->department_id,
                'title' => 'Tiket dibajak',
                'detail' => 'Tidak boleh berhasil.',
                'priority' => 'rendah',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('tickets', ['title' => 'Tiket dibajak']);
    }

    public function test_pelapor_cannot_update_ticket_that_is_not_new(): void
    {
        $budi = $this->user('budi@laporin.id');
        $ticket = $this->ticketFor($budi, 'Lampu koridor lantai 2 mati');

        $this->assertEquals('diproses', $ticket->status);

        $this->actingAs($budi)
            ->patch(route('tickets.update', $ticket), [
                'department_id' => $ticket->department_id,
                'title' => 'Judul baru',
                'detail' => 'Detail baru.',
                'priority' => 'rendah',
            ])
            ->assertForbidden();
    }

    public function test_pelapor_can_update_own_new_ticket_but_cannot_change_status(): void
    {
        $budi = $this->user('budi@laporin.id');
        $ticket = $this->ticketFor($budi, 'Wi-Fi lantai 3 sering putus');

        $this->actingAs($budi)
            ->patch(route('tickets.update', $ticket), [
                'department_id' => $ticket->department_id,
                'title' => 'Wi-Fi lantai 3 sudah dicek',
                'detail' => 'Mohon dicek ulang access point-nya.',
                'priority' => 'sedang',
                'status' => 'selesai',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'title' => 'Wi-Fi lantai 3 sudah dicek',
            'status' => 'baru',
        ]);
    }

    public function test_admin_can_change_ticket_status(): void
    {
        $ticket = $this->ticketFor($this->user('budi@laporin.id'), 'Wi-Fi lantai 3 sering putus');

        $this->actingAs($this->user('rina@laporin.id'))
            ->patch(route('tickets.status.update', $ticket), ['status' => 'diproses'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'diproses',
        ]);
    }

    public function test_department_with_tickets_cannot_be_deleted(): void
    {
        $department = Department::query()->where('name', 'IT Support')->firstOrFail();

        $this->actingAs($this->user('rina@laporin.id'))
            ->delete(route('departments.destroy', $department))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    public function test_admin_can_create_and_delete_an_empty_department(): void
    {
        $admin = $this->user('rina@laporin.id');

        $this->actingAs($admin)
            ->post(route('departments.store'), [
                'name' => 'Marketing',
                'description' => 'Komunikasi dan promosi.',
                'pic_name' => 'Nadia Putri',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $department = Department::query()->where('name', 'Marketing')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('departments.destroy', $department))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_ticket_number_uses_department_initials_and_padded_id(): void
    {
        $ticket = Ticket::query()->with('department')->where('department_id', Department::query()->where('name', 'IT Support')->value('id'))->firstOrFail();

        $this->assertMatchesRegularExpression('/^IT-\d{3}$/', $ticket->ticket_number);
    }

    public function test_tickets_can_be_filtered_by_department_and_status(): void
    {
        $department = Department::query()->where('name', 'Keuangan')->firstOrFail();

        $this->actingAs($this->user('rina@laporin.id'))
            ->get(route('tickets.index', ['department_id' => $department->id, 'status' => 'baru']))
            ->assertOk()
            ->assertSee('Slip gaji salah potongan')
            ->assertDontSee('Reimbursement bulan lalu belum masuk')
            ->assertDontSee('Laptop lemot setelah update');
    }

    public function test_pelapor_can_create_ticket_and_is_redirected_with_flash(): void
    {
        $budi = $this->user('budi@laporin.id');
        $department = Department::query()->where('name', 'SDM')->firstOrFail();

        $this->actingAs($budi)
            ->post(route('tickets.store'), [
                'department_id' => $department->id,
                'title' => 'Butuh surat keterangan kerja',
                'detail' => 'Mohon dibuatkan surat keterangan kerja untuk keperluan bank.',
                'priority' => 'sedang',
            ])
            ->assertRedirect(route('tickets.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'user_id' => $budi->id,
            'department_id' => $department->id,
            'title' => 'Butuh surat keterangan kerja',
            'status' => 'baru',
        ]);
    }
}
