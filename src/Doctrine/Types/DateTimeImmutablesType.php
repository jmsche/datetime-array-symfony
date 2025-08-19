<?php

declare(strict_types=1);

namespace App\Doctrine\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\JsonType;

final class DateTimeImmutablesType extends JsonType
{
    /**
     * @param ?array $value
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform): mixed
    {
        if (null === $value) {
            return null;
        }

        if (!\is_array($value)) {
            throw ConversionException::conversionFailedInvalidType($value, 'array', ['array']);
        }

        $encoded = json_encode(array_map(static fn (\DateTimeImmutable $date): string => $date->format('c'), $value), \JSON_UNESCAPED_UNICODE);

        if (false === $encoded || json_last_error() !== \JSON_ERROR_NONE) {
            throw ConversionException::conversionFailedSerialization($value, 'json', json_last_error_msg());
        }

        return $encoded;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (\is_resource($value)) {
            $value = stream_get_contents($value);
        }

        \assert(\is_string($value));
        $jsonValue = json_decode($value, true);

        if (json_last_error() !== \JSON_ERROR_NONE) {
            throw ConversionException::conversionFailed($value, 'array');
        }

        return array_map(static fn (string $date): \DateTimeImmutable => new \DateTimeImmutable($date), $jsonValue);
    }

    public function getName(): string
    {
        return CustomTypes::DATETIME_IMMUTABLES;
    }
}
