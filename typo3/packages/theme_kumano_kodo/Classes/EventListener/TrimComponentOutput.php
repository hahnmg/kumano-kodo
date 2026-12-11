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

namespace TYPO3\CMS\ThemeKumanoKodo\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Fluid\Event\RenderComponentEvent;
use TYPO3Fluid\Fluid\Core\Component\ComponentRenderer;

// Components are written one tag per line; the line breaks around a component would render as spaces beside
// an inline one, such as an icon in a link. Trimming them keeps the templates readable and the output exact.
/** @internal */
#[AsEventListener]
final readonly class TrimComponentOutput
{
    // The theme's collection and the demo's, which builds on it.
    private const NAMESPACE_PREFIX = 'TYPO3\\CMS\\ThemeKumanoKodo';

    public function __invoke(RenderComponentEvent $event): void
    {
        $collection = $event->getComponentCollection();
        if (!method_exists($collection, 'getNamespace') || !str_starts_with($collection->getNamespace(), self::NAMESPACE_PREFIX)) {
            return;
        }
        $event->setRenderedComponent(trim(new ComponentRenderer($collection)->renderComponent(
            $event->getViewHelperName(),
            $event->getArguments(),
            $event->getSlots(),
            $event->getParentRenderingContext(),
        )));
    }
}
