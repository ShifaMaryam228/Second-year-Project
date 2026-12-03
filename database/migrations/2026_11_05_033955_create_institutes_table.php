
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institutes', function (Blueprint $table) {
            $table->id();

            $table->string('institute_name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->text('address');

            $table->enum('status', [
                'PENDING',
                'APPROVED',
                'REJECTED'
            ])->default('PENDING');

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutes');
    }
};
