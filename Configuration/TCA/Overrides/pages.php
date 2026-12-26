<?php

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Resource\FileType;

$languageFilePrefix = 'LLL:EXT:das/Resources/Private/Language/locallang_be.xlf:pages.';

$tempColumns = [
    'tx_das_logo' => [
        'label' => $languageFilePrefix . 'logo',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'config' => [
            'type' => 'file',
            'maxitems' => 1,
            'allowed' => 'jpg,jpeg,png,gif,webp',
            'appearance' => [
                'fileUploadAllowed' => 0
            ],
            'overrideChildTca' => [
                'types' => [
                    FileType::IMAGE->value => [
                        'showitem' => '
                            --palette--;;filePalette
                        ',
                    ],
                ],
            ],
        ],
    ],
    'tx_das_structureddata' => [
        'label' => $languageFilePrefix . 'structured_data',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => $languageFilePrefix . 'structured_data.json',
                    'value' => 'json'
                ],
                [
                    'label' => $languageFilePrefix . 'structured_data.microdata',
                    'value' => 'microdata'
                ],
                [
                    'label' => $languageFilePrefix . 'structured_data.rdfa',
                    'value' => 'rdfa'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => 'json'
        ]
    ],
    'tx_das_showlanguageselector' => [
        'label' => $languageFilePrefix . 'show_language_selector',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'onChange' => 'reload',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle'
        ]
    ],
    'tx_das_languageselectorlabel' => [
        'label' => $languageFilePrefix . 'languageselectorlabel',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_showlanguageselector:REQ:true'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => $languageFilePrefix . 'languageselectorlabel.code',
                    'value' => 'code'
                ],
                [
                    'label' => $languageFilePrefix . 'languageselectorlabel.name',
                    'value' => 'title'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => 'code'
        ]
    ],
    'tx_das_navigationlevels' => [
        'label' => $languageFilePrefix . 'navigation_levels',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => '1',
                    'value' => '1'
                ],
                [
                    'label' => '2',
                    'value' => '2'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => '1'
        ]
    ],
    'tx_das_searchpageuid' => [
        'label' => $languageFilePrefix . 'search_page_uid',
        'description' => $languageFilePrefix . 'search_page_uid.description',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'group',
            'minitems' => 0,
            'allowed' => 'pages',
            'maxitems' => 1,
            'size' => 1,
            'default' => 0,
            'suggestOptions' => [
               'default' => [
                  'additionalSearchFields' => 'nav_title, alias, url',
                  'addWhere' => 'AND pages.doktype = 1'
               ]
            ]
        ]
    ],
    'tx_das_breadcrumb' => [
        'label' => $languageFilePrefix . 'breadcrumb',
        'description' => $languageFilePrefix . 'breadcrumb.description',
        'onChange' => 'reload',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => $languageFilePrefix . 'breadcrumb.0',
                    'value' => '0'
                ],
                [
                    'label' => $languageFilePrefix . 'breadcrumb.1',
                    'value' => '1'
                ],
                [
                    'label' => $languageFilePrefix . 'breadcrumb.2',
                    'value' => '2'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => '0'
        ]
    ],
    'tx_das_breadcrumbseparator' => [
        'label' => $languageFilePrefix . 'breadcrumb_separator',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_breadcrumb:!=:0'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'input',
            'eval' => 'trim',
            'size' => '2',
            'default' => '/'
        ]
    ],
    'tx_das_googlemapskey' => [
        'label' => $languageFilePrefix . 'google_maps_key',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'input',
            'eval' => 'trim'
        ]
    ],
    'tx_das_showpagetitle' => [
        'label' => $languageFilePrefix . 'show_page_title',
        'description' => $languageFilePrefix . 'show_page_title.description',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle'
        ]
    ],
    'tx_das_bstheme' => [
        'label' => $languageFilePrefix . 'bstheme',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => '',
                    'value' => ''
                ],
                [
                    'label' => $languageFilePrefix . 'bstheme.auto',
                    'value' => 'auto'
                ],
                [
                    'label' => $languageFilePrefix . 'bstheme.light',
                    'value' => 'light'
                ],
                [
                    'label' => $languageFilePrefix . 'bstheme.dark',
                    'value' => 'dark'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => ''
        ]
    ],
    'tx_das_megamenu' => [
        'label' => $languageFilePrefix . 'mega_menu',
        'displayCond' => 'FIELD:is_siteroot:REQ:false',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle'
        ]
    ],
    'tx_das_showwatermark' => [
        'label' => $languageFilePrefix . 'show_watermark',
        'displayCond' => 'FIELD:is_siteroot:REQ:true',
        'onChange' => 'reload',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle'
        ]
    ],
    'tx_das_watermarkimage' => [
        'label' => $languageFilePrefix . 'watermark.image',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_showwatermark:REQ:true'
            ]
        ],
        'config' => [
            'type' => 'file',
            'maxitems' => 1,
            'allowed' => 'png',
            'appearance' => [
                'fileUploadAllowed' => 0
            ],
            'overrideChildTca' => [
                'types' => [
                    FileType::IMAGE->value => [
                        'showitem' => '
                            --palette--;;filePalette
                        ',
                    ],
                ],
            ],
        ],
    ],
    'tx_das_watermarkposition' => [
        'label' => $languageFilePrefix . 'watermark.position',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_showwatermark:REQ:true'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => $languageFilePrefix . 'watermark.position.1',
                    'value' => 'top-left'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.2',
                    'value' => 'top-center'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.3',
                    'value' => 'top-right'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.4',
                    'value' => 'middle-left'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.5',
                    'value' => 'middle-center'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.6',
                    'value' => 'middle-right'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.7',
                    'value' => 'bottom-left'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.8',
                    'value' => 'bottom-center'
                ],
                [
                    'label' => $languageFilePrefix . 'watermark.position.9',
                    'value' => 'bottom-right'
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => 'middle-center'
        ]
    ],
    'tx_das_watermarksize' => [
        'label' => $languageFilePrefix . 'watermark.size',
        'description' => $languageFilePrefix . 'watermark.size.description',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_showwatermark:REQ:true'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'number',
            'format' => 'integer',
            'range' => [
                'lower' => 20,
                'upper' => 80,
            ],
            'slider' => [
                'step' => 1,
                'width' => 100
            ],
            'default' => 50
        ],
    ],
    'tx_das_watermarkopacity' => [
        'label' => $languageFilePrefix . 'watermark.opacity',
        'description' => $languageFilePrefix . 'watermark.opacity.description',
        'displayCond' => [
            'AND' => [
                'FIELD:is_siteroot:REQ:true',
                'FIELD:tx_das_showwatermark:REQ:true'
            ]
        ],
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'number',
            'format' => 'integer',
            'range' => [
                'lower' => 20,
                'upper' => 80,
            ],
            'slider' => [
                'step' => 1,
                'width' => 100
            ],
            'default' => 50
        ],
    ],
    'tx_das_ai' => [
        'label' => $languageFilePrefix . 'ai',
        'description' => $languageFilePrefix . 'ai.description',
        'l10n_mode' => 'exclude',
        'l10n_display' => 'defaultAsReadonly',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                [
                    'label' => '',
                    'value' => 0
                ],
                [
                    'label' => $languageFilePrefix . 'ai.1',
                    'value' => 1
                ],
                [
                    'label' => $languageFilePrefix . 'ai.2',
                    'value' => 2
                ]
            ],
            'size' => 1,
            'minitems' => 1,
            'maxitems' => 1,
            'default' => 0
        ]
    ],
];

