<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Builder;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 */
trait MorphOneOrMany
{
    /** @use \Staudenmeir\EloquentJsonRelations\Relations\Postgres\HasOneOrMany<TRelatedModel, TDeclaringModel> */
    use HasOneOrMany {
        getRelationExistenceQuery as getRelationExistenceQueryParent;
    }

    /**
     * Add the constraints for an internal relationship existence query.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<TRelatedModel> $query
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<TDeclaringModel> $parentQuery
     * @param list<string>|string $columns
     * @return \NINACORE\DatabaseCore\Eloquent\Builder<TRelatedModel>
     */
    public function getRelationExistenceQuery(Builder $query, Builder $parentQuery, $columns = ['*'])
    {
        return $this->getRelationExistenceQueryParent($query, $parentQuery, $columns)
            ->where($this->morphType, $this->morphClass);
    }
}
