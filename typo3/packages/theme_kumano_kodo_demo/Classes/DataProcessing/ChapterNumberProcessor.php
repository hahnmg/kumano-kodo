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

namespace TYPO3\CMS\ThemeKumanoKodoDemo\DataProcessing;

use Doctrine\DBAL\ArrayParameterType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

// A chapter's numeral is its place among the chapters of its column, so editors never renumber by hand.
/** @internal */
final class ChapterNumberProcessor implements DataProcessorInterface
{
    public function __construct(private readonly ConnectionPool $connectionPool) {}

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $row = $cObj->data;
        // A connected translation counts with its default record; a free one among the chapters of its language.
        $sorting = (int)($row['sorting'] ?? 0);
        $language = (int)($row['sys_language_uid'] ?? 0);
        if ((int)($row['l18n_parent'] ?? 0) > 0) {
            $language = 0;
            $sorting = (int)$this->connectionPool->getConnectionForTable('tt_content')
                ->select(['sorting'], 'tt_content', ['uid' => (int)$row['l18n_parent']])->fetchOne();
        }
        $query = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $query->setRestrictions(new FrontendRestrictionContainer());
        $before = (int)$query->count('uid')->from('tt_content')->where(
            $query->expr()->eq('pid', $query->createNamedParameter((int)$row['pid'])),
            $query->expr()->eq('colPos', $query->createNamedParameter((int)$row['colPos'])),
            $query->expr()->eq('CType', $query->createNamedParameter('kumano_chapter')),
            $query->expr()->in('sys_language_uid', $query->createNamedParameter([max($language, 0), -1], ArrayParameterType::INTEGER)),
            $query->expr()->lt('sorting', $query->createNamedParameter($sorting)),
        )->executeQuery()->fetchOne();
        $processedData[$processorConfiguration['as'] ?? 'number'] = $before + 1;
        return $processedData;
    }
}
