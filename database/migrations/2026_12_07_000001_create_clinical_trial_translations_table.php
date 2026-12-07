<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Machine translations of a study's registry text, one per reader language, shared by every
 * reader. source_hash identifies the original text, so a study changed by a later import is
 * translated again instead of showing a stale translation.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_trial_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinical_trial_id')->constrained('clinical_trials')->cascadeOnDelete();
            $table->string('locale', 8);
            $table->char('source_hash', 40);
            $table->string('source_language', 8)->nullable();
            $table->boolean('same_language')->default(false);
            $table->json('fields')->nullable();
            $table->string('translator', 32);
            $table->timestamps();

            $table->unique(['clinical_trial_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_trial_translations');
    }
};
