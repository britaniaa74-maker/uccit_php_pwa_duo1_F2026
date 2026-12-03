<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('courses', function(Blueprint $table) { $table->id(); $table->string('code',6)->unique(); $table->string('name',150); $table->unsignedTinyInteger('credits'); $table->string('prerequisites',255)->nullable(); $table->text('description'); }); }
 public function down(): void { Schema::dropIfExists('courses'); }
};
