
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

            // Certificate relationships
            $table->foreignId('student_id')
                ->constrained('students');

            $table->foreignId('institute_id')
                ->constrained('institutes');

            $table->foreignId('issued_by_user_id')
                ->constrained('users');

            // Certificate identification
            $table->string('certificate_code')->unique();
            $table->string('verification_token')->unique();
            $table->string('certificate_title');

            // Academic information
            $table->year('graduation_year');
            $table->date('issue_date');

            // Certificate management
            $table->enum('status', [
                'VALID',
                'REVOKED'
            ])->default('VALID');

            $table->enum('source_type', [
                'NEW',
                'EXISTING'
            ])->default('NEW');

            $table->string('pdf_path')->nullable();
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
