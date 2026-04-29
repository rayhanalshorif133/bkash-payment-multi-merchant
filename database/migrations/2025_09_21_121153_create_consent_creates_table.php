<?php

use App\Models\PaymentQuery;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class CreateConsentCreateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consent_creates', function (Blueprint $table) {
            $table->id();
            $table->string('keyword');
            $table->string('payment_id', 50)->unique();
            $table->string('msisdn');
            $table->decimal('amount', 10, 2); 
            $table->string('redirect_url')->nullable();
            $table->string('hit_url')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('consent_creates');
    }
}
