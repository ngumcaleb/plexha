<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('opportunity_details', function (Blueprint $table) {
            $table->string('opportunity_type', 32)->default('other')->after('listing_id');
        });
    }

    public function down(): void
    {
        Schema::table('opportunity_details', function (Blueprint $table) {
            $table->dropColumn('opportunity_type');
        });
    }
};
