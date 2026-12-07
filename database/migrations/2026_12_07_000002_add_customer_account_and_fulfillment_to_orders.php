<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cuenta de cliente que hizo el pedido (si compró con sesión iniciada), para "Mis pedidos".
            $table->foreignId('user_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Estado de despacho por ítem: cada tienda gestiona solo sus productos dentro del pedido.
            $table->string('fulfillment_status')->default('pending')->after('total');
            $table->string('tracking_note')->nullable()->after('fulfillment_status');
            $table->timestamp('fulfillment_updated_at')->nullable()->after('tracking_note');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['fulfillment_status', 'tracking_note', 'fulfillment_updated_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
