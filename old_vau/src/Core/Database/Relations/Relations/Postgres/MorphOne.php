<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Relations\MorphOne as Base;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 *
 * @extends \NINACORE\DatabaseCore\Eloquent\Relations\MorphOne<TRelatedModel, TDeclaringModel>
 */
class MorphOne extends Base
{
    /** @use \Staudenmeir\EloquentJsonRelations\Relations\Postgres\MorphOneOrMany<TRelatedModel, TDeclaringModel> */
    use MorphOneOrMany;
}
