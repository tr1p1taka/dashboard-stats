<?php

namespace Tests\Feature;

use App\Models\Stat;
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
        $response = $this->post('/stats', [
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
        $stat = Stat::factory()->create([
            'label' => 'Ancien',
            'value' => 1,
        ]);

        $response = $this->put("/stats/{$stat->id}", [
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
        $stat = Stat::factory()->create();

        $response = $this->delete("/stats/{$stat->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('stats', [
            'id' => $stat->id,
        ]);
    }
}                          