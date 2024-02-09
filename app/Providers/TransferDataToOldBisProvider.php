<?php

namespace App\Providers;

use App\Services\OldBisTransferHandlerService;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class TransferDataToOldBisProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // return;
        // if($_SESSION['seeding'] ?? false) return;
        
        DB::listen(function (QueryExecuted $query) {
            if(config('connectorIsRunning', false)) return;

            if($query->connectionName === 'vps'){
               \Log::build([
                    'driver' => 'single',
                    'path' => storage_path('logs/inverted.log'),
                  ])->info($query->sql . ' ' . json_encode($query->bindings));         
                  
                return;
            }
            else {
                if(\Str::of($query->sql)->startsWith('select') || \Str::of($query->sql)->startsWith('SELECT') ){
                    //
                }
                else {
                    // if(collect($query->bindings)->contains('xyz')) dd($query);
                    \Log::build([
                        'driver' => 'single',
                        'path' => storage_path('logs/normal.log'),
                      ])->info($query->sql . ' ' . json_encode($query->bindings)) ;               
                }
            }

            // \Log::info(json_encode([$query->connectionName, $query->sql, $query->bindings]));
            // if ($query->connectionName === 'vps') return;

            $handler = new OldBisTransferHandlerService($query);
            $handler->run();
        });
    }
}
