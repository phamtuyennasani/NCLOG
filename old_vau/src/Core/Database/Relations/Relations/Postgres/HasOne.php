<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Relations\HasOne as Base;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 *
 * @extends \NINACORE\DatabaseCore\Eloquent\Relations\HasOne<TRelatedModel, TDeclaringModel>
 */
class HasOne extends Base
{
    /** @use \NINACORE\DatabaseCore\Relations\Relations\Postgres\HasOneOrMany<TRelatedModel, TDeclaringModel> */
    use HasOneOrMany;
}
