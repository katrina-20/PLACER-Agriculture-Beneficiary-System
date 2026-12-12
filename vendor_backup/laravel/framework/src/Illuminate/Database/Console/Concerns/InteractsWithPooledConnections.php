<?php

namespace Illuminate\Database\Console\Concerns;

use Illuminate\Database\Connection;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Support\Str;

trait InteractsWithPooledConnections
{
    /**
     * Resolve a database connection, preferring the direct variant when configured.
     *
     * @param  ConnectionResolverInterface  $connections
     * @param  string|null  $database
     * @return Connection
     */
    protected function resolveDirectConnectionIfPossible($connections, $database)
    {
        $name = $database ?: $connections->getDefaultConnection();

        $connection = $connections->connection($name);

        return $connection->hasDirectConnection() && ! Str::endsWith($name, ['::read', '::write', '::direct'])
            ? $connections->connection($name.'::direct')
            : $connection;
    }
}
