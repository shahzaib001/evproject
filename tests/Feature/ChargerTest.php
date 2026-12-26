<?php

namespace Tests\Feature;

use App\Models\Charger;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ChargerTest extends TestCase
{
    use RefreshDatabase;

    private function charger(array $with = []): Charger
    {
        return Charger::create($with + [
            'slug' => 'test-pump', 'name' => 'Test Pump', 'address' => 'Main Road', 'city' => 'Lahore',
            'latitude' => 31.5, 'longitude' => 74.3, 'location_accuracy' => 'exact', 'status' => 'working', 'checked_at' => now(),
        ]);
    }

    private function save(Charger $charger, array $with = [])
    {
        return $this->actingAs(User::factory()->create())
            ->put(route('team.update', $charger), $with + ['status' => 'working', 'trial' => 'yes']);
    }

    public function test_drivers_see_a_checked_working_charger(): void
    {
        $this->charger();
        $this->get('/')->assertOk()->assertSee('Test Pump');
        $this->get('/chargers/test-pump')->assertOk()->assertSee('Confirmed working');
    }

    public static function hidden(): array
    {
        return [
            'not checked' => [['status' => 'not_checked', 'checked_at' => null]],
            'not working' => [['status' => 'not_working']],
            'private' => [['status' => 'private']],
            'rough location' => [['location_accuracy' => 'area']],
            'old check' => [['checked_at' => '2020-01-01']],
        ];
    }

    #[DataProvider('hidden')]
    public function test_drivers_never_see_unconfirmed_chargers(array $with): void
    {
        $this->charger($with);
        $this->get('/')->assertOk()->assertDontSee('Test Pump');
        $this->get('/chargers/test-pump')->assertNotFound();
    }

    public function test_call_list_needs_login(): void
    {
        $charger = $this->charger(['status' => 'not_checked']);
        $this->get('/team')->assertRedirect('/login');
        $this->get(route('team.edit', $charger))->assertRedirect('/login');
        $this->put(route('team.update', $charger), ['status' => 'working', 'trial' => 'yes'])->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/team')->assertOk()->assertSee('Test Pump');
    }

    public function test_login_works_and_rejects_a_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'a-long-password']);
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'a-long-password'])->assertRedirect('/team');
        $this->assertAuthenticatedAs($user);
    }

    public function test_saving_a_call_publishes_the_charger(): void
    {
        $charger = $this->charger(['status' => 'not_checked', 'checked_at' => null, 'location_accuracy' => 'area']);
        $this->save($charger, ['phone' => '0300 1234567', 'location' => '31.5204, 74.3587', 'notes' => 'Spoke to the manager'])
            ->assertRedirect('/team')->assertSessionHasNoErrors();
        $charger->refresh();
        $this->assertSame('+923001234567', $charger->phone);
        $this->assertSame(31.5204, $charger->latitude);
        $this->assertSame('Spoke to the manager', $charger->calls->first()->notes);
        $this->assertSame(1, Charger::public()->count());
        $this->get(route('team.edit', $charger))->assertOk()->assertSee('Spoke to the manager');
    }

    public function test_working_needs_an_exact_location(): void
    {
        $charger = $this->charger(['status' => 'not_checked', 'checked_at' => null, 'location_accuracy' => 'area']);
        $this->save($charger)->assertSessionHasErrors('location');
        $this->assertSame('not_checked', $charger->refresh()->status);
        $this->assertCount(0, $charger->calls);
    }

    public function test_no_answer_does_not_count_as_a_check(): void
    {
        $charger = $this->charger(['status' => 'not_checked', 'checked_at' => null]);
        $this->save($charger, ['status' => 'no_answer', 'trial' => 'not_asked'])->assertSessionHasNoErrors();
        $this->assertNull($charger->refresh()->checked_at);
    }

    public function test_team_can_add_a_charger_once(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/team/chargers/new')->assertOk();
        $new = ['name' => 'New Pump', 'address' => 'Canal Road', 'city' => 'Lahore'];
        $this->post('/team/chargers', $new)->assertRedirect('/team/chargers/new-pump-lahore');
        $this->post('/team/chargers', $new)->assertSessionHasErrors('name');
        $this->assertSame(0, Charger::public()->count());
    }

    public function test_reads_locations(): void
    {
        $this->assertSame([31.52, 74.35], Charger::parseCoordinates('31.52, 74.35'));
        $this->assertSame([31.5, 74.4], Charger::parseCoordinates('https://www.google.com/maps/place/X/@31.1,74.1,17z/data=!3d31.5!4d74.4'));
        $this->assertNull(Charger::parseCoordinates('51.5072, -0.1276'));
        $this->assertNull(Charger::parseCoordinates('https://maps.app.goo.gl/abc'));
    }

    public function test_import_is_complete_and_never_overwrites_calls(): void
    {
        $this->artisan('chargers:import')->assertSuccessful();
        $this->assertSame(43, Charger::count());
        $this->assertSame(0, Charger::public()->count());
        $first = Charger::first();
        $first->update(['status' => 'closed']);
        $this->artisan('chargers:import')->assertSuccessful();
        $this->assertSame(43, Charger::count());
        $this->assertSame('closed', $first->refresh()->status);
    }
}
