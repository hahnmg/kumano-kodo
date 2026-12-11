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

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;
use TYPO3\CMS\ThemeKumanoKodo\Theme\SiteLogo;
use TYPO3\CMS\ThemeKumanoKodo\Theme\ThemePresets;

// Theme site settings become custom properties over the chosen theme; empty ones keep the theme's value.
/** @internal */
final class ThemeProcessor implements DataProcessorInterface
{
    private const ROLES = ['paper', 'surface', 'sunk', 'ink', 'muted', 'line', 'hair', 'secondary', 'accent'];
    private const TEXT_STYLES = ['caption', 'small', 'button', 'body', 'lead'];
    private const SPACE_STEPS = [4, 5, 6, 8, 9, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 36, 40, 44, 56, 64, 96, 128];

    public function __construct(
        private readonly ThemePresets $presets,
        private readonly SiteLogo $logo,
        private readonly SystemResourceFactory $resources,
        private readonly ConnectionPool $connectionPool,
        private readonly SiteFinder $siteFinder,
    ) {}

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        if (isset($processorConfiguration['if.']) && !$cObj->checkIf($processorConfiguration['if.'])) {
            return $processedData;
        }
        $site = $cObj->getRequest()->getAttribute('site');
        if (!$site instanceof Site) {
            return $processedData;
        }
        $settings = $site->getSettings();
        $setting = static fn(string $key): string => trim((string)$settings->get('kumanoKodo.' . $key, ''));
        $theme = $this->presets->theme($setting('theme'));

        $root = [];
        // The colour pickers default to Caramel; only a value changed from that default overrides the theme.
        $defaults = $this->presets->theme('caramel')['color'];
        foreach (['light', 'dark'] as $scheme) {
            foreach (self::ROLES as $role) {
                $color = $setting('color.' . $scheme . '.' . $role);
                if ($this->isColor($color) && strcasecmp($color, $defaults[$scheme][$role]) !== 0) {
                    $root['--palette-' . $scheme . '-' . $role] = $color;
                }
            }
        }

        $display = $this->family($setting('font.display'));
        $meta = $this->family($setting('font.meta'));
        $body = $this->family($setting('font.body'));
        $weight = (int)$setting('font.displayWeight');
        if ($display !== '') {
            $root['--font-display'] = $this->stack($display);
        }
        if ($meta !== '') {
            $root['--font-meta'] = $this->stack($meta);
        }
        if ($body !== '') {
            foreach (self::TEXT_STYLES as $style) {
                $root['--type-' . $style . '-family'] = $this->stack($body);
            }
        }
        if ($weight >= 100 && $weight <= 900) {
            $root['--display-weight'] = (string)$weight;
        }
        $fonts = [$display ?: $theme['font']['display'], $meta ?: $theme['font']['meta'], $body ?: $theme['font']['body'], 'Noto Sans JP'];

        $unit = $this->pixels($setting('spacing.unit'));
        if ($unit !== null) {
            foreach (self::SPACE_STEPS as $step) {
                $root['--space-' . $step] = round($step * $unit / 8, 2) . 'px';
            }
        }
        foreach (['container' => '--container-page', 'radius.button' => '--radius', 'radius.pill' => '--radius-pill', 'radius.surface' => '--radius-surface'] as $key => $property) {
            $value = $this->pixels($setting(str_contains($key, '.') ? $key : 'spacing.' . $key));
            if ($value !== null) {
                $root[$property] = $value . 'px';
            }
        }
        // The mobile steps in the design system keep their own gutter and section spacing.
        $wide = [];
        foreach (['gutter' => '--gutter', 'sectionLarge' => '--section-lg', 'sectionSmall' => '--section-sm'] as $key => $property) {
            $value = $this->pixels($setting('spacing.' . $key));
            if ($value !== null) {
                $wide[$property] = $value . 'px';
            }
        }

        $css = $this->block(':root[data-theme]', $root);
        if ($wide !== []) {
            $css .= '@media (width > 900px) {' . $this->block(':root[data-theme]', $wide) . '}';
        }
        $processedData[$processorConfiguration['as'] ?? 'theme'] = [
            'css' => $css,
            'fonts' => $this->stylesheets($fonts),
            'logo' => $this->logo->markup($site->getRootPageId()),
            // The core's website title, per language where one is set; the theme keeps no second copy.
            'name' => $this->websiteTitle($cObj, $site),
            'ownCss' => $this->publicFile($setting('custom.css')),
            'ownJs' => $this->publicFile($setting('custom.js')),
            'searchPage' => (int)$setting('search.page') ?: $this->searchPage($site),
        ];
        return $processedData;
    }

    // Without a setting, the search lives on the first page of the site that holds the search plugin.
    private function searchPage(Site $site): int
    {
        $query = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $query->setRestrictions(new FrontendRestrictionContainer());
        $pages = $query->select('pid')->from('tt_content')->where(
            $query->expr()->eq('CType', $query->createNamedParameter('indexedsearch_pi2')),
            $query->expr()->in('sys_language_uid', [0, -1]),
        )->orderBy('pid')->executeQuery()->fetchFirstColumn();
        foreach ($pages as $pid) {
            try {
                if ($this->siteFinder->getSiteByPageId((int)$pid)->getIdentifier() === $site->getIdentifier()) {
                    return (int)$pid;
                }
            } catch (SiteNotFoundException) {
            }
        }
        return 0;
    }

    // A mistyped path is left out rather than ending the page with an exception.
    private function publicFile(string $path): string
    {
        if ($path === '') {
            return '';
        }
        try {
            $this->resources->createPublicResource($path);
            return $path;
        } catch (\Throwable) {
            return '';
        }
    }

    private function websiteTitle(ContentObjectRenderer $cObj, Site $site): string
    {
        $language = $cObj->getRequest()->getAttribute('language');
        $title = $language instanceof SiteLanguage ? $language->getWebsiteTitle() : '';
        return trim($title) !== '' ? $title : (string)($site->getConfiguration()['websiteTitle'] ?? '');
    }

    /**
     * @param list<string> $families
     * @return list<string>
     */
    private function stylesheets(array $families): array
    {
        $stylesheets = [];
        foreach (array_unique($families) as $family) {
            $directory = $this->presets->fontDirectory($family);
            if ($directory !== null) {
                $stylesheets[] = 'EXT:theme_kumano_kodo/Resources/Public/Fonts/' . $directory . '/font.css';
            }
        }
        return $stylesheets;
    }

    private function stack(string $family): string
    {
        return '"' . $family . '", "Noto Sans JP", system-ui, sans-serif';
    }

    // Only a shipped family: any other name would fall back to a system font the theme was not set in.
    private function family(string $value): string
    {
        return $this->presets->fontDirectory($value) !== null ? $value : '';
    }

    private function isColor(string $value): bool
    {
        return preg_match('/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1
            || preg_match('/^(rgb|rgba|hsl|hsla|oklch)\([0-9.,%\s\/-]+\)$/i', $value) === 1;
    }

    private function pixels(string $value): ?float
    {
        $value = preg_replace('/px$/', '', $value);
        return is_numeric($value) && (float)$value >= 0 ? (float)$value : null;
    }

    private function block(string $selector, array $properties): string
    {
        if ($properties === []) {
            return '';
        }
        $lines = array_map(static fn(string $k, string $v): string => $k . ': ' . $v . ';', array_keys($properties), $properties);
        return $selector . ' {' . implode(' ', $lines) . '}';
    }
}
