<?php

declare(strict_types=1);

/*
 * This file is part of the "das" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Jp\Das\ViewHelpers;

use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetFalRecordsViewHelper extends AbstractViewHelper
{
    /**
     * @var ConfigurationManagerInterface
     * @return void
     */
    public function initializeArguments(): void
    {
        $this->registerArgument('uid', 'int', 'The record UID', true);
        $this->registerArgument('table', 'string', 'The table name', false, 'tt_content');
        $this->registerArgument('field', 'string', 'The FAL field name', true);
    }

    /**
     * @return list<\TYPO3\CMS\Core\Resource\FileReference>
     */
    public function render(): array
    {
        $uid = (int)($this->arguments['uid'] ?? 0);

        if ($uid <= 0) {
            return [];
        }

        $fileRepository = GeneralUtility::makeInstance(FileRepository::class);

        return $fileRepository->findByRelation(
            (string)$this->arguments['table'],
            (string)$this->arguments['field'],
            $uid,
        );
    }
}
