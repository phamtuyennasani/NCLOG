<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Builder;
use NINACORE\DatabaseCore\Eloquent\Relations\BelongsTo as Base;

/**
 * @template TRelatedModel of \NINACORE\DatabaseCore\Eloquent\Model
 * @template TDeclaringModel of \NINACORE\DatabaseCore\Eloquent\Model
 *
 * @extends \NINACORE\DatabaseCore\Eloquent\Relations\BelongsTo<TRelatedModel, TDeclaringModel>
 */
class BelongsTo extends Base
{
    use IsPostgresRelation;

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
        if ($parentQuery->getQuery()->from == $query->getQuery()->from) {
            return $this->getRelationExistenceQueryForSelfRelation($query, $parentQuery, $columns);
        }

        $first = $this->jsonColumn($query, $this->related, $this->getQualifiedForeignKeyName(), $this->ownerKey);

        $query->select($columns)->whereColumn(
            $first,
            '=',
            $query->qualifyColumn($this->ownerKey)
        );

        return $query;
    }

    /**
     * Add the constraints for a relationship query on the same table.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<TRelatedModel> $query
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<TDeclaringModel> $parentQuery
     * @param list<string>|string $columns
     * @return \NINACORE\DatabaseCore\Eloquent\Builder<TRelatedModel>
     */
    public function getRelationExistenceQueryForSelfRelation(Builder $query, Builder $parentQuery, $columns = ['*'])
    {
        $query->select($columns)->from(
            $query->getModel()->getTable().' as '.$hash = $this->getRelationCountHash()
        );

        $query->getModel()->setTable($hash);

        $first = $this->jsonColumn($query, $this->related, $this->getQualifiedForeignKeyName(), $this->ownerKey);

        $query->whereColumn(
            $first,
            $hash.'.'.$this->ownerKey
        );

        return $query;
    }
}
