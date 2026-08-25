<?php

declare(strict_types=1);

namespace GeorgRinger\NewsTagsuggest\Service;

use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Site\SiteFinder;

/**
 * Resolves the page (pid) new tx_news_domain_model_tag records should be
 * created on. Shared between the deferred (DataHandlerHook) and immediate
 * (TagCreationController) tag creation flows so both stay consistent.
 *
 * Priority, highest first:
 * 1. "tx_news.tagPid" pagesTSconfig override (explicit per-page editor config)
 * 2. "newsTagsuggest.storagePid" site setting (lets editors collect all
 *    newly created tags on one central page across the whole site)
 * 3. The pid of the news record being edited (previous default behaviour)
 */
final class TagTargetPageResolver
{
    public function __construct(
        private readonly SiteFinder $siteFinder,
    ) {}

    /**
     * @param int|string $possibleRecordId Uid of the news record being edited, or a "NEW..." placeholder id
     */
    public function resolveForNewsRecord($possibleRecordId, int $possiblePid): int
    {
        $targetPage = 0;
        if (!str_starts_with((string)$possibleRecordId, 'NEW')) {
            $newsRecord = BackendUtility::getRecord('tx_news_domain_model_news', $possibleRecordId);
            $targetPage = (int)($newsRecord['pid'] ?? 0);
        } elseif ($possiblePid) {
            $targetPage = $possiblePid;
        }

        $pagesTsConfig = BackendUtility::getPagesTSconfig($targetPage);
        if (isset($pagesTsConfig['tx_news.']['tagPid'])) {
            return (int)$pagesTsConfig['tx_news.']['tagPid'];
        }

        $storagePid = $this->getStoragePidFromSiteSettings($targetPage);
        if ($storagePid !== null) {
            return $storagePid;
        }

        return $targetPage;
    }

    private function getStoragePidFromSiteSettings(int $targetPage): ?int
    {
        try {
            $site = $this->siteFinder->getSiteByPageId($targetPage);
        } catch (\Exception) {
            return null;
        }

        $storagePid = (int)$site->getSettings()->get('newsTagsuggest.storagePid', 0);
        return $storagePid > 0 ? $storagePid : null;
    }
}
