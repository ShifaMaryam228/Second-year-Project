
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'SYSTEM_ADMIN',
                'INSTITUTE_STAFF',
                'STUDENT'
            ])->default('STUDENT')->after('password');

            $table->enum('status', [
                'ACTIVE',
                'INACTIVE'
            ])->default('ACTIVE')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status']);
        });
    }
};
