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

use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3\CMS\Core\Page\ContentAreaCollection;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

// Sections without container elements: an element that continues the section above joins it. Two areas of a page
// layout side by side (rows) render their elements bare in one row.
/** @internal */
final class SectionsProcessor implements DataProcessorInterface
{
    /** @var array<int, true> uids of the elements a group or row renders, which therefore render bare */
    private array $grouped = [];

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $areas = $processedData['content'] ?? null;
        $this->grouped = [];
        $sections = [];
        $rows = [];
        if ($areas instanceof ContentAreaCollection) {
            foreach ($processorConfiguration['rows.'] ?? [] as $first => $row) {
                $first = rtrim((string)$first, '.');
                $second = (string)($row['second'] ?? '');
                $records = [
                    'first' => $areas->has($first) ? $areas->get($first)->getRecords() : [],
                    'second' => $second !== '' && $areas->has($second) ? $areas->get($second)->getRecords() : [],
                ];
                if ($records['second'] === [] && ($records['first'] === [] || (bool)($row['onlyWithSecond'] ?? false))) {
                    continue;
                }
                foreach ([...$records['first'], ...$records['second']] as $record) {
                    $this->grouped[$record->getRawRecord()->getUid()] = true;
                }
                $rows[$first] = $records;
            }
            foreach (array_map(trim(...), explode(',', (string)($processorConfiguration['areas'] ?? 'main'))) as $identifier) {
                if ($identifier !== '' && !isset($rows[$identifier]) && $areas->has($identifier)) {
                    $sections[$identifier] = array_map($this->block(...), $this->groups($areas->get($identifier)->getRecords()));
                }
            }
        }
        $processedData['sections'] = $sections;
        $processedData['rows'] = $rows;
        return $processedData;
    }

    public function isGrouped(int $uid): bool
    {
        return isset($this->grouped[$uid]);
    }

    /**
     * @param list<RecordInterface> $records
     * @return list<list<RecordInterface>>
     */
    private function groups(array $records): array
    {
        $groups = [];
        foreach ($records as $record) {
            $raw = $record->getRawRecord();
            if ($groups !== [] && $raw->has('tx_themekumanokodo_join') && (bool)$raw->get('tx_themekumanokodo_join')) {
                $groups[array_key_last($groups)][] = $record;
            } else {
                $groups[] = [$record];
            }
        }
        return $groups;
    }

    /** @param list<RecordInterface> $members */
    private function block(array $members): array
    {
        $lead = $members[0];
        if (count($members) === 1) {
            return ['record' => $lead];
        }
        $heading = $lead->getRecordType() === 'header' ? array_shift($members) : null;
        foreach ($members as $record) {
            $this->grouped[$record->getRawRecord()->getUid()] = true;
        }
        return ['group' => [
            'lead' => $lead->getRawRecord()->toArray(),
            'heading' => $heading,
            'headingData' => $heading?->getRawRecord()->toArray() ?? [],
            'records' => $members,
        ]];
    }
}
