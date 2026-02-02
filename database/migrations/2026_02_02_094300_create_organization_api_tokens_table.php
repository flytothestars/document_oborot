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
        Schema::create('organization_api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Название токена (например, "Продакшен", "Тестирование")
            $table->string('hash')->unique(); // Хэш токена
            $table->string('token')->unique(); // Tокена
            $table->string('token_prefix', 6)->index(); // Первые 6 символов для идентификации
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('permissions')->nullable(); // Список разрешений
            $table->integer('rate_limit')->default(100); // Лимит запросов в минуту
            $table->json('ip_restrictions')->nullable(); // Ограничения по IP
            $table->json('user_agent_restrictions')->nullable(); // Ограничения по User-Agent
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_api_tokens');
    }
};
