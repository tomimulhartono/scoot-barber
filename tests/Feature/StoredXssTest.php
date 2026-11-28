<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoredXssTest extends TestCase
{
    use RefreshDatabase;

    /** Blade's {{ }} does not escape backticks or "${", so names must never land inside a JS template literal. */
    public function test_item_and_package_names_never_reach_inline_scripts(): void
    {
        $payload = '${alert(document.domain)}`;alert(1);`';
        Item::create(['name' => $payload, 'stock' => 1]);
        Package::create(['name' => $payload, 'price' => 1000]);

        $employee = User::factory()->create();
        $employee->role = User::ROLE_EMPLOYEE;
        $employee->save();

        $html = $this->actingAs($employee)->get('/daily-transactions')->assertOk()->getContent();

        preg_match_all('#<script\b[^>]*>(.*?)</script>#si', $html, $scripts);
        foreach ($scripts[1] as $script) {
            $this->assertStringNotContainsString('alert(document.domain)', $script);
        }
    }

    public function test_employee_cannot_reach_admin_pages(): void
    {
        $employee = User::factory()->create();
        $employee->role = User::ROLE_EMPLOYEE;
        $employee->save();

        $this->actingAs($employee)->get('/employee')->assertForbidden();
        $this->actingAs($employee)->post('/item/store', ['name' => 'x', 'stock' => 1])->assertForbidden();
    }
}
