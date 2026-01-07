<?php

namespace Titeca\SqlAnywhere\Connections;

use Illuminate\Database\Connection;
use PDO;
use Titeca\SqlAnywhere\Grammar;

class OdbcConnection extends Connection
{
    /**
     * The default fetch mode of the connection.
     *
     * @var int
     */
    protected $fetchMode = PDO::FETCH_ASSOC;

    /**
     * Get the default query grammar instance.
     *
     * @return \Illuminate\Database\Query\Grammars\Grammar
     */
    protected function getDefaultQueryGrammar()
    {
        return new Grammar\QueryGrammar($this);
    }

    /**
     * Get the default schema grammar instance.
     *
     * @return \Illuminate\Database\Schema\Grammars\Grammar|null
     */
    protected function getDefaultSchemaGrammar()
    {
        return new Grammar\SchemaGrammar($this);
    }
}
