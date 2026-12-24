<?php

declare(strict_types=1);

use Foxws\Essentials\Configurables\ModelShouldBeStrict;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\MissingAttributeException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Support\Facades\Exceptions;

afterEach(function () {
    Model::handleLazyLoadingViolationUsing(null);
    Model::handleDiscardedAttributeViolationUsing(null);
    Model::handleMissingAttributeViolationUsing(null);
});

function strictModel(): Model
{
    $model = new class extends Model
    {
        protected $table = 'strict_models';

        protected $fillable = ['name'];

        public function parent(): BelongsTo
        {
            return $this->belongsTo(self::class);
        }
    };

    // Eloquent only prevents lazy loading on models that were retrieved together with others.
    $retrieved = $model->newInstance([], true)->setRawAttributes(['id' => 1, 'parent_id' => null], true);
    $retrieved->preventsLazyLoading = true;

    return $retrieved;
}

dataset('violations', [
    'missing attribute' => [fn (Model $model) => $model->getAttribute('missing'), MissingAttributeException::class],
    'discarded attribute' => [fn (Model $model) => $model->fill(['role' => 'admin']), MassAssignmentException::class],
    'lazy loading' => [fn (Model $model) => $model->getAttribute('parent'), LazyLoadingViolationException::class],
]);

it('throws violations outside production', function (Closure $violate, string $exception) {
    (new ModelShouldBeStrict)->configure();

    expect(fn () => $violate(strictModel()))->toThrow($exception);
})->with('violations');

it('reports violations in production instead of throwing them', function (Closure $violate, string $exception) {
    Exceptions::fake();
    app()->detectEnvironment(fn (): string => 'production');

    (new ModelShouldBeStrict)->configure();
    $violate(strictModel());

    Exceptions::assertReported($exception);
})->with('violations');

it('does not report lazy loading on a model that was just created', function () {
    Exceptions::fake();
    app()->detectEnvironment(fn (): string => 'production');

    (new ModelShouldBeStrict)->configure();

    $model = strictModel();
    $model->wasRecentlyCreated = true;
    $model->getAttribute('parent');

    Exceptions::assertNothingReported();
});
