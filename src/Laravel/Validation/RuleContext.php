<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Validation;

use Illuminate\Validation\Validator;
use WeakReference;

/**
 * @internal Laravel calls setValidator() immediately before validate(). Keep
 * only a one-use weak reference so a reusable rule cannot retain a request.
 */
final class RuleContext
{
    /** @var WeakReference<Validator>|null */
    private ?WeakReference $current = null;

    public function attach(#[\SensitiveParameter] Validator $validator): void
    {
        $this->current = WeakReference::create($validator);
    }

    public function take(): ?Validator
    {
        $validator = $this->current?->get();
        $this->current = null;

        return $validator;
    }
}
