<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

$icons = [];
foreach (glob(__DIR__ . '/../Resources/Public/Icons/Content/*.svg') as $file) {
    $icons['theme-kumano-kodo-' . substr(basename($file, '.svg'), strlen('kumano-'))] = [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:theme_kumano_kodo_demo/Resources/Public/Icons/Content/' . basename($file),
    ];
}
return $icons;
