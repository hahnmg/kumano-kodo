<?php

declare(strict_types=1);

return [
    'ctrl' => [
        'title' => 'theme_kumano_kodo_demo.journal_fields:tx_themekumanokododemo_day_mark',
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
            'default' => 'theme-kumano-kodo-day-mark',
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
        'label' => [
            'label' => 'theme_kumano_kodo_demo.journal_fields:tx_themekumanokododemo_day_mark.label',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'required' => true,
            ],
        ],
        'x' => [
            'label' => 'theme_kumano_kodo_demo.journal_fields:tx_themekumanokododemo_day_mark.x',
            'config' => [
                'type' => 'number',
                'range' => [
                    'lower' => 0,
                    'upper' => 1000,
                ],
            ],
        ],

        'link' => [
            'label' => 'theme_kumano_kodo_demo.journal_fields:tx_themekumanokododemo_day_mark.link',
            'config' => [
                'type' => 'link',
                'size' => 40,
                'allowedTypes' => ['page', 'url', 'record'],
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => '--palette--;;mark',
        ],
    ],
    'palettes' => [
        'mark' => [
            'showitem' => 'label, x, --linebreak--, link',
        ],
    ],
];
