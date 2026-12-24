<?php

declare(strict_types=1);

namespace Foxws\Essentials\Configurables;

use Foxws\Essentials\Contracts\Configurable;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\MissingAttributeException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\LazyLoadingViolationException;

final readonly class ModelShouldBeStrict implements Configurable
{
    public function enabled(): bool
    {
        return true;
    }

    public function configure(): void
    {
        Model::shouldBeStrict();

        if (app()->isProduction()) {
            $this->reportViolations();
        }
    }

    /**
     * Report violations instead of throwing them, so a missed one doesn't break the page for visitors.
     */
    private function reportViolations(): void
    {
        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation, LazyLoadingViolationException $exception): void {
            // Eloquent only skips these models itself when it throws.
            if ($model->exists && ! $model->wasRecentlyCreated) {
                report($exception);
            }
        });

        Model::handleDiscardedAttributeViolationUsing(function (Model $model, array $keys, MassAssignmentException $exception): void {
            report($exception);
        });

        Model::handleMissingAttributeViolationUsing(function (Model $model, string $key, MissingAttributeException $exception): void {
            report($exception);
        });
    }
}
