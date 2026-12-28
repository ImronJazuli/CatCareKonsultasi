<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_references', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('category', 80);
            $table->string('pet_type', 32)->default('Kucing & Anjing');
            $table->text('keywords')->nullable();
            $table->text('content');
            $table->string('urgency_hint', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'pet_type']);
        });

        Schema::table('chat_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('chat_messages', 'pet_id')) {
                $table->foreignId('pet_id')->nullable()->after('user_id')->constrained('pets')->nullOnDelete();
            }
            if (! Schema::hasColumn('chat_messages', 'response_mode')) {
                $table->string('response_mode', 16)->nullable()->after('role');
            }
            if (! Schema::hasColumn('chat_messages', 'reference_ids')) {
                $table->json('reference_ids')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            if (Schema::hasColumn('chat_messages', 'pet_id')) {
                $table->dropConstrainedForeignId('pet_id');
            }
            if (Schema::hasColumn('chat_messages', 'response_mode')) {
                $table->dropColumn('response_mode');
            }
            if (Schema::hasColumn('chat_messages', 'reference_ids')) {
                $table->dropColumn('reference_ids');
            }
        });

        Schema::dropIfExists('chatbot_references');
    }
};
