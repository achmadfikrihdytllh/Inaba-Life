<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('total_exp')->default(0);
            $t->unsignedInteger('coins')->default(0);
            $t->unsignedInteger('focus_sessions')->default(0);
            $t->timestamps();
        });

        Schema::create('stats', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->unsignedInteger('exp')->default(0);
            $t->timestamps();
        });

        Schema::create('quests', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->foreignId('stat_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('exp')->default(10);
            $t->boolean('is_daily')->default(false);
            $t->string('slot', 10)->default('malam'); // pagi, siang, malam
            $t->date('completed_on')->nullable();
            $t->timestamps();
        });

        Schema::create('dungeons', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->unsignedTinyInteger('floors')->default(5);
            $t->unsignedTinyInteger('floor')->default(0);
            $t->date('due_on')->nullable();
            $t->timestamp('cleared_at')->nullable();
            $t->timestamps();
        });

        Schema::create('friends', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->unsignedSmallInteger('interactions')->default(0);
            $t->date('last_met_on')->nullable();
            $t->timestamps();
        });

        Schema::create('personas', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->foreignId('stat_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('unlock_rank')->default(1);
            $t->timestamps();
        });

        Schema::create('rewards', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->unsignedInteger('cost');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['rewards', 'personas', 'friends', 'dungeons', 'quests', 'stats', 'profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
