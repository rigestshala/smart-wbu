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
        DB::listen(function (QueryExecuted $query) {
            if ($query->connectionName === 'vps') return;

            $handler = new OldBisTransferHandlerService($query);
            $handler->run();
        });
    }
}
