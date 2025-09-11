<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('record_date');
            $table->decimal('weight', 4, 1)->comment('体重(kg)');
            $table->integer('steps')->comment('歩数');
            $table->integer('calories')->comment('消費カロリー(kcal)');
            $table->text('memo')->nullable()->comment('メモ');
            $table->timestamps();

            // 同じ日付のデータは1つまで
            $table->unique(['user_id', 'record_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
