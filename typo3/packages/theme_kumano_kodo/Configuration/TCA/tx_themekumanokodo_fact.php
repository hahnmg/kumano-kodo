<?php

declare(strict_types=1);

return [
    'ctrl' => [
        'title' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact',
        'label' => 'label',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'hideTable' => true,
        'sortby' => 'sorting_foreign',
        'delete' => 'deleted',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'typeicon_classes' => [
            'default' => 'theme-kumano-kodo-fact',
        ],
        'security' => [
            'ignoreWebMountRestriction' => true,
            'ignoreRootLevelRestriction' => true,
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'columns' => [
        'fieldname' => [
            'config' => [
                'type' => 'input',
            ],
        ],
        'icon' => [
            'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.clock',
                        'value' => 'clock',
                        'icon' => 'theme-kumano-kodo-glyph-clock',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.phone',
                        'value' => 'phone',
                        'icon' => 'theme-kumano-kodo-glyph-phone',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.mail',
                        'value' => 'mail',
                        'icon' => 'theme-kumano-kodo-glyph-mail',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.map-pin',
                        'value' => 'map-pin',
                        'icon' => 'theme-kumano-kodo-glyph-map-pin',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.home',
                        'value' => 'home',
                        'icon' => 'theme-kumano-kodo-glyph-home',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.file',
                        'value' => 'file',
                        'icon' => 'theme-kumano-kodo-glyph-file',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.search',
                        'value' => 'search',
                        'icon' => 'theme-kumano-kodo-glyph-search',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.chevron-down',
                        'value' => 'chevron-down',
                        'icon' => 'theme-kumano-kodo-glyph-chevron-down',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.alert',
                        'value' => 'alert',
                        'icon' => 'theme-kumano-kodo-glyph-alert',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.arrow-right',
                        'value' => 'arrow-right',
                        'icon' => 'theme-kumano-kodo-glyph-arrow-right',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.sun',
                        'value' => 'sun',
                        'icon' => 'theme-kumano-kodo-glyph-sun',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.close',
                        'value' => 'close',
                        'icon' => 'theme-kumano-kodo-glyph-close',
                    ],
                    [
                        'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.download',
                        'value' => 'download',
                        'icon' => 'theme-kumano-kodo-glyph-download',
                    ],
                ],
                'default' => 'clock',
                'fieldWizard' => [
                    'selectIcons' => [
                        'disabled' => false,
                    ],
                ],
            ],
            'description' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.icon.description',
        ],
        'label' => [
            'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.label',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'required' => true,
            ],
        ],
        'value' => [
            'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.value',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'required' => true,
            ],
        ],
        'note' => [
            'label' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.note',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
            ],
            'description' => 'theme_kumano_kodo.backend_fields:tx_themekumanokodo_fact.note.description',
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => 'icon, --palette--;;value, note',
        ],
    ],
    'palettes' => [
        'value' => [
            'showitem' => 'label, value',
        ],
    ],
];
