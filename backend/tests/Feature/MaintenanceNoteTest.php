<?php

namespace Tests\Feature;

use App\Models\GearItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MaintenanceNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_available_gear_rejects_new_maintenance_notes(): void
    {
        $staff = User::factory()->create();
        $gear = GearItem::create([
            'created_by' => $staff->id,
            'code' => 'CAM-RED-01',
            'name' => 'Studio camera',
            'brand' => 'Canon',
            'category' => 'camera',
            'status' => 'available',
        ]);

        Sanctum::actingAs($staff);

        $this->postJson("/api/gear/{$gear->id}/maintenance-notes", [
            'body' => 'Cleaned the sensor.',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['equipment_status']);

        $this->assertDatabaseCount('maintenance_notes', 0);
    }
}
