
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('branch_name')->nullable();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('branch_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('branch_name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('branch_name');
        });
    }
};
