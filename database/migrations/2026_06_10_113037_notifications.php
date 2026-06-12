<?php

use App\Enums\Channel;
use App\Enums\Priority;
use App\Enums\Status;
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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id', false, true);
            $table->enum('channel', [Channel::SMS, Channel::EMAIL]);
            $table->text('text');
            $table->enum('priority', [Priority::HIGH, Priority::NORMAL, Priority::LOW]);
            $table->enum('status', [Status::QUEUED, Status::SENT, Status::DELIVERED, Status::FAILED])->default(Status::QUEUED);
            $table->text('status_message')->nullable();
            $table->integer('retry_count', false, true)->default(0);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
            $table->index('status');
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
