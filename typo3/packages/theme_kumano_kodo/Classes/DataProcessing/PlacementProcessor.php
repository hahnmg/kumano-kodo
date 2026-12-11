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

namespace TYPO3\CMS\ThemeKumanoKodo\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

// An element renders bare inside a page's group, in the frame columns, or in a container that names its
// parent field (parentField), so the theme itself knows no container extension.
/** @internal */
final readonly class PlacementProcessor implements DataProcessorInterface
{
    public function __construct(private SectionsProcessor $sections) {}

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $row = $cObj->data;
        $parentField = (string)($processorConfiguration['parentField'] ?? '');
        $processedData[$processorConfiguration['as'] ?? 'nested'] = (int)($row['colPos'] ?? 0) >= 20
            || $this->sections->isGrouped((int)($row['uid'] ?? 0))
            || ($parentField !== '' && (int)($row[$parentField] ?? 0) > 0);
        return $processedData;
    }
}
