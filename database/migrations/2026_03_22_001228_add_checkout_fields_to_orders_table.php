<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->string('address_line1')->nullable();
        $table->string('address_line2')->nullable();
        $table->string('city')->nullable();
        $table->string('phone')->nullable();
        $table->string('shipping_method')->nullable();
        $table->string('payment_method')->nullable();
        // If you want to store card details, never store full data; we'll just store last4 or token in real implementation
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['address_line1', 'address_line2', 'city', 'phone', 'shipping_method', 'payment_method']);
    });
}
};
