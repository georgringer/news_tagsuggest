<?php

namespace GeorgRinger\NewsTagsuggest\Controller;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\JsonResponse;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class TagCreationController
{
    public function createAction(ServerRequestInterface $request): ResponseInterface
    {
        $parsedBody = $request->getParsedBody();
        $title = trim((string)($parsedBody['title'] ?? ''));
        $pid = (int)($parsedBody['pid'] ?? 0);

        if ($title === '') {
            return new JsonResponse(['success' => false, 'error' => 'Empty title'], 400);
        }

        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $newIdentifier = 'NEW_TAG_' . md5($title . microtime());

        $dataMap = [
            'tx_news_domain_model_tag' => [
                $newIdentifier => [
                    'pid' => $pid,
                    'title' => $title,
                ],
            ],
        ];

        $dataHandler->start($dataMap, []);
        $dataHandler->process_datamap();

        $createdUid = (int)($dataHandler->substNEWwithIDs[$newIdentifier] ?? 0);

        if ($createdUid === 0) {
            return new JsonResponse(['success' => false, 'error' => 'DataHandler error'], 500);
        }

        return new JsonResponse([
            'success' => true,
            'uid' => $createdUid,
            'title' => $title,
            'table' => 'tx_news_domain_model_tag',
        ]);
    }
}
