<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PollingUnitResultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_loads_without_a_selection(): void
    {
        $this->get('/polling-unit-results')->assertStatus(200);
    }

    public function test_page_loads_with_a_valid_selection(): void
    {
        DB::table('polling_unit')->insert([
            'uniqueid' => 8,
            'polling_unit_id' => 6,
            'ward_id' => 8,
            'lga_id' => 17,
            'uniquewardid' => 181,
            'polling_unit_number' => 'DT1708006',
            'polling_unit_name' => 'Sapele Ward 8 PU',
            'polling_unit_description' => null,
            'lat' => '5.59371889',
            'long' => '5.999311165',
            'entered_by_user' => null,
            'date_entered' => null,
            'user_ip_address' => null,
        ]);

        $this->get('/polling-unit-results?polling_unit=8')->assertStatus(200);
    }

    public function test_unknown_selection_is_rejected(): void
    {
        $this->get('/polling-unit-results?polling_unit=99999')
            ->assertStatus(302)
            ->assertSessionHasErrors('polling_unit');
    }
}
