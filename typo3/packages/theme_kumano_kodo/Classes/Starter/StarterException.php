<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

namespace TYPO3\CMS\ThemeKumanoKodo\Starter;

// Carries a label of module.xlf and its arguments, so the backend module and the command say the same.
final class StarterException extends \RuntimeException
{
    /** @param list<string> $arguments */
    public function __construct(public readonly string $label, public readonly array $arguments = [], ?\Throwable $previous = null)
    {
        parent::__construct($label, 0, $previous);
    }
}
