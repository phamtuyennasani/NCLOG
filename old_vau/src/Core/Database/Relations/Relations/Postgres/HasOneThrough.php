<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Relations\HasOneThrough as Base;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TIntermediateModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 *
 * @extends \NINACORE\DatabaseCore\Eloquent\Relations\HasOneThrough<TRelatedModel, TIntermediateModel, TDeclaringModel>
 */
class HasOneThrough extends Base
{
    /** @use \Staudenmeir\EloquentJsonRelations\Relations\Postgres\HasOneOrManyThrough<TRelatedModel, TIntermediateModel, TDeclaringModel> */
    use HasOneOrManyThrough;
}
