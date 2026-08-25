<?php

declare(strict_types=1);

namespace GeorgRinger\NewsTagsuggest\EventListener;

use TYPO3\CMS\Backend\Controller\Event\AfterFormEnginePageInitializedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Loads the JavaScript that turns a click on the "create new tag" suggest
 * entry into an immediate AJAX tag creation, instead of TYPO3's default
 * behaviour of just inserting the (placeholder) value into the group field.
 */
#[AsEventListener(identifier: 'news-tagsuggest/add-form-engine-assets')]
final class AddFormEngineAssetsListener
{
    public function __invoke(AfterFormEnginePageInitializedEvent $event): void
    {
        $request = $event->getRequest();
        $editConf = (array)($request->getParsedBody()['edit'] ?? $request->getQueryParams()['edit'] ?? []);

        if (!array_key_exists('tx_news_domain_model_news', $editConf)) {
            return;
        }

        $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);
        $pageRenderer->loadJavaScriptModule('@georgringer/news-tagsuggest/ajax-request.js');
    }
}
