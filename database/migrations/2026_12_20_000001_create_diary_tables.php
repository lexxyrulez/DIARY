<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender', 10)->after('email');
            $table->string('currency', 8)->default('TZS')->after('gender');
            $table->unsignedTinyInteger('cycle_length')->default(28)->after('currency');
            $table->unsignedTinyInteger('period_length')->default(5)->after('cycle_length');
        });

        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('emoji', 16)->default('📁');
            $table->timestamps();
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('folder_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 20)->index();
            $table->string('title', 160)->nullable();
            $table->text('body')->nullable();
            $table->string('mood', 16)->nullable();
            $table->string('place', 120)->nullable();
            $table->date('happened_on')->nullable()->index();
            $table->date('due_on')->nullable();
            $table->unsignedTinyInteger('progress')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('note_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained()->cascadeOnDelete();
            $table->string('text', 200);
            $table->boolean('is_done')->default(false);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('cycle_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->string('flow', 10)->default('medium');
            $table->json('symptoms')->nullable();
            $table->string('mood', 16)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'started_on']);
        });

        Schema::create('wealth_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 12);
            $table->string('title', 120);
            $table->decimal('amount', 15, 2);
            $table->date('recorded_on')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wealth_entries');
        Schema::dropIfExists('cycle_logs');
        Schema::dropIfExists('checklist_items');
        Schema::dropIfExists('note_photos');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('folders');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['gender', 'currency', 'cycle_length', 'period_length']);
        });
    }
};
