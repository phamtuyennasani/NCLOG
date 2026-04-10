<?php

namespace NINACORE\DatabaseCore\Events;

class StatementPrepared
{
    /**
     * The database connection instance.
     *
     * @var \NINACORE\DatabaseCore\Connection
     */
    public $connection;

    /**
     * The PDO statement.
     *
     * @var \PDOStatement
     */
    public $statement;

    /**
     * Create a new event instance.
     *
     * @param  \NINACORE\DatabaseCore\Connection  $connection
     * @param  \PDOStatement  $statement
     * @return void
     */
    public function __construct($connection, $statement)
    {
        $this->statement = $statement;
        $this->connection = $connection;
    }
}
