<?php

declare(strict_types=1);

/*
 * This file is part of the "das" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Jp\Das\ViewHelpers;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3\CMS\Frontend\Page\PageInformation;
use Psr\Http\Message\ServerRequestInterface;

final class PaginatorViewHelper extends AbstractViewHelper
{
    /**
     * @return array
     */
    public function render(): array
    {
        $request = $this->renderingContext->getAttribute(
            ServerRequestInterface::class
        );
        $pageInformation = $request->getAttribute('frontend.page.information');

        if (!$pageInformation instanceof PageInformation) {
            return [];
        }

        $pageRepository = GeneralUtility::makeInstance(PageRepository::class);
        $currentPageId = $pageInformation->getId();
        $currentPage = $pageRepository->getPage($currentPageId);

        if ($currentPage === []) {
            return [];
        }

        // Pages beneath the same parent are the current page's siblings.
        $siblings = array_values(
            $pageRepository->getMenu(
                (int)$currentPage['pid'],
                '*',
                'sorting',
                '',
                false,
            ),
        );

        $currentIndex = null;
        foreach ($siblings as $index => $page) {
            if ((int)$page['uid'] === $currentPageId) {
                $currentIndex = $index;
                break;
            }
        }

        if ($currentIndex === null || $siblings === []) {
            return [];
        }

        return [
            'first' => $siblings[0],
            'previous' => $siblings[$currentIndex - 1] ?? null,
            'currentPageId' => $currentPageId,
            'next' => $siblings[$currentIndex + 1] ?? null,
            'last' => $siblings[array_key_last($siblings)],
        ];
    }
}
