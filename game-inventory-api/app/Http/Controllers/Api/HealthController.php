<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    public function __invoke()
    {
        $dbOk = false;
        $redisOk = false;

        try {
            $db = DB::select('select 1 as ok');
            $dbOk = isset($db[0]->ok) && $db[0]->ok == 1;
        } catch (\Throwable $e) {
            //
        }

        try {
            $redisOk = Redis::ping();
        } catch (\Throwable $e) {
            //
        }

        return response()->json([
            'status' => ($dbOk && $redisOk) ? 'ok' : 'degraded',
            'db' => $dbOk,
            'redis' => $redisOk,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
