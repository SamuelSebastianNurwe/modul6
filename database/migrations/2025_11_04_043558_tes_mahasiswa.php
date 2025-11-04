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
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('jurusan');
            $table->integer('umur');
            $table->timestamps();
        });

        Schema::create('sensor' , function (Blueprint $table) {
            $table->id();
            $table->string('tipe');
            $table->text('deskripsi');
            $table->decimal('lattitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('alamat');
            $table->integer('nilai_sensor');
            $table->date('tanggal');
            $table->time('jam');
            $table->boolean('is_alarm')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('sensor');
    }
};