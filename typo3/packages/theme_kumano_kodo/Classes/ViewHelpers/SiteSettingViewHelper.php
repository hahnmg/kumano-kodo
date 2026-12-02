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

namespace TYPO3\CMS\ThemeKumanoKodo\ViewHelpers;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

// A site setting where the page's settings do not reach, as in a component deep inside a content element.
final class SiteSettingViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('name', 'string', 'The setting, for example kumanoKodo.privacy.page', true);
    }

    public function render(): mixed
    {
        $site = $this->renderingContext->getAttribute(ServerRequestInterface::class)->getAttribute('site');
        return $site instanceof Site ? $site->getSettings()->get($this->arguments['name']) : null;
    }
}
