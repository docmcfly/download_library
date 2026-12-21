<?php
declare(strict_types=1);
namespace Cylancer\CyDownloadLibrary\Controller;

use Cylancer\CyDownloadLibrary\Domain\Model\Document;
use Cylancer\CyDownloadLibrary\Domain\Model\FrontendUser;
use Cylancer\CyDownloadLibrary\Domain\Model\LinkTarget;
use Cylancer\CyDownloadLibrary\Domain\Model\ReferenceDateMode;
use Cylancer\CyDownloadLibrary\Domain\Repository\DocumentRepository;
use Cylancer\CyDownloadLibrary\Service\FrontendUserService;
use Cylancer\CyDownloadLibrary\Domain\Model\ValidationResults;

use Psr\Http\Message\ResponseInterface;

use TYPO3\CMS\Core\Resource\Enum\DuplicationBehavior;
use TYPO3\CMS\Extbase\Validation\Validator\MimeTypeValidator;
use TYPO3\CMS\Extbase\Mvc\Controller\FileUploadConfiguration;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Extbase\Http\ForwardResponse;


/**
 *
 * This file is part of the "Download library" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */
class DocumentBoardController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    private const VALIDATION_RESULTS = 'validationResults';

    private const DOCUMENT = 'document';

    private array $acceptedFileTypes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'text/plain',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/vnd.oasis.opendocument.presentation'
    ];


    private ?ValidationResults $_validationResults = null;

    public function __construct(
        private readonly DocumentRepository $documentRepository,
        private readonly FrontendUserService $frontendUserService,
        private readonly PersistenceManager $persistenceManager,
        private readonly ResourceFactory $resourceFactory
    ) {
    }

    public function showAction(): ResponseInterface
    {
        $validationResults = $this->getValidationResults();

        /** @var Document $document */
        $document = ($this->request->hasArgument(DocumentBoardController::DOCUMENT))
            ? $this->request->getArgument(DocumentBoardController::DOCUMENT)
            : new Document();
        // only for a fresh form: after a validation error the submitted value stays
        if ($document->getStatus() === null) {
            $document->setStatus(date('Y-m-d'));
        }
        $this->view->assign('document', $document);

        $this->view->assign('linkAttributes', LinkTarget::fromSetting($this->settings['linkTarget'] ?? null)->linkAttributes());

        $referenceDateMode = $this->getReferenceDateMode();
        $this->view->assign('showReferenceDate', $referenceDateMode !== ReferenceDateMode::NONE);
        $this->view->assign('requireReferenceDate', $referenceDateMode === ReferenceDateMode::REQUIRED);

        $allDocs = $this->documentRepository->getSortedDocuments($referenceDateMode !== ReferenceDateMode::NONE);
        $this->view->assign('openDocuments', $allDocs['open']);
        $this->view->assign('archivedDocuments', $allDocs['archived']);
        $this->view->assign('validationResults', $validationResults);
        $this->view->assign('acceptedFileTypes', implode(", ", $this->acceptedFileTypes));

        $this->view->assign('user', $this->frontendUserService->getCurrentUser());
        $this->view->assign('canAddDocuments', $this->canAddDocuments());
        return $this->htmlResponse();
    }

    private function canAddDocuments(): bool
    {
        $groupUid = $this->settings['providedByGroup'] ?? null;
        if (!is_numeric($groupUid)) {
            return false;
        }
        $user = $this->frontendUserService->isLogged() ? $this->frontendUserService->getCurrentUser() : null;
        if (!$user instanceof FrontendUser) {
            return false;
        }
        return in_array((int) $groupUid, $this->frontendUserService->getUserSubGroups($user));
    }

    public function removeDocumentAction(Document $document): ResponseInterface
    {
        /** @var ValidationResults $validationResults **/
        $validationResults = $this->validateRemove($document);

        if (!$validationResults->hasErrors()) {

            if ($document->getFile() !== null) {
                $fileResource = $this->resourceFactory->getFileReferenceObject($document->getFile()->getUid());
                $fileResource->getOriginalFile()->delete();
            }

            $this->documentRepository->remove($document);
            $this->persistenceManager->persistAll();
        }

        return (new ForwardResponse('show'))
            ->withArguments([
                DocumentBoardController::VALIDATION_RESULTS => $validationResults,
                DocumentBoardController::DOCUMENT => new Document()
            ]);
    }

    private function isOwner(Document $document): bool
    {
        $owner = $document->getOwner();
        return $owner !== null
            && $this->frontendUserService->isLogged()
            && $this->frontendUserService->getCurrentUserUid() === $owner->getUid();
    }

    private function validateRemove(Document $document): ValidationResults
    {
        /** @var ValidationResults $validationResults **/
        $validationResults = $this->getValidationResults();

        if (!$this->isOwner($document)) {
            $validationResults->addError('notOwner');
        }

        return $validationResults;
    }

    public function archiveDocumentAction(Document $document): ResponseInterface
    {
        /** @var ValidationResults $validationResults **/
        $validationResults = $this->validateArchive($document);

        if (!$validationResults->hasErrors()) {
            $document->setArchived(true);
            $this->documentRepository->update($document);
            $this->persistenceManager->persistAll();
        }

        return (new ForwardResponse('show'))
            ->withArguments([
                DocumentBoardController::VALIDATION_RESULTS => $validationResults
            ]);
    }

    private function validateArchive(Document $document): ValidationResults
    {
        /** @var ValidationResults $validationResults **/
        $validationResults = $this->getValidationResults();

        if (!$this->isOwner($document)) {
            $validationResults->addError('notOwner');
        }
        if (!$document->getFinal()) {
            $validationResults->addError('notFinal');
        }

        return $validationResults;
    }

    public function initializeUploadAction(): void
    {
        $document = $this->arguments->getArgument('document');
        // The uploaded file is an object inside the submitted data and must never go through the
        // property mapping (it would throw). It is mapped by the file upload configuration below.
        $document->getPropertyMappingConfiguration()->skipProperties('uploadedFile');

        // Extbase stores uploaded files before the action is called.
        // Without an upload configuration nothing is stored.
        if (!$this->canAddDocuments() || $this->validateSubmittedData() !== []) {
            return;
        }

        $mimeTypeValidator = GeneralUtility::makeInstance(MimeTypeValidator::class);
        $mimeTypeValidator->setOptions([
            'allowedMimeTypes' => $this->acceptedFileTypes
        ]);

        $fileHandlingServiceConfiguration = $document->getFileHandlingServiceConfiguration();
        $uploadConfiguration = (new FileUploadConfiguration('uploadedFile'))
            ->addValidator($mimeTypeValidator)
            ->setMaxFiles(1)
            ->setUploadFolder($this->getDocumentsFolder() . '/');

        $uploadConfiguration->setDuplicationBehavior(DuplicationBehavior::RENAME);
        $fileHandlingServiceConfiguration->addFileUploadConfiguration($uploadConfiguration);
    }


    public function uploadAction(Document $document): ResponseInterface
    {
        if (!$this->canAddDocuments()) {
            // e.g. logged out in another tab: nothing is stored (see initializeUploadAction).
            // Show the normal view with a message, so the public part of the page stays visible.
            $validationResults = $this->getValidationResults();
            $validationResults->addError('upload.noPermission');
            return (new ForwardResponse('show'))
                ->withArguments([
                    DocumentBoardController::VALIDATION_RESULTS => $validationResults
                ]);
        }

        /** @var ValidationResults $validationResults **/
        $validationResults = $this->validateUpload($document);

        if (!$validationResults->hasErrors()) {

            $document->setOwner($this->frontendUserService->getCurrentUser());
            $document->setArchived(false);
            // an empty date field arrives as '', the column expects NULL
            if ($this->getReferenceDateMode() === ReferenceDateMode::NONE || $document->getReferenceDate() === '') {
                $document->setReferenceDate(null);
            }
            $document->setFile($document->getUploadedFile());
            $document->setUploadedFile(null);

            $this->documentRepository->add($document);
            $this->persistenceManager->persistAll();
            return $this->redirect('show');

        } else {
            return (new ForwardResponse('show'))
                ->withArguments([
                    DocumentBoardController::VALIDATION_RESULTS => $validationResults,
                    DocumentBoardController::DOCUMENT => $document
                ]);
        }
    }

    private function getReferenceDateMode(): ReferenceDateMode
    {
        return ReferenceDateMode::fromSetting($this->settings['referenceDateMode'] ?? null);
    }

    private function getDocumentsFolder(): string
    {
        return trim((string) ($this->settings['documentsFolder'] ?? ''));
    }

    /**
     * Checks the submitted form data before the property mapping.
     * Is used to decide whether the uploaded file may be stored and to report the errors.
     *
     * @return string[] error keys
     */
    private function validateSubmittedData(): array
    {
        $data = $this->request->hasArgument(self::DOCUMENT) ? $this->request->getArgument(self::DOCUMENT) : [];
        $data = is_array($data) ? $data : [];
        $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
        $status = is_string($data['status'] ?? null) ? $data['status'] : '';

        $errors = [];
        if ($title === '') {
            $errors[] = 'title.empty';
        }
        if (!$this->isValidDate($status)) {
            $errors[] = 'status.invalid';
        }
        $mode = $this->getReferenceDateMode();
        if ($mode !== ReferenceDateMode::NONE) {
            $referenceDate = $data['referenceDate'] ?? '';
            if ($referenceDate === '') {
                if ($mode === ReferenceDateMode::REQUIRED) {
                    $errors[] = 'referenceDate.empty';
                }
            } elseif (!is_string($referenceDate) || !$this->isValidDate($referenceDate)) {
                $errors[] = 'referenceDate.invalid';
            }
        }
        if ($this->getDocumentsFolder() === '') {
            $errors[] = 'documentsFolderNotSpecified';
        }
        return $errors;
    }

    private function isValidDate(string $date): bool
    {
        // A date input submits yyyy-mm-dd. checkdate() rejects days that don't exist (31.02.).
        return preg_match('/\A([1-9]\d{3})-(\d{2})-(\d{2})\z/', $date, $parts) === 1
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }

    private function validateUpload(Document $document): ValidationResults
    {
        $validationResults = $this->getValidationResults();

        $errors = $this->validateSubmittedData();
        // with invalid data the file was intentionally not stored, so "no file" would be misleading
        if ($errors === [] && $document->getUploadedFile() === null) {
            $errors[] = 'uploadFile.noFile';
        }
        $validationResults->addErrors($errors);

        return $validationResults;
    }

    private function getValidationResults(): ValidationResults
    {
        if ($this->_validationResults == null) {
            $this->_validationResults = ($this->request->hasArgument(DocumentBoardController::VALIDATION_RESULTS)) ? //
                $this->request->getArgument(DocumentBoardController::VALIDATION_RESULTS) : //
                new ValidationResults();
        }
        return $this->_validationResults;
    }


}