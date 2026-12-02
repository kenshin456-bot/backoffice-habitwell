<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_payment_history');
        Schema::dropIfExists('payment_transactions');
    }

    public function down(): void
    {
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

        DB::statement('CREATE VIEW v_payment_history AS
            SELECT id, user_id, transaction_code, plan_name_snapshot, amount, currency,
            payment_method, payment_channel, status, created_at, paid_at
            FROM payment_transactions');
    }
};
