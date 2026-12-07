<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('reservations', function(Blueprint $table){
 $table->id(); $table->string('reservation_code')->unique(); $table->string('guest_name'); $table->string('contact_number'); $table->string('email')->nullable(); $table->string('reservation_type'); $table->string('accommodation')->nullable(); $table->date('check_in'); $table->date('check_out')->nullable(); $table->decimal('total_amount',10,2)->default(0); $table->string('status')->default('Pending'); $table->text('notes')->nullable(); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('reservations'); } };
