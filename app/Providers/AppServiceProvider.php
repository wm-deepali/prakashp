<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\SlowQueryLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Paginator::useBootstrap();
        
         DB::listen(function ($query) {
            $threshold = 300; // ms

            if ($query->time >= $threshold) {

                // File me bhi rakhna hai backup ke liye (optional but recommended)
                Log::channel('slow_queries')->warning('Slow Query Detected', [
                    'site'     => 'raceias.com',
                    'sql'      => $query->sql,
                    'time_ms'  => $query->time,
                    'url'      => request()->fullUrl(),
                ]);

                // Table me store karna
                try {
                    SlowQueryLog::create([
                        'site'       => 'raceias.com',
                        'sql'        => $query->sql,
                        'bindings'   => json_encode($query->bindings),
                        'time_ms'    => $query->time,
                        'url'        => request()->fullUrl(),
                        'method'     => request()->method(),
                        'route_name' => optional(request()->route())->getName(),
                        'ip'         => request()->ip(),
                        'logged_at'  => now(),
                    ]);
                } catch (\Throwable $e) {
                    // Agar DB pehle se hi struggle kar rahi hai to logging khud crash na kare
                    Log::channel('slow_queries')->error('Failed to store slow query log: ' . $e->getMessage());
                }
            }
        });
    }
}
