<?php

namespace NINACORE\DatabaseCore\Eloquent;

interface Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \NINACORE\DatabaseCore\Eloquent\Builder  $builder
     * @param  \NINACORE\DatabaseCore\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model);
}
