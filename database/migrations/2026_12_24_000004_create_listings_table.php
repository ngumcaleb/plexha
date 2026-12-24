<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('type', 20)->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('media')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable()->index();
            $table->date('deadline')->nullable()->index();
            $table->dateTime('event_date')->nullable()->index();
            $table->string('location')->nullable();
            $table->boolean('is_remote')->default(false);
            $table->text('terms')->nullable();
            $table->string('external_url')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable()->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('featured_at')->nullable()->index();
            $table->timestamp('featured_until')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'type']);
            $table->index(['status', 'featured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
