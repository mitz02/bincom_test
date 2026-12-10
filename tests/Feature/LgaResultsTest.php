<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LgaResultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_loads_without_a_selection(): void
    {
        $this->get('/lga-results')->assertStatus(200);
    }

    public function test_page_loads_with_a_valid_selection(): void
    {
        DB::table('lga')->insert([
            'uniqueid' => 1,
            'lga_id' => 33,
            'lga_name' => 'Warri North',
            'state_id' => 25,
            'lga_description' => 'Warri North',
            'entered_by_user' => 'Bincom',
            'date_entered' => '2026-01-01 00:00:00',
            'user_ip_address' => '127.0.0.1',
        ]);

        $this->get('/lga-results?lga=33')->assertStatus(200);
    }

    public function test_unknown_selection_is_rejected(): void
    {
        $this->get('/lga-results?lga=99999')
            ->assertStatus(302)
            ->assertSessionHasErrors('lga');
    }
}
