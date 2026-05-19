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
    Schema::create('referal_bonus', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('refered_by'); // referer user_id
        $table->unsignedBigInteger('refered_to'); // referee user_id
        $table->string('referer_level')->nullable(); // referer's VIP level
        $table->decimal('referee_first_recharge', 10, 2)->nullable(); // deposit amount
        $table->decimal('referer_comission', 10, 2)->nullable(); // calculated bonus
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referal_bonus');
    }
};
