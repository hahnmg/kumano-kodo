<?php

declare(strict_types=1);

namespace TYPO3\CMS\ThemeKumanoKodo\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

// An element renders bare inside a page's group, in the frame columns, or in a container that names its
// parent field (parentField), so the theme itself knows no container extension.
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
