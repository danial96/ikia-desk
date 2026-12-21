<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Group chats: a member can be made an admin of that one group (add/remove people, rename, delete). */
    public function up(): void
    {
        Schema::table('conversation_members', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('conversation_members', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
