<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class QueueNumberGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            $today = Carbon::today()->toDateString();

            DB::table('daily_queue_counters')->insertOrIgnore([
                'queue_date' => $today,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $counter = DB::table('daily_queue_counters')
                ->where('queue_date', $today)
                ->lockForUpdate()
                ->first();

            $nextNumber = $counter->last_number + 1;

            DB::table('daily_queue_counters')
                ->where('queue_date', $today)
                ->update([
                    'last_number' => $nextNumber,
                    'updated_at' => now(),
                ]);

            return 'A' . Carbon::today()->format('Ymd') . '-' .
                str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        });
    }
}
