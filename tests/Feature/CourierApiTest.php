<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_persists_valid_courier_and_rejects_invalid_level(): void
    {
        $response = $this->postJson('/api/couriers', ['name' => 'Budi Agung', 'email' => 'budi@example.test', 'level' => 3]);
        $response->assertCreated()->assertJsonPath('name', 'Budi Agung');
        $this->assertDatabaseHas('couriers', ['email' => 'budi@example.test', 'level' => 3]);
        $this->postJson('/api/couriers', ['name' => 'Bad', 'level' => 6])->assertUnprocessable()->assertJsonValidationErrors(['level']);
    }

    public function test_index_searches_all_name_terms_filters_levels_sorts_and_paginates(): void
    {
        Courier::create(['name' => 'Budiono Hadi Agung', 'level' => 2]);
        Courier::create(['name' => 'Budi Agung', 'level' => 3]);
        Courier::create(['name' => 'Agung Budi', 'level' => 4]);
        $this->getJson('/api/couriers?search=budi+agung&level=2,3&per_page=1')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('total', 2)->assertJsonPath('data.0.name', 'Budi Agung');
    }

    public function test_show_update_and_destroy(): void
    {
        $courier = Courier::create(['name' => 'Sari', 'level' => 1]);
        $this->getJson('/api/couriers/'.$courier->id)->assertOk()->assertJsonPath('name', 'Sari');
        $this->putJson('/api/couriers/'.$courier->id, ['name' => 'Sari Baru', 'level' => 5])->assertOk()->assertJsonPath('level', 5);
        $this->assertDatabaseHas('couriers', ['id' => $courier->id, 'name' => 'Sari Baru', 'level' => 5]);
        $this->deleteJson('/api/couriers/'.$courier->id)->assertNoContent();
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}
