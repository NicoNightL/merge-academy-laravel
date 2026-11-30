<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            $table->string('certificate_number', 64)->unique(); // format: MA-{SECTION}-{TRACK}-{YYYY}-{NNNNN}
            $table->string('verification_code', 64)->unique(); // for public verification
            // Should-Fix #13: certificate.snapshot documented keys
            // Required keys: user_name, track_title, section_name, hours, score, issued_at, certificate_number, verification_code, instructor_name
            $table->jsonb('snapshot')->nullable(); // frozen track/user data at issuance
            $table->foreignId('pdf_media_id')->nullable(); // MediaLibrary PDF attachment
            $table->timestampTz('issued_at')->useCurrent();
            $table->timestampTz('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'issued_at']);
            $table->index(['track_id', 'issued_at']);
            $table->index('verification_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
