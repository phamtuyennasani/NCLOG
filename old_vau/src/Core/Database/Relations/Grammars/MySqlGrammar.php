<?php

namespace NINACORE\DatabaseCore\Relations\Grammars;

use NINACORE\DatabaseCore\Query\Grammars\MySqlGrammar as Base;
use NINACORE\DatabaseCore\Relations\Grammars\Traits\CompilesMySqlJsonQueries;

class MySqlGrammar extends Base implements JsonGrammar
{
    use CompilesMySqlJsonQueries;
}
