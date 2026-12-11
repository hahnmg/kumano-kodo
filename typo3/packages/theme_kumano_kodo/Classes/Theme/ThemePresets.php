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

namespace TYPO3\CMS\ThemeKumanoKodo\Theme;

// themes.json is written by `npm run build:typo3` from the Figma variables.
/** @internal */
final class ThemePresets
{
    private ?array $data = null;

    public function theme(string $name): array
    {
        $themes = $this->data()['themes'];
        return $themes[$name] ?? $themes['caramel'];
    }

    /** The folder under Resources/Public/Fonts that ships a family, null for one the theme does not ship. */
    public function fontDirectory(string $family): ?string
    {
        return $this->data()['fonts'][$family] ?? null;
    }

    private function data(): array
    {
        return $this->data ??= json_decode(
            (string)file_get_contents(__DIR__ . '/../../Resources/Private/Themes/themes.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }
}
