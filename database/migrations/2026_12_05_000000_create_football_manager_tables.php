<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('leagues',function(Blueprint $t):void{$t->string('id')->primary();$t->string('name');$t->string('country',8);$t->string('conf',8)->default('');$t->unsignedTinyInteger('strength')->default(60);$t->unsignedTinyInteger('level')->default(1);$t->string('parent_id')->nullable();$t->timestamps();});
  Schema::create('clubs',function(Blueprint $t):void{$t->string('id')->primary();$t->string('league_id');$t->string('name');$t->string('short',12);$t->unsignedTinyInteger('strength')->default(60);$t->string('primary_color',7)->default('#1f5fd1');$t->timestamps();$t->foreign('league_id')->references('id')->on('leagues')->cascadeOnDelete();$t->unique(['league_id','name']);});
  Schema::create('careers',function(Blueprint $t):void{$t->id();$t->string('manager_name',80);$t->string('club_id');$t->string('season',12)->default('2026/27');$t->unsignedSmallInteger('current_week')->default(1);$t->unsignedBigInteger('budget')->default(25000000);$t->unsignedSmallInteger('world_x')->default(480);$t->unsignedSmallInteger('world_y')->default(300);$t->timestamps();$t->foreign('club_id')->references('id')->on('clubs')->cascadeOnDelete();});
  Schema::create('players',function(Blueprint $t):void{$t->id();$t->string('club_id');$t->string('name');$t->string('position',4);$t->unsignedTinyInteger('age')->default(20);$t->unsignedTinyInteger('overall')->default(55);$t->unsignedTinyInteger('potential')->default(68);$t->boolean('is_academy')->default(false)->index();foreach(['technical','fitness','tactics','finishing','goalkeeping','morale'] as $a){$t->unsignedTinyInteger($a)->default(55);}$t->timestamps();$t->foreign('club_id')->references('id')->on('clubs')->cascadeOnDelete();$t->index(['club_id','is_academy']);});
  Schema::create('training_sessions',function(Blueprint $t):void{$t->id();$t->foreignId('career_id')->constrained()->cascadeOnDelete();$t->string('club_id');$t->string('type',24);$t->unsignedTinyInteger('intensity')->default(3);$t->unsignedSmallInteger('week')->default(1);$t->unsignedSmallInteger('players_trained')->default(0);$t->text('report')->nullable();$t->timestamps();$t->foreign('club_id')->references('id')->on('clubs')->cascadeOnDelete();});
 }
 public function down(): void {Schema::dropIfExists('training_sessions');Schema::dropIfExists('players');Schema::dropIfExists('careers');Schema::dropIfExists('clubs');Schema::dropIfExists('leagues');}
};