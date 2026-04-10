<?php

namespace NINACORE\DatabaseCore\Relations\IdeHelper;

use Barryvdh\LaravelIdeHelper\Console\ModelsCommand;
use Barryvdh\LaravelIdeHelper\Contracts\ModelHookInterface;
use NINACORE\DatabaseCore\Eloquent\Collection;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\DatabaseCore\Eloquent\Relations\Relation;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;
use NINACORE\DatabaseCore\Relations\HasJsonRelationships;
use NINACORE\DatabaseCore\Relations\Relations\BelongsToJson;
use NINACORE\DatabaseCore\Relations\Relations\HasManyJson;
use Throwable;

class JsonRelationsHook implements ModelHookInterface
{
    public function run(ModelsCommand $command, Model $model): void
    {
        $traits = class_uses_recursive($model);
        if (!in_array(HasJsonRelationships::class, $traits)) {
            return;
        }
        $methods = (new ReflectionClass($model))->getMethods(ReflectionMethod::IS_PUBLIC);

        foreach ($methods as $method) {
            if ($method->isAbstract() || $method->isStatic() || !$method->isPublic()
                || $method->getNumberOfParameters() > 0 || $method->getDeclaringClass()->getName() === Model::class) {
                continue;
            }

            try {
                $relationship = $method->invoke($model);
            } catch (Throwable) {
                continue;
            }

            if ($relationship instanceof BelongsToJson || $relationship instanceof HasManyJson) {
                $this->addRelationship($command, $method, $relationship);
            }
        }
    }

    /**
     * @param \NINACORE\DatabaseCore\Eloquent\Relations\Relation<*, *, *> $relationship
     */
    protected function addRelationship(ModelsCommand $command, ReflectionMethod $method, Relation $relationship): void
    {
        $type = '\\' . Collection::class . '|\\' . $relationship->getRelated()::class . '[]';

        $command->setProperty(
            $method->getName(),
            $type,
            true,
            false
        );

        $command->setProperty(
            Str::snake($method->getName()) . '_count',
            'int',
            true,
            false,
            null,
            true
        );
    }
}
