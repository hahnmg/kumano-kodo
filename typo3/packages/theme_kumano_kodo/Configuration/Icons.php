<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;
use TYPO3\CMS\Core\Imaging\IconProvider\SvgSpriteIconProvider;

$icons = [];
foreach (glob(__DIR__ . '/../Resources/Public/Icons/Content/*.svg') as $file) {
    $icons['theme-kumano-kodo-' . substr(basename($file, '.svg'), strlen('kumano-'))] = [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:theme_kumano_kodo/Resources/Public/Icons/Content/' . basename($file),
    ];
}
// The glyphs of the Icon component, for choices in the backend such as the icon of a fact.
preg_match_all('/<symbol id="([a-z-]+)"/', (string)file_get_contents(__DIR__ . '/../Resources/Public/Icons/glyphs.svg'), $glyphs);
foreach ($glyphs[1] as $name) {
    $icons['theme-kumano-kodo-glyph-' . $name] = [
        'provider' => SvgSpriteIconProvider::class,
        'sprite' => 'EXT:theme_kumano_kodo/Resources/Public/Icons/glyphs.svg#' . $name,
    ];
}
return $icons;
