<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

/**
 * Marks identifiers with explicitly accessible, type-specific fields.
 *
 * The available methods and return types depend on the identifier. For shared
 * personal fields, check EncodesBirthDate or EncodesSex. A supported field
 * can still be unavailable on a particular layout.
 */
interface SemanticExtractor
{
}
