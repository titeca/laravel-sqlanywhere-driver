<?php

namespace Titeca\SqlAnywhere;

use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;

class ServiceProvider extends IlluminateServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Add database driver
        $this->app->resolving('db', function ($db) {

            // Register the sqlanywhere connection via ODBC.
            $db->extend('odbc:sqlanywhere', function ($config, $name) {

                $config = Arr::prepend($config, $name, 'name');
                $connector = new Connectors\OdbcConnector;

                return new Connections\OdbcConnection(
                    $connector->connect($config),
                    @$config['database'] ?: '', @$config['prefix'] ?: '', $config
                );
            });

            // Register the legacy sqlanywhere connection via the php extension.
            $db->extend('sqlanywhere', function ($config, $name) {

                $config = Arr::prepend($config, $name, 'name');
                $connector = new Connectors\SqlAnywhereConnector;

                return new Connections\SqlAnywhereConnection(
                    $connector->connect($config),
                    @$config['database'] ?: '', @$config['prefix'] ?: '', $config
                );
            });
        });
    }
}
