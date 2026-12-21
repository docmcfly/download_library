<?php
declare(strict_types=1);
namespace Cylancer\CyDownloadLibrary\Domain\Repository;

use Cylancer\CyDownloadLibrary\Domain\Model\Document;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;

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
class DocumentRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{


    /**
     * Returns the open documents and the archived documents, grouped by year and month.
     * The display order is defined here only, the template outputs everything as it comes:
     * years newest first, months and documents oldest first.
     */
    public function getSortedDocuments(bool $useReferenceDate = false): array
    {
        $query = $this->createQuery();
        $query->setOrderings(['status' => QueryInterface::ORDER_DESCENDING]);

        return $this->groupDocuments($query->execute()->toArray(), $useReferenceDate);
    }

    /**
     * @param Document[] $documents
     */
    private function groupDocuments(array $documents, bool $useReferenceDate): array
    {
        $date = static fn(Document $document): string => (string) (
            ($useReferenceDate ? ($document->getReferenceDate() ?: null) : null) ?? $document->getStatus()
        );
        usort($documents, static fn(Document $a, Document $b): int =>
            [$date($a), (string) $a->getStatus(), (int) $a->getUid()] <=> [$date($b), (string) $b->getStatus(), (int) $b->getUid()]);

        $return = ['open' => [], 'archived' => []];
        foreach ($documents as $document) {
            if ($document->getArchived()) {
                [$year, $month] = explode('-', $date($document));
                $return['archived'][$year][$month][] = $document;
            } else {
                $return['open'][] = $document;
            }
        }
        krsort($return['archived']);
        return $return;
    }
}
