<?php

declare(strict_types=1);

/*
 * This file is part of the "das" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Jp\Das\ViewHelpers;

use TYPO3\CMS\Core\Resource\FileReference;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetUidLocalViewHelper extends AbstractViewHelper
{
    /**
     * @var ConfigurationManagerInterface
     * @return void
     */
    public function initializeArguments(): void
    {
        $this->registerArgument('record', FileReference::class, 'The record', true);
    }

    /**
     * @return integer
     */
    public function render(): int
    {
        /** @var FileReference $record */
        $record = $this->arguments['record'];

        return (int)$record->getProperty('uid_local');
    }
}
