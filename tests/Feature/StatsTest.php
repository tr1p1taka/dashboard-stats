<?php

namespace Tests\Feature;

use App\Models\Stat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_stats_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/stats', [
            'label' => 'Test',
            'value' => 42,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('stats', [
            'label' => 'Test',
            'value' => 42,
        ]);
    }

    public function test_stats_can_be_updated(): void
    {
        $user = User::factory()->create();
        $stat = Stat::factory()->create(['label' => 'Ancien', 'value' => 1]);

        $response = $this->actingAs($user)->put("/stats/{$stat->id}", [
            'label' => 'Nouveau',
            'value' => 99,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('stats', [
            'id' => $stat->id,
            'label' => 'Nouveau',
            'value' => 99,
        ]);
    }

    public function test_stats_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $stat = Stat::factory()->create();

        $response = $this->actingAs($user)->delete("/stats/{$stat->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('stats', [
            'id' => $stat->id,
        ]);
    }

    public function test_update_stat_returns_json(): void
    {
        $user = User::factory()->create();
        $stat = Stat::factory()->create(['label' => 'Ancien', 'value' => 10]);

        $response = $this->actingAs($user)->putJson("/stats/{$stat->id}", [
            'label' => 'Nouveau',
            'value' => 25,
        ]);

        $response->assertOk()->assertJson(['label' => 'Nouveau', 'value' => 25]);
        $this->assertDatabaseHas('stats', [
            'id' => $stat->id,
            'label' => 'Nouveau',
            'value' => 25,
        ]);
    }

    public function test_guest_cannot_modify_stats(): void
    {
        $stat = Stat::factory()->create(['label' => 'Ancien', 'value' => 1]);

        $this->put("/stats/{$stat->id}", ['label' => 'Pirate', 'value' => 999]);
        $this->delete("/stats/{$stat->id}");

        $this->assertDatabaseHas('stats', [
            'id' => $stat->id,
            'label' => 'Ancien',
            'value' => 1,
        ]);
    }
}