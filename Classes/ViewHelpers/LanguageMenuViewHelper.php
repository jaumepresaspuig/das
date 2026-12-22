<?php

declare(strict_types=1);

/*
 * This file is part of the "das" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Jp\Das\ViewHelpers;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use Psr\Http\Message\ServerRequestInterface;

final class LanguageMenuViewHelper extends AbstractViewHelper
{
    /**
     * @return array
     */
    public function render(): array
    {
        $request = $this->renderingContext->getAttribute(
            ServerRequestInterface::class
        );
        $cObj = $request->getAttribute('currentContentObject');
        if (!$cObj instanceof ContentObjectRenderer) {
            return [];
        }
        $languages = [
            'currentLanguageId' => $request->getAttribute('language')->getLanguageId(),
            'languages' => []
        ];
        $site = $request->getAttribute('site');
        if ($site !== null) {
            $languages['languages'] = $site->getLanguages();
        }
        return $languages;
    }
}
