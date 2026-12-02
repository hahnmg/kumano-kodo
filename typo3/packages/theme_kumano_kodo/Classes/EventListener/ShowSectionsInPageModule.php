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

use TYPO3\CMS\Backend\View\Event\AfterPageContentPreviewRenderedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Localization\LanguageService;

// A section exists only in the elements' fields, so the page module names it on every element that joins one.
#[AsEventListener]
final readonly class ShowSectionsInPageModule
{
    private const LABELS = 'LLL:EXT:theme_kumano_kodo/Resources/Private/Language/backend_fields.xlf:';

    public function __invoke(AfterPageContentPreviewRenderedEvent $event): void
    {
        $raw = $event->getRecord()->getRawRecord();
        if ($event->getTable() !== 'tt_content' || (int)($raw->get('colPos') ?? 0) >= 20) {
            return;
        }
        if (!$raw->has('tx_themekumanokodo_join') || !(bool)$raw->get('tx_themekumanokodo_join')) {
            return;
        }
        $badge = htmlspecialchars((string)$this->getLanguageService()->sL(self::LABELS . 'tt_content.tx_themekumanokodo_join'));
        $event->setPreviewContent('<ul class="badge-list mb-2"><li><span class="badge badge-default">' . $badge . '</span></li></ul>' . $event->getPreviewContent());
    }

    private function getLanguageService(): LanguageService
    {
        return $GLOBALS['LANG'];
    }
}
