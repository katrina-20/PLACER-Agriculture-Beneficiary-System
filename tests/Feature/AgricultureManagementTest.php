<?php

namespace Tests\Feature;

use App\Models\AssistanceProgram;
use App\Models\Barangay;
use App\Models\Distribution;
use App\Models\Farm;
use App\Models\Farmer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgricultureManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_checks_the_selected_account_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'Administrator',
        ]);
        $secretary = User::factory()->create([
            'email' => 'secretary@example.test',
            'password' => 'password',
            'role' => 'Barangay Secretary',
            'barangay' => 'San Isidro',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
            'login_role' => 'admin',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'email' => $secretary->email,
            'password' => 'password',
            'login_role' => 'admin',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => $secretary->email,
            'password' => 'password',
            'login_role' => 'user',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($secretary);
    }

    public function test_admin_can_manage_users_and_barangays(): void
    {
        $admin = User::factory()->create(['role' => 'Administrator']);
        $this->actingAs($admin)
            ->post(route('barangays.store'), ['name' => 'Test Barangay'])
            ->assertRedirect(route('barangays.index'));
        $barangay = Barangay::where('name', 'Test Barangay')->firstOrFail();

        $this->post(route('users.store'), [
            'name' => 'Test Secretary',
            'email' => 'test.secretary@example.test',
            'role' => 'Barangay Secretary',
            'barangay' => $barangay->name,
            'contact' => '09170000000',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
        ])
            ->assertRedirect(route('users.index'));

        $secretary = User::where('email', 'test.secretary@example.test')->firstOrFail();
        $this->put(route('users.update', $secretary), [
            'name' => 'Updated Secretary',
            'email' => $secretary->email,
            'role' => 'Barangay Secretary',
            'barangay' => $barangay->name,
            'contact' => '09171111111',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $secretary->id, 'name' => 'Updated Secretary']);

        $this->put(route('barangays.update', $barangay), ['name' => 'Updated Barangay'])
            ->assertRedirect(route('barangays.index'));
        $this->assertDatabaseHas('barangays', ['id' => $barangay->id, 'name' => 'Updated Barangay']);
        $this->assertDatabaseHas('users', ['id' => $secretary->id, 'barangay' => 'Updated Barangay']);

        $this->delete(route('users.delete', $secretary))->assertRedirect(route('users.index'));
        $this->delete(route('barangays.delete', $barangay))->assertRedirect(route('barangays.index'));
        $this->assertDatabaseMissing('users', ['id' => $secretary->id]);
        $this->assertDatabaseMissing('barangays', ['id' => $barangay->id]);
    }

    public function test_barangay_users_cannot_open_admin_management_routes_or_see_other_barangays(): void
    {
        $secretary = User::factory()->create([
            'role' => 'Barangay Secretary',
            'barangay' => 'San Isidro',
        ]);
        $admin = User::factory()->create(['role' => 'Administrator']);
        $localFarmer = $this->createFarmer('Local Farmer', 'San Isidro', $secretary);
        $this->createFarmer('Other Farmer', 'San Roque', $admin);

        $this->actingAs($secretary)
            ->get(route('users.index'))
            ->assertForbidden();
        $this->post(route('assistance.store'), [])->assertForbidden();
        $this->get(route('farmers.index'))
            ->assertOk()
            ->assertSee($localFarmer->name)
            ->assertDontSee('Other Farmer');
    }

    public function test_barangay_user_can_manage_its_farmer_and_farm_records(): void
    {
        $secretary = User::factory()->create([
            'role' => 'Barangay Secretary',
            'barangay' => 'San Isidro',
        ]);
        Barangay::create(['name' => 'San Isidro']);

        $this->actingAs($secretary)
            ->post(route('farmers.store'), [
                'name' => 'CRUD Test Farmer',
                'sex' => 'Female',
                'age' => 30,
                'household_size' => 4,
                'barangay' => 'San Isidro',
                'status' => 'Active',
            ])
            ->assertRedirect(route('farmers.index'));

        $farmer = Farmer::where('name', 'CRUD Test Farmer')->firstOrFail();
        $this->put(route('farmers.update', $farmer), [
            'name' => 'Updated CRUD Farmer',
            'sex' => 'Female',
            'age' => 31,
            'household_size' => 5,
            'barangay' => 'San Isidro',
            'status' => 'Active',
        ])->assertRedirect(route('farmers.index'));
        $this->patch(route('farmers.status', $farmer))->assertRedirect();
        $this->assertDatabaseHas('farmers', ['id' => $farmer->id, 'status' => 'Inactive']);
        $this->patch(route('farmers.status', $farmer))->assertRedirect();
        $this->assertDatabaseHas('farmers', ['id' => $farmer->id, 'status' => 'Active']);

        $this->post(route('farms.store'), [
            'farmer_id' => $farmer->id,
            'crop_type' => 'Rice',
            'area_ha' => 1.25,
            'location' => 'Purok 1',
            'season' => 'Wet Season',
        ])->assertRedirect(route('farms.index'));

        $farm = Farm::where('farmer_id', $farmer->id)->firstOrFail();
        $this->get(route('farms.edit', $farm))->assertOk();
        $this->put(route('farms.update', $farm), [
            'farmer_id' => $farmer->id,
            'crop_type' => 'Corn',
            'area_ha' => 2.5,
            'location' => 'Purok 2',
            'season' => 'Dry Season',
        ])->assertRedirect(route('farms.index'));
        $this->assertDatabaseHas('farms', ['id' => $farm->id, 'crop_type' => 'Corn']);

        $this->delete(route('farmers.delete', $farmer))->assertSessionHasErrors('farmer');
        $this->delete(route('farms.delete', $farm))->assertRedirect();
        $this->delete(route('farmers.delete', $farmer))->assertRedirect();
        $this->assertDatabaseMissing('farmers', ['id' => $farmer->id]);
    }

    public function test_admin_can_manage_assistance_and_distribution_stock_is_reconciled(): void
    {
        $admin = User::factory()->create(['role' => 'Administrator']);
        $secretary = User::factory()->create([
            'role' => 'Barangay Secretary',
            'barangay' => 'San Isidro',
        ]);
        $farmer = $this->createFarmer('Distribution Test Farmer', 'San Isidro', $secretary);

        $this->actingAs($admin)
            ->post(route('assistance.store'), [
                'program_name' => 'Test Seed Program',
                'item' => 'Rice Seeds',
                'release_date' => now()->toDateString(),
                'quantity' => 10,
                'unit' => 'packs',
                'status' => 'Ongoing',
            ])
            ->assertRedirect();

        $program = AssistanceProgram::where('program_name', 'Test Seed Program')->firstOrFail();
        $this->put(route('assistance.update', $program), [
            'program_name' => 'Updated Test Seed Program',
            'item' => 'Rice Seeds',
            'release_date' => now()->toDateString(),
            'quantity' => 10,
            'unit' => 'packs',
            'status' => 'Ongoing',
        ])->assertRedirect();

        $this->actingAs($secretary)
            ->post(route('distributions.store'), [
                'farmer_id' => $farmer->id,
                'assistance_program_id' => $program->id,
                'quantity' => 3,
                'distribution_date' => now()->toDateString(),
                'status' => 'Distributed',
                'received_by' => $farmer->name,
            ])
            ->assertRedirect();
        $this->assertSame('7.00', $program->fresh()->quantity);

        $distribution = Distribution::where('farmer_id', $farmer->id)->firstOrFail();
        $this->delete(route('distributions.delete', $distribution))->assertRedirect();
        $this->assertSame('10.00', $program->fresh()->quantity);

        $this->post(route('distributions.store'), [
            'farmer_id' => $farmer->id,
            'assistance_program_id' => $program->id,
            'quantity' => 2,
            'distribution_date' => now()->toDateString(),
            'status' => 'Pending',
            'received_by' => $farmer->name,
        ])->assertRedirect();
        $pendingDistribution = Distribution::where('farmer_id', $farmer->id)->firstOrFail();
        $this->assertSame('10.00', $program->fresh()->quantity);
        $this->patch(route('distributions.status', $pendingDistribution))->assertRedirect();
        $this->assertSame('8.00', $program->fresh()->quantity);
        $this->delete(route('distributions.delete', $pendingDistribution))->assertRedirect();
        $this->assertSame('10.00', $program->fresh()->quantity);

        $this->actingAs($admin)
            ->delete(route('assistance.delete', $program))
            ->assertRedirect();
        $this->assertDatabaseMissing('assistance_programs', ['id' => $program->id]);
    }

    private function createFarmer(string $name, string $barangay, User $registrar): Farmer
    {
        return Farmer::create([
            'beneficiary_code' => 'TEST-'.strtoupper(bin2hex(random_bytes(4))),
            'name' => $name,
            'sex' => 'Prefer not to say',
            'household_size' => 1,
            'barangay' => $barangay,
            'status' => 'Active',
            'registered_by' => $registrar->id,
        ]);
    }
}
