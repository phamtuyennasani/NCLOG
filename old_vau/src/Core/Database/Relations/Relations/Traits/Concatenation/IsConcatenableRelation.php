<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Traits\Concatenation;

use NINACORE\DatabaseCore\Eloquent\Builder;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 */
trait IsConcatenableRelation
{
    /**
     * Set the constraints for an eager load of the deep relation.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<TRelatedModel> $query
     * @param list<TDeclaringModel> $models
     * @return void
     */
    public function addEagerConstraintsToDeepRelationship(Builder $query, array $models): void
    {
        $this->addEagerConstraints($models);

        $this->mergeWhereConstraints($query, $this->query);
    }

    /**
     * Merge the where constraints from another query to the current query.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<*> $query
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<*> $from
     * @return \NINACORE\DatabaseCore\Eloquent\Builder<*>
     */
    public function mergeWhereConstraints(Builder $query, Builder $from): Builder
    {
        /** @var array<int, mixed> $whereBindings */
        $whereBindings = $from->getQuery()->getRawBindings()['where'] ?? [];

        $wheres = $from->getQuery()->wheres;

        $query->withoutGlobalScopes(
            $from->removedScopes()
        )->mergeWheres($wheres, $whereBindings);

        return $query;
    }
}
