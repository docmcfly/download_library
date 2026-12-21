<?php
declare(strict_types=1);
namespace Cylancer\CyDownloadLibrary\Domain\Model;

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
enum LinkTarget: string
{
    case SAME_WINDOW = 'self';
    case NEW_TAB = 'blank';

    /**
     * Plugins created before this setting existed have no value: their links open in the same window as before.
     */
    public static function fromSetting(mixed $value): self
    {
        return (is_string($value) ? self::tryFrom($value) : null) ?? self::SAME_WINDOW;
    }

    /**
     * Attributes for the links to the documents.
     *
     * @return array<string, string>
     */
    public function linkAttributes(): array
    {
        return match ($this) {
            self::SAME_WINDOW => [],
            self::NEW_TAB => ['target' => '_blank', 'rel' => 'noopener'],
        };
    }
}
