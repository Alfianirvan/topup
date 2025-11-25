<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // game id di server eksternal
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('denominations')->nullable(); // example prices & item codes
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('games'); }
};
