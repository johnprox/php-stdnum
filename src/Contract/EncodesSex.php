<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

use Stdnum\Semantic\EncodedSex;

/** The scheme's binary sex indication where the branch supports it. */
interface EncodesSex extends SemanticExtractor
{
    public function encodedSex(): ?EncodedSex;
}
