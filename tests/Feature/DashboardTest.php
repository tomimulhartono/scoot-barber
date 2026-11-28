<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function seedIncome(string $packageName): void
    {
        $user = User::factory()->create();
        $package = Package::create(['name' => $packageName, 'price' => 1000]);
        Transaction::create([
            'user_id' => $user->id, 'transaction_code' => 'TRX-'.$package->id, 'type' => Transaction::TYPE_INCOME,
            'package_id' => $package->id, 'quantity' => 1, 'total' => 1000,
        ]);
    }

    public function test_dashboard_renders(): void
    {
        $this->seedIncome('Potong');

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk();
    }

    /** A trailing backslash in one name must not let the next name break out of the JS string. */
    public function test_chart_labels_are_json_encoded(): void
    {
        $names = ['Cukur '.chr(92), ');alert(document.domain)//'];
        foreach ($names as $name) {
            $this->seedIncome($name);
        }

        $html = $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->getContent();

        $this->assertMatchesRegularExpression("/type: 'doughnut',\s*data: \{\s*labels: (\[[^\]]*\])/", $html);
        preg_match("/type: 'doughnut',\s*data: \{\s*labels: (\[[^\]]*\])/", $html, $m);
        $labels = json_decode(html_entity_decode($m[1]), true);
        $this->assertIsArray($labels, 'labels must be a valid JSON array literal');
        $this->assertEqualsCanonicalizing($names, $labels);
    }
}
