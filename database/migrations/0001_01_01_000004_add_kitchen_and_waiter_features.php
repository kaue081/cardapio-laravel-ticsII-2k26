<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_available')->default(true)->after('role');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('waiter_id')->nullable()->after('dining_table_id')->constrained('users')->nullOnDelete();
            $table->boolean('delivery_notified')->default(false)->after('waiter_called');
            $table->timestamp('delivery_notified_at')->nullable()->after('delivery_notified');
            $table->timestamp('delivered_at')->nullable()->after('delivery_notified_at');
        });

        Schema::create('kitchen_supply_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('item_name');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending, resolved
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_waiter_declines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_waiter_declines');
        Schema::dropIfExists('kitchen_supply_alerts');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('waiter_id');
            $table->dropColumn(['delivery_notified', 'delivery_notified_at', 'delivered_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_available');
        });
    }
};
