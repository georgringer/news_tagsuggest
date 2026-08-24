<?php

namespace GeorgRinger\NewsTagsuggest\EventListener;

use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class AddFormEngineAssetsListener
{
    public function __invoke(ModifyEditFormUserInterfaceEvent $event): void
    {
        // Optional: Lade das Skript nur bei bestimmten Tabellen (z.B. tx_news_domain_model_news)
        if ($event->getTableName() !== 'tx_news_domain_model_news') {
            return;
        }

        $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);
        $pageRenderer->loadJavaScriptModule('@vendor/news-tagsuggest/tag-suggest.js');
    }
}
