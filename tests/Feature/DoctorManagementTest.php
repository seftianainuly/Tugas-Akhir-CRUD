<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_search_and_delete_doctor(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('doctors.store'), [
            'name' => 'dr. Contoh',
            'specialization' => 'Anak',
        ])->assertRedirect(route('doctors.index'));

        $doctor = Doctor::where('name', 'dr. Contoh')->firstOrFail();
        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'specialization' => 'Anak',
        ]);

        $this->get(route('doctors.index', ['search' => 'Anak']))
            ->assertOk()
            ->assertSee('dr. Contoh');

        $this->put(route('doctors.update', $doctor), [
            'name' => 'dr. Contoh Baru',
            'specialization' => 'Jantung',
        ])->assertRedirect(route('doctors.index'));

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'name' => 'dr. Contoh Baru',
            'specialization' => 'Jantung',
        ]);

        $this->delete(route('doctors.destroy', $doctor))
            ->assertRedirect(route('doctors.index'));

        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
    }

    public function test_doctor_fields_are_required_and_routes_need_authentication(): void
    {
        $this->get(route('doctors.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->post(route('doctors.store'), [
                'name' => '',
                'specialization' => '',
            ])
            ->assertSessionHasErrors(['name', 'specialization']);
    }
}
