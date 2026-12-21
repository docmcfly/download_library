<?php
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

/**
 *
 * This file is part of the "Download library" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

return [
    'ctrl' => [
        'title' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'iconfile' => 'EXT:cy_download_library/Resources/Public/Icons/document.svg'
    ],
    'types' => [
        '1' => [
            'showitem' => 'title, file, owner, reference_date, status, final, archived, '
        ]
    ],
    'columns' => [
        'title' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.title',
            'config' => [
                'type' => 'input',
                'max' => 255,
                'required' => true,
                'eval' => 'trim',
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
        'file' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.file',
            'config' => [
                'type' => 'file',
                'maxitems' => 1,
                'minitems' => 1,
                'readOnly' => false,
            ]
        ],
        'owner' => [
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.owner',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                // without an empty item, saving a record without owner would assign the first user
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'default' => 0,
                'maxitems' => 1,
                'readOnly' => false,
            ]
        ],
        'final' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.properties',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                // 'readOnly' => true,
                'items' => [
                    [
                        'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.property.final',
                    ], 
                ]
            ]
        ],
        'archived' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.properties',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'readOnly' => false,
                'items' => [
                    [
                        'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.property.archived',
                    ], 
                ]

            ]
        ],
        'reference_date' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.reference_date',
            'description' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.reference_date.description',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'dbType' => 'date',
                'nullable' => true,
                'default' => null,
            ]
        ],
        'status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:cy_download_library/Resources/Private/Language/locallang_db.xlf:tx_downloadlibrary_domain_model_download.status',
            'config' => [ 
                'type' => 'datetime',
                'format' => 'date',
                'dbType' => 'date',
                'required' => true,
            ]
        ],

    ]
];
