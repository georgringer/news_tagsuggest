<?php

use GeorgRinger\NewsTagsuggest\Controller\TagCreationController;

/**
 * Ajax routes registered here become available as TYPO3.settings.ajaxUrls.<key>
 * in the backend JavaScript context (see PageRenderer::addAjaxUrlsToInlineSettings()).
 * Routes registered in Configuration/Backend/Routes.php do NOT get this treatment.
 */
return [
    'news_tagsuggest_create' => [
        'path' => '/news-tagsuggest/create',
        'methods' => ['POST'],
        'target' => TagCreationController::class . '::createAction',
    ],
];
