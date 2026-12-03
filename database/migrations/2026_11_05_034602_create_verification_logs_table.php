
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('certificate_id')
                ->nullable()
                ->constrained('certificates')
                ->nullOnDelete();

            $table->string('searched_certificate_code')->nullable();

            $table->enum('verification_method', [
                'QR_CODE',
                'MANUAL_ID'
            ]);

            $table->enum('result', [
                'VALID',
                'REVOKED',
                'NOT_FOUND'
            ]);

            $table->timestamp('verified_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_logs');
    }
};
