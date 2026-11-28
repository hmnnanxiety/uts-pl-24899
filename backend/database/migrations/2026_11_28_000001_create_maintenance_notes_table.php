<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('gear_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('body', 500);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['gear_item_id', 'created_at', 'id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE maintenance_notes ADD CONSTRAINT maintenance_notes_body_not_blank CHECK (body ~ '[^[:space:]]')");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_notes');
    }
};
