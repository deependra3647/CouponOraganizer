<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        // MongoDB creates the collection automatically on first insert.
        // No schema definition needed — just ensure the collection exists.
        if (! Schema::connection('mongodb')->hasTable('password_reset_tokens')) {
            Schema::connection('mongodb')->create('password_reset_tokens', function (Blueprint $collection) {
                $collection->string('token');
                $collection->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('password_reset_tokens');
    }
};
