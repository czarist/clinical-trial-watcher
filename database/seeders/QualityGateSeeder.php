<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ClinicalTrials\ClinicalTrial;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;

final class QualityGateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@admin.com')->first();
        $teamPlan = Plan::query()->where('name', Plan::TEAM_AI)->first();

        if ($admin !== null && $teamPlan !== null) {
            $admin->forceFill(['plan_id' => $teamPlan->id])->save();
            $priceId = $teamPlan->stripe_price_id ?? 'price_quality_gate_team_ai';
            $teamPlan->forceFill(['stripe_price_id' => $priceId])->save();
            $admin->subscriptions()->updateOrCreate(
                ['type' => 'default'],
                [
                    'plan_id' => $teamPlan->id,
                    'stripe_id' => 'sub_quality_gate_admin',
                    'stripe_status' => 'active',
                    'stripe_price' => $priceId,
                    'quantity' => 1,
                ],
            );
        }

        if (ClinicalTrial::query()->where('nct_id', 'NCT00000001')->exists()) {
            return;
        }

        ClinicalTrial::factory()->create([
            'nct_id' => 'NCT00000001',
            'brief_title' => 'Deterministic quality gate study',
            'official_title' => 'Deterministic quality gate study',
            'overall_status' => 'RECRUITING',
            'sponsor_name' => 'Quality Gate Test Sponsor',
            'brief_summary' => 'Synthetic study data used only by automated quality checks.',
            'start_date' => '2026-01-01',
            'primary_completion_date' => '2027-01-01',
            'completion_date' => '2027-06-01',
            'study_first_post_date' => '2025-12-01',
            'last_update_post_date' => '2026-11-30',
        ]);
    }
}
