<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->foreignId('customer_id')->index();
            $table->foreignId('user_id')->constrained();
            $this->addOrder($table);
        });
    }

    private function addOrder(Blueprint $table): void
    {
        $table->foreign('order_id')->references('id')->on('orders');
    }

    public function down(): void
    {
        Schema::drop('orders');
    }
};
