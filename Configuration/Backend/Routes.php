<?php

use GeorgRinger\NewsTagsuggest\Controller\TagCreationController;

return [
    'news_tagsuggest_create' => [
        'path' => '/news/tag-suggest/create',
        'target' => TagCreationController::class . '::createAction',
    ],
];
