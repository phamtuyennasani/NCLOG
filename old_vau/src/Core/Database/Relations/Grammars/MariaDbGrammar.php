<?php

namespace NINACORE\DatabaseCore\Relations\Grammars;

use NINACORE\DatabaseCore\ConnectionInterface;
use NINACORE\DatabaseCore\Query\Grammars\MariaDbGrammar as Base;
use NINACORE\DatabaseCore\Relations\Grammars\Traits\CompilesMySqlJsonQueries;

class MariaDbGrammar extends Base implements JsonGrammar
{
    use CompilesMySqlJsonQueries;

    /**
     * Determine whether the database supports the "member of" operator.
     *
     * @param \NINACORE\DatabaseCore\ConnectionInterface $connection
     * @return bool
     */
    public function supportsMemberOf(ConnectionInterface $connection): bool
    {
        return false;
    }
}
