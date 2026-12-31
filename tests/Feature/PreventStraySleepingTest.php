<?php

declare(strict_types=1);

use Foxws\Essentials\Configurables\PreventStraySleeping;
use Foxws\Essentials\Essentials;
use Illuminate\Support\Sleep;

beforeEach(function () {
    Sleep::fake(false);

    config(['essentials.configurables' => [PreventStraySleeping::class]]);

    (new Essentials(app()))->configure();
});

it('throws when code sleeps without being faked', function () {
    Sleep::for(1)->millisecond();
})->throws(RuntimeException::class, 'without faking');

it('lets a test fake its own sleeps', function () {
    Sleep::fake();

    Sleep::for(1)->minute();

    Sleep::assertSleptTimes(1);
});
