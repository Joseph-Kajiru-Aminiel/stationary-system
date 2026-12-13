<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notifications')) {
            $this->createLaravelNotificationsTable();

            return;
        }

        if (Schema::hasColumn('notifications', 'notifiable_type')) {
            return;
        }

        if (Schema::hasTable('legacy_notifications')) {
            throw new RuntimeException('Cannot migrate notifications while legacy_notifications already exists.');
        }

        Schema::rename('notifications', 'legacy_notifications');
        $this->createLaravelNotificationsTable();

        foreach (DB::table('legacy_notifications')->whereNotNull('user_id')->orderBy('id')->get() as $legacy) {
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\LegacyStoreNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $legacy->user_id,
                'data' => json_encode([
                    'title' => $legacy->title,
                    'message' => $legacy->message,
                    'channel' => $legacy->channel,
                ], JSON_THROW_ON_ERROR),
                'read_at' => $legacy->read_at,
                'created_at' => $legacy->created_at,
                'updated_at' => $legacy->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('legacy_notifications')) {
            return;
        }

        Schema::dropIfExists('notifications');
        Schema::rename('legacy_notifications', 'notifications');
    }

    private function createLaravelNotificationsTable(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }
};
