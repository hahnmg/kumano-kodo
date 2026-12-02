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

namespace TYPO3\CMS\ThemeKumanoKodo\Tests\Functional\Rendering;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Configuration\SiteWriter;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class SectionsRenderingTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['rte_ckeditor'];

    protected array $testExtensionsToLoad = ['typo3/theme-kumano-kodo'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCsvDataSet(__DIR__ . '/../Fixtures/Sections.csv');
        $this->get(SiteWriter::class)->write('kumano', [
            'rootPageId' => 1,
            'base' => 'https://kumano.example/',
            'dependencies' => ['typo3/theme-kumano-kodo'],
            'languages' => [['languageId' => 0, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/']],
        ]);
    }

    /** @return list<string> the page's sections, each up to its end */
    private function sections(string $path = '/'): array
    {
        $content = (string)$this->executeFrontendSubRequest(new InternalRequest('https://kumano.example' . $path))->getBody();
        preg_match_all('#<section class="section .*?</section>#s', $content, $matches);
        return $matches[0];
    }

    #[Test]
    public function joinedElementsShareTheSectionOfTheirHeading(): void
    {
        $sections = array_values(array_filter($this->sections(), fn(string $s): bool => str_contains($s, 'Group heading')));
        self::assertCount(1, $sections);
        self::assertStringContainsString('section-sunk', $sections[0]);
        self::assertMatchesRegularExpression('#Group heading.*Joined text.*Another joined text#s', $sections[0]);
        self::assertSame(1, substr_count($sections[0], '<section'), 'Grouped elements render bare.');
    }

    #[Test]
    public function anElementThatDoesNotJoinIsASectionOfItsOwn(): void
    {
        $alone = array_values(array_filter($this->sections(), fn(string $s): bool => str_contains($s, 'Alone')));
        self::assertCount(1, $alone);
        self::assertStringNotContainsString('Group heading', $alone[0]);
    }

    #[Test]
    public function contentAndSidebarShareARowAboveTheMainColumn(): void
    {
        $sections = $this->sections('/day');
        $row = array_values(array_filter($sections, fn(string $s): bool => str_contains($s, 'Main text')));
        self::assertCount(1, $row);
        self::assertMatchesRegularExpression('#class="split split-content-sidebar.*Main text.*Side text#s', $row[0]);
        self::assertSame(1, substr_count($row[0], '<section'), 'Elements of the row render bare.');
        self::assertStringNotContainsString('Below', $row[0]);
    }
}
