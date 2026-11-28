<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('model_changes', function (Blueprint $table) {
            $table->string('model_id')->change();
            $table->string('user_id')->nullable()->change();
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void {
        Schema::table('model_changes', function (Blueprint $table) {
            $table->dropIndex(['model_type', 'model_id']);
            $table->unsignedBigInteger('model_id')->change();
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }
};