$GLOBALS['TCA']['pages']['palettes']['page'] = [
    'displayCond' => 'FIELD:is_siteroot:REQ:true',
    'showitem' => '
        tx_das_logo,
        --linebreak--,
        tx_das_bstheme,
        tx_das_navigationlevels,
        tx_das_searchpageuid,
        --linebreak--,
        tx_das_structureddata,
        tx_das_showlanguageselector,
        tx_das_languageselectorlabel,
        tx_das_showpagetitle,
        --linebreak--,
        tx_das_breadcrumb,
        tx_das_breadcrumbseparator,
        tx_das_googlemapskey
    '
];

$GLOBALS['TCA']['pages']['palettes']['watermark'] = [
    'displayCond' => 'FIELD:is_siteroot:REQ:true',
    'label' => $languageFilePrefix . 'watermark',
    'description' => $languageFilePrefix . 'watermark.description',
    'showitem' => '
        tx_das_showwatermark,
        tx_das_watermarkimage,
        --linebreak--,
        tx_das_watermarkposition,
        tx_das_watermarksize,
        tx_das_watermarkopacity
    '
];

$GLOBALS['TCA']['pages']['palettes']['ai'] = [
    'label' => $languageFilePrefix . 'ai',
    'showitem' => 'tx_das_ai'
];

ExtensionManagementUtility::addTCAcolumns(
    'pages',
    $tempColumns
);

ExtensionManagementUtility::addFieldsToPalette(
    'pages',
    'layout',
    ' tx_das_megamenu',
    'after:newUntil'
);

ExtensionManagementUtility::addToAllTCAtypes(
    'pages',
    '--div--;' . $languageFilePrefix . 'site_configuration,
        --palette--;;page,
        --palette--;;html_header,
        --palette--;;page_header,
        --palette--;;watermark
    '
);

ExtensionManagementUtility::addToAllTCAtypes(
    'pages',
    '--palette--;;ai',
    '',
    'before:newUntil'
);
