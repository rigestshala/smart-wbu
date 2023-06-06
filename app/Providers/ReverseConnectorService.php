<?php

namespace App\Providers;

use App\Services\QueryParserService;
use Illuminate\Support\ServiceProvider;

class ReverseConnectorService extends ServiceProvider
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
        \DB::listen(function($query) {
            $sql = $query->sql;
            $bindings = $query->bindings;
            $executionTime = $query->time;

            $parsedQuery = new QueryParserService($query->sql, $query->bindings);
            if($parsedQuery->type == 'select') return;


            dd($parsedQuery);
        });
    }
}
