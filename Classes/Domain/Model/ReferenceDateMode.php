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
enum ReferenceDateMode: string
{
    case NONE = 'none';
    case OPTIONAL = 'optional';
    case REQUIRED = 'required';

    /**
     * Plugins created before this setting existed have no value: they keep working without reference date.
     */
    public static function fromSetting(mixed $value): self
    {
        return (is_string($value) ? self::tryFrom($value) : null) ?? self::NONE;
    }
}
