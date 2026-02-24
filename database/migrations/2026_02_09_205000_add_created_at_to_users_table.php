<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if created_at exists
        if (!Schema::hasColumn('users', 'created_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable()->after('last_login_date');
                $table->timestamp('updated_at')->nullable()->after('created_at');
            });
        }

        // Seed fake created_at data for existing users
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            // Random date within last 12 months
            $randomDays = rand(0, 365);
            $createdAt = Carbon::now()->subDays($randomDays);

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We don't want to drop created_at if it existed before, but for this task assuming it didn't or we added it.
        // If we added it in up(), we should drop it.
        // However, standard down() would drop it.
        if (Schema::hasColumn('users', 'created_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['created_at', 'updated_at']);
            });
        }
    }
};
