<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * 申請休憩の開始・終了時刻を仕様どおり NULL 可にする。
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE correction_request_rests MODIFY start_time TIME NULL, MODIFY end_time TIME NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE correction_request_rests MODIFY start_time TIME NOT NULL, MODIFY end_time TIME NOT NULL');
    }
};
