<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Searches show only canonical records (`canonical_trial_id` is null) in a chosen order. With
 * an index on the sort column alone, MySQL walks it and reads every full row (each holds its
 * raw registry record) to check `canonical_trial_id`: a registry filter matching a few
 * thousand of 580,000 studies then took minutes. These indexes answer both from the index.
 */
return new class extends Migration
{
    private const array SORT_COLUMNS = ['last_update_post_date', 'start_date', 'study_first_post_date'];

    public function up(): void
    {
        Schema::table('clinical_trials', function (Blueprint $table): void {
            foreach (self::SORT_COLUMNS as $column) {
                $table->index(['canonical_trial_id', $column], "clinical_trials_canonical_{$column}_index");
            }
        });
    }

    public function down(): void
    {
        Schema::table('clinical_trials', function (Blueprint $table): void {
            foreach (self::SORT_COLUMNS as $column) {
                $table->dropIndex("clinical_trials_canonical_{$column}_index");
            }
        });
    }
};
