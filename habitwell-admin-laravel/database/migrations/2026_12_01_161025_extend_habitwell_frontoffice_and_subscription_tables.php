<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 40)->nullable()->unique();
            $table->string('auth_provider', 20)->default('local');
            $table->string('provider_user_id', 191)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('profile_photo_url', 500)->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('privacy_policy_accepted_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('account_status', 32)->default('active');
            $table->softDeletes();
            $table->unique(['auth_provider', 'provider_user_id']);
        });

        Schema::table('habits', function (Blueprint $table) {
            $table->text('description')->nullable();
            $table->decimal('target_value', 10, 2)->default(1);
            $table->string('unit', 30)->default('kali');
            $table->string('frequency_type', 32)->default('daily');
            $table->unsignedSmallInteger('times_per_period')->default(1);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamp('archived_at')->nullable();
        });

        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('remember_me')->default(false);
            $table->boolean('notifications_enabled')->default(true);
            $table->boolean('adaptive_reminders_enabled')->default(true);
            $table->string('timezone', 60)->default('Asia/Jakarta');
            $table->string('language_code', 10)->default('id');
            $table->string('theme', 10)->default('system');
            $table->timestamps();
        });

        Schema::create('habit_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->timestamps();
            $table->unique(['habit_id', 'day_of_week']);
        });

        Schema::create('habit_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->string('reminder_label', 100)->nullable();
            $table->time('reminder_time')->default('08:00:00');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->index(['is_enabled', 'reminder_time']);
        });

        Schema::create('habit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('habit_id')->nullable()->constrained()->nullOnDelete();
            $table->date('log_date');
            $table->decimal('value', 10, 2)->default(1);
            $table->string('status', 20)->default('completed');
            $table->text('note')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'log_date']);
            $table->index(['habit_id', 'log_date']);
        });

        Schema::create('wellness_activities', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category', 80);
            $table->string('short_description', 255);
            $table->text('description');
            $table->unsignedSmallInteger('duration_minutes');
            $table->string('difficulty', 30)->default('Mudah');
            $table->text('benefits')->nullable();
            $table->string('audio_title')->nullable();
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('wellness_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('wellness_activities')->cascadeOnDelete();
            $table->unsignedSmallInteger('step_number');
            $table->string('title');
            $table->text('instruction');
            $table->unsignedSmallInteger('duration_seconds')->nullable();
            $table->timestamps();
            $table->unique(['activity_id', 'step_number']);
        });

        Schema::create('activity_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_id')->nullable()->constrained('wellness_activities')->nullOnDelete();
            $table->string('status', 20)->default('started');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->text('reflection')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'started_at']);
        });

        Schema::create('user_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 50);
            $table->string('summary', 255);
            $table->foreignId('habit_log_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('activity_session_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('occurred_at')->useCurrent();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'occurred_at']);
        });

        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_code', 40)->unique();
            $table->string('name', 100);
            $table->string('billing_period', 20);
            $table->decimal('price', 12, 2)->default(0);
            $table->char('currency', 3)->default('IDR');
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->decimal('original_price', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->unsignedInteger('habit_limit')->nullable();
            $table->boolean('includes_ai_analysis')->default(false);
            $table->boolean('includes_full_wellness_catalog')->default(false);
            $table->boolean('includes_cloud_sync')->default(false);
            $table->boolean('includes_adaptive_reminders')->default(false);
            $table->boolean('ad_free')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('subscription_plans')->restrictOnDelete();
            $table->string('subscription_code', 60)->unique();
            $table->string('status', 30)->default('pending');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->string('renewal_method', 80)->nullable();
            $table->timestamp('cancellation_requested_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_code', 60)->unique();
            $table->string('gateway_reference', 150)->nullable()->index();
            $table->string('plan_name_snapshot', 100);
            $table->string('billing_period_snapshot', 30)->nullable();
            $table->decimal('normal_amount', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('service_fee', 12, 2)->default(0);
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('IDR');
            $table->string('payment_method', 80);
            $table->string('payment_channel', 80)->nullable();
            $table->string('virtual_account_number', 100)->nullable();
            $table->text('payment_instructions')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('failure_reason', 500)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('receipt_url', 500)->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });

        DB::statement("CREATE VIEW v_habit_daily_summary AS
            SELECT h.user_id, hl.log_date, COUNT(*) AS total_logged_habits,
            SUM(CASE WHEN hl.status = 'completed' THEN 1 ELSE 0 END) AS completed_habits,
            CASE WHEN COUNT(*) = 0 THEN 0
                 ELSE ROUND(100 * SUM(CASE WHEN hl.status = 'completed' THEN 1 ELSE 0 END) / COUNT(*), 0)
            END AS completion_percent
            FROM habits h JOIN habit_logs hl ON hl.habit_id = h.id
            GROUP BY h.user_id, hl.log_date");

        DB::statement('CREATE VIEW v_payment_history AS
            SELECT id, user_id, transaction_code, plan_name_snapshot, amount, currency,
            payment_method, payment_channel, status, created_at, paid_at
            FROM payment_transactions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_payment_history');
        DB::statement('DROP VIEW IF EXISTS v_habit_daily_summary');
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('subscription_plans');
        Schema::dropIfExists('user_history');
        Schema::dropIfExists('activity_sessions');
        Schema::dropIfExists('wellness_steps');
        Schema::dropIfExists('wellness_activities');
        Schema::dropIfExists('habit_logs');
        Schema::dropIfExists('habit_reminders');
        Schema::dropIfExists('habit_schedules');
        Schema::dropIfExists('user_settings');
        Schema::table('habits', function (Blueprint $table) {
            $table->dropColumn([
                'description', 'target_value', 'unit', 'frequency_type', 'times_per_period',
                'start_date', 'end_date', 'is_active', 'sort_order', 'archived_at',
            ]);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_auth_provider_provider_user_id_unique');
            $table->dropUnique('users_username_unique');
            $table->dropColumn([
                'username', 'auth_provider', 'provider_user_id', 'phone', 'profile_photo_url',
                'terms_accepted_at', 'privacy_policy_accepted_at', 'last_login_at',
                'account_status', 'deleted_at',
            ]);
        });
    }
};
