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
            $table->string('status')->default('Aktif')->after('email');
            $table->date('joined')->nullable()->after('status');
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('Super Admin');
            $table->string('uid')->nullable()->unique();
            $table->date('since')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status')->default('Aktif');
            $table->string('icon')->nullable();
            $table->unsignedInteger('habits')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('cat')->nullable();
            $table->unsignedInteger('target')->default(1);
            $table->unsignedInteger('done')->default(0);
            $table->unsignedInteger('total')->default(1);
            $table->string('status')->default('Belum Mulai');
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('xp')->default(50);
            $table->string('icon')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('Artikel Wellness');
            $table->string('title');
            $table->string('author')->nullable();
            $table->date('date')->nullable();
            $table->string('status')->default('Draf');
            $table->longText('body')->nullable();
            $table->timestamps();
        });

        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['email', 'achievement_id']);
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('contents');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('habits');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('admins');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'joined']);
        });
    }
};
