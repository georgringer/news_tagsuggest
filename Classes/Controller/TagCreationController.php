<?php

declare(strict_types=1);

namespace GeorgRinger\NewsTagsuggest\Controller;

use GeorgRinger\NewsTagsuggest\Repository\SuggestRegistryRepository;
use GeorgRinger\NewsTagsuggest\Service\TagTargetPageResolver;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\JsonResponse;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * This file is part of the "news_tagsuggest" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */
final readonly class TagCreationController
{
    public function __construct(
        private TagTargetPageResolver     $targetPageResolver,
        private SuggestRegistryRepository $suggestRegistryRepository,
    ) {}

    public function createAction(ServerRequestInterface $request): ResponseInterface
    {
        $parsedBody = (array)$request->getParsedBody();
        // The client only knows the synthetic placeholder uid (e.g. "999999999999920",
        // see SuggestWizardReceiver::queryTable()). The actual raw value the editor
        // typed is looked up server-side, authoritatively, from the same registry the
        // deferred-creation fallback (DataHandlerHook) uses - never trust a client-echoed
        // display label, which contains the full "Tag not found, click to create" phrase.
        $placeholderUid = (string)($parsedBody['placeholderUid'] ?? '');
        $newsUid = $parsedBody['newsUid'] ?? 0;
        $newsPid = (int)($parsedBody['newsPid'] ?? 0);

        if (!str_starts_with($placeholderUid, SuggestRegistryRepository::ID_PREFIX)) {
            return new JsonResponse(['success' => false, 'error' => 'Invalid placeholder uid'], 400);
        }

        $registryId = (int)substr($placeholderUid, strlen(SuggestRegistryRepository::ID_PREFIX));
        $title = $this->suggestRegistryRepository->get($registryId);

        if ($title === null || trim($title) === '') {
            return new JsonResponse(['success' => false, 'error' => 'Unknown or expired suggestion'], 404);
        }

        $targetPage = $this->targetPageResolver->resolveForNewsRecord($newsUid, $newsPid);

        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $newIdentifier = 'NEW_TAG_' . md5($title . microtime());

        $dataHandler->start([
            'tx_news_domain_model_tag' => [
                $newIdentifier => [
                    'pid' => $targetPage,
                    'title' => $title,
                ],
            ],
        ], []);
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
