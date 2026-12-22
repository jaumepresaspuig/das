<?php

declare(strict_types=1);

/*
 * This file is part of the "das" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Jp\Das\ViewHelpers;

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetTypo3VersionViewHelper extends AbstractViewHelper
{
    /**
     * @return array
     */
    public function render(): array
    {
        $version = GeneralUtility::makeInstance(Typo3Version::class);
        $version = explode('.', $version->getVersion());
        return $version;
    }
}
