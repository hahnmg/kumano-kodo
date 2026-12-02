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

namespace TYPO3\CMS\ThemeKumanoKodoStarter\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Configuration\SiteConfiguration;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Package\PackageManager;
use TYPO3\CMS\Core\Package\PackageSetup;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

// The starter as extension:setup installs it: the core imports Initialisation/ as a site of its own.
final class StarterImportTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['impexp', 'form', 'rte_ckeditor'];

    protected array $testExtensionsToLoad = ['typo3/theme-kumano-kodo', 'typo3/theme-kumano-kodo-starter'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCsvDataSet(__DIR__ . '/Fixtures/be_users.csv');
        $GLOBALS['BE_USER'] = $this->setUpBackendUser(1);
        // As extension:setup: the import's reference index reads the backend language.
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->create('en');
        $package = $this->get(PackageManager::class)->getPackage('theme_kumano_kodo_starter');
        $this->get(PackageSetup::class)->setup(['theme_kumano_kodo_starter' => $package]);
    }

    #[Test]
    public function fivePagesBelowTheImportedRoot(): void
    {
        $site = $this->get(SiteConfiguration::class)->load('kumano-kodo-starter');
        $connection = $this->get(ConnectionPool::class)->getConnectionForTable('pages');
        $root = $connection->select(['title'], 'pages', ['uid' => (int)$site['rootPageId']])->fetchOne();
        self::assertSame('Home', $root);
        self::assertSame(4, $connection->count('uid', 'pages', ['pid' => (int)$site['rootPageId'], 'sys_language_uid' => 0]));
    }

    #[Test]
    public function importedSiteRenders(): void
    {
        // The starter's base variant answers below the DDEV host inside DDEV, on "/" elsewhere.
        $base = (string)$this->get(SiteFinder::class)->getSiteByIdentifier('kumano-kodo-starter')->getBase();
        $base = str_contains($base, '://') ? $base : 'http://localhost' . $base;
        $response = $this->executeFrontendSubRequest(new InternalRequest(rtrim($base, '/') . '/'));
        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('<h1', (string)$response->getBody());
    }
}
