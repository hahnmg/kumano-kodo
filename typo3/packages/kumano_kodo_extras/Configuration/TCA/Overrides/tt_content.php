<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addTcaSelectItemGroup('tt_content', 'CType', 'kumano_layout', 'kumano_kodo_extras.backend_fields:tt_content.group.kumano_layout', 'after:default');

// The arrangement of Columns; the labels stay with the theme, whose kk:split draws the arrangements.
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_themekumanokodo_layout' => [
        'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout',
        'onChange' => 'reload',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.even',
                    'value' => 'even',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.content-sidebar',
                    'value' => 'content-sidebar',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.text-media',
                    'value' => 'text-media',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.heading-content',
                    'value' => 'heading-content',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.wide-narrow',
                    'value' => 'wide-narrow',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.narrow-wide',
                    'value' => 'narrow-wide',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_layout.hero',
                    'value' => 'hero',
                ],
            ],
            'default' => 'even',
        ],
    ],
    'tx_themekumanokodo_colour' => [
        'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_colour',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_colour.none',
                    'value' => '',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_colour.first',
                    'value' => 'first',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_colour.second',
                    'value' => 'second',
                ],
            ],
            'default' => '',
        ],
    ],
    'tx_themekumanokodo_align' => [
        'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_align',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_align.start',
                    'value' => 'start',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_align.center',
                    'value' => 'center',
                ],
                [
                    'label' => 'theme_kumano_kodo.backend_fields:tt_content.tx_themekumanokodo_align.end',
                    'value' => 'end',
                ],
            ],
            'default' => 'start',
        ],
    ],
]);
