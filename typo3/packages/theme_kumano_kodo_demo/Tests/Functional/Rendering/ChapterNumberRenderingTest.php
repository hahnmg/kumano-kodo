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

namespace TYPO3\CMS\ThemeKumanoKodoDemo\Tests\Functional\Rendering;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Configuration\SiteWriter;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class ChapterNumberRenderingTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['impexp', 'form'];

    protected array $testExtensionsToLoad = ['typo3/theme-kumano-kodo', 'typo3/theme-kumano-kodo-demo'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCsvDataSet(__DIR__ . '/../Fixtures/Chapters.csv');
        $this->get(SiteWriter::class)->write('kumano', [
            'rootPageId' => 1,
            'base' => 'https://kumano.example/',
            'dependencies' => ['typo3/theme-kumano-kodo-demo'],
            'languages' => [
                ['languageId' => 0, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/'],
                ['languageId' => 1, 'title' => 'Deutsch', 'locale' => 'de_DE.UTF-8', 'base' => '/de/', 'languageMode' => 'overlays', 'fallbacks' => ''],
                ['languageId' => 2, 'title' => 'Français', 'locale' => 'fr_FR.UTF-8', 'base' => '/fr/', 'languageMode' => 'free'],
            ],
        ]);
    }

    /**
     * @return list<string>
     */
    private function numbers(string $path): array
    {
        $body = (string)$this->executeFrontendSubRequest(new InternalRequest('https://kumano.example' . $path))->getBody();
        preg_match_all('#<p class="chapter-number[^"]*"[^>]*>\s*(\d+)\s*</p>#', $body, $matches);
        return $matches[1];
    }

    #[Test]
    public function chaptersAreNumberedInTheirOrder(): void
    {
        self::assertSame(['1', '2'], $this->numbers('/'));
    }

    #[Test]
    public function aConnectedTranslationKeepsTheNumberOfItsDefaultRecord(): void
    {
        self::assertSame(['1', '2'], $this->numbers('/de/'));
    }

    #[Test]
    public function aFreeTranslationIsNumberedAmongTheChaptersOfItsLanguage(): void
    {
        self::assertSame(['1'], $this->numbers('/fr/'));
    }
}
