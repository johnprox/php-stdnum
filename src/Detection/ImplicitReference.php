<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Detection;

use DateTimeImmutable;

/**
 * The scan's shared clock can check admission without supplying a caller's date bound.
 *
 * @internal
 */
final class ImplicitReference extends DateTimeImmutable
{
}
