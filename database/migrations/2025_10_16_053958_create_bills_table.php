<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('consultation_fee', 8, 2);
            $table->decimal('medication_charges', 8, 2)->default(0);
            $table->decimal('lab_charges', 8, 2)->default(0);
            $table->decimal('room_charges', 8, 2)->default(0);
            $table->decimal('total_amount', 8, 2);
            $table->enum('payment_status', ['Paid', 'Pending', 'Partial'])->default('Pending');
            $table->date('bill_date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bills');
    }
};