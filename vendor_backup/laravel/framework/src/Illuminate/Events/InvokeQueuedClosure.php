<?php

namespace Illuminate\Events;

use Illuminate\Support\Collection;
use Laravel\SerializableClosure\SerializableClosure;

class InvokeQueuedClosure
{
    /**
     * Handle the event.
     *
     * @param  SerializableClosure  $closure
     * @return void
     */
    public function handle($closure, array $arguments)
    {
        call_user_func($closure->getClosure(), ...$arguments);
    }

    /**
     * Handle a job failure.
     *
     * @param  SerializableClosure  $closure
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed($closure, array $arguments, array $catchCallbacks, $exception)
    {
        $arguments[] = $exception;

        (new Collection($catchCallbacks))->each->__invoke(...$arguments);
    }
}
