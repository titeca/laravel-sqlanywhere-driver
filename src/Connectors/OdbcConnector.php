<?php

namespace Titeca\SqlAnywhere\Connectors;

use Illuminate\Database\Connectors\Connector;
use Illuminate\Database\Connectors\ConnectorInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PDO;
use Throwable;
use Titeca\SqlAnywhere\Exceptions;

class OdbcConnector extends Connector implements ConnectorInterface
{
    /**
     * The default PDO connection options.
     *
     * @var array
     */
    protected $options = [
        PDO::ATTR_CASE => PDO::CASE_NATURAL,
        PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY,
        PDO::ATTR_EMULATE_PREPARES => true,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_ORACLE_NULLS => PDO::NULL_NATURAL,
        PDO::ATTR_STRINGIFY_FETCHES => false,
        PDO::ATTR_AUTOCOMMIT => true,
        PDO::ATTR_PERSISTENT => false,
    ];

    /**
     * Establish a database connection.
     */
    public function connect(array $config): PDO
    {
        // Create and return the PDO connection instance.
        return $this->createConnection(

            // Pass the config array.
            config: $config,

            // Build the DSN string.
            dsn: transform($config, function ($config) {

                // Throw exceptions if required configuration parameters are missing.
                throw_if($missing = implode(', ', array_diff(['dsn', 'host', 'port', 'server', 'username', 'password'], array_keys($config))),
                    new Exceptions\ConnectorException("Failed to compile data source name due missing configuration parameters: \"{$missing}\"")
                );

                // Build the DSN string from the configuration parameters.
                return Str::of(Collection::make([
                    'Driver' => "{$config['dsn']}",
                    'CommLinks' => "tcpip(Host={$config['host']};port={$config['port']})",
                    'Server' => $config['server'],
                    'Database' => @$config['database'],
                    'charset' => transform(@$config['charset'], fn ($value) => "{$value}"),
                ])->filter(fn ($value) => $value)->map(fn ($value, $key) => "{$key}={$value}")->implode(';'))->prepend('odbc:')->toString();

            }),

            // Get the connection options.
            options: $this->getOptions($config)
        );
    }

    /**
     * Determine if the given exception was caused by a lost connection.
     */
    protected function causedByLostConnection(Throwable $e): bool
    {
        return Str::contains($e->getMessage(), [
            'Authentication violation',
            'server has gone away',
            'no connection to the server',
            'Lost connection',
            'is dead or not enabled',
            'Error while sending',
            'decryption failed or bad record mac',
            'server closed the connection unexpectedly',
            'SSL connection has been closed unexpectedly',
            'Error writing data to the connection',
            'Resource deadlock avoided',
            'Transaction() on null',
            'child connection forced to terminate due to client_idle_limit',
            'query_wait_timeout',
            'reset by peer',
            'Physical connection is not usable',
            'TCP Provider: Error code 0x68',
            'Name or service not known',
            'Not connected to a database',
        ]);
    }
}
