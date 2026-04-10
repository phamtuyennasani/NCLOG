<?php

namespace NINACORE\DatabaseCore\Relations\Relations\Postgres;

use NINACORE\DatabaseCore\Eloquent\Builder;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\DatabaseCore\Query\Expression;
use NINACORE\DatabaseCore\Relations\Casts\Uuid;

trait IsPostgresRelation
{
    /**
     * Get the wrapped and cast JSON column.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Builder<*> $query
     * @param \NINACORE\DatabaseCore\Eloquent\Model $model
     * @param string $column
     * @param string $key
     * @return \NINACORE\DatabaseCore\Query\Expression<*>
     */
    protected function jsonColumn(Builder $query, Model $model, $column, $key)
    {
        $sql = $query->getQuery()->getGrammar()->wrap($column);

        if ($model->getKeyName() === $key && in_array($model->getKeyType(), ['int', 'integer'])) {
            $sql = '('.$sql.')::bigint';
        }

        if ($model->hasCast($key) && $model->getCasts()[$key] === Uuid::class) {
            $sql = '('.$sql.')::uuid';
        }

        return new Expression($sql);
    }

    /**
     * Get the name of the "where in" method for eager loading.
     *
     * @param \NINACORE\DatabaseCore\Eloquent\Model $model
     * @param string $key
     * @return string
     */
    protected function whereInMethod(Model $model, $key)
    {
        return 'whereIn';
    }
}
