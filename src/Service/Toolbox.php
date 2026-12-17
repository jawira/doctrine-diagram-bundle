<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Service;

use InvalidArgumentException;
use Jawira\DoctrineDiagramBundle\Constants\Format;
use ReflectionClass;
use Symfony\Component\Console\Input\InputInterface;
use UnexpectedValueException;

use function boolval;
use function implode;
use function in_array;
use function is_array;
use function is_string;
use function preg_match;
use function str_ends_with;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
class Toolbox
{
  /**
   * Will append extension to filename when required.
   */
  public function appendExtension(string $filename, string $extension): string
  {
    return str_ends_with($filename, ".{$extension}") ? $filename : "{$filename}.{$extension}";
  }

  /**
   * Tells if provided string is a wrapper.
   *
   * A wrapper starts with a protocol, for example "php://".
   *
   * @see https://www.php.net/manual/en/wrappers.php
   * @see https://www.php.net/manual/en/function.stream-wrapper-register.php
   */
  public function isWrapper(string $string): bool
  {
    return boolval(preg_match('#^[a-zA-Z0-9.+-]+://#', $string));
  }

  /**
   * Tells you if provided format is valid.
   */
  public function isValidFormat(string $format): bool
  {
    $reflectionClass = new ReflectionClass(Format::class);

    return in_array($format, $reflectionClass->getConstants(), true);
  }

  /**
   * Concatenate string using a dot.
   */
  public static function concat(string ...$params): string
  {
    return implode('.', $params);
  }

  /**
   * Read options that must be string.
   *
   * Null must be returned when option is not set.
   * Custom function to extract console options and make PHPStan happy!
   */
  public function readStringOrNullOption(InputInterface $input, string $optionName): ?string
  {
    $value = $input->getOption($optionName);

    return is_string($value) ? $value : null;
  }

  /**
   * Read a Symfony Console option that accepts multiple values.
   *
   * Symfony returns an empty array when an array option is not passed. This
   * method returns null instead, because null means "not set by the user, use
   * the value from the bundle configuration". An empty array is never returned.
   *
   * It also validates that every value is a string, which makes PHPStan happy.
   *
   * @return null|non-empty-array<string>
   */
  public function readArrayOrNullOption(InputInterface $input, string $optionName): ?array
  {
    $value = $input->getOption($optionName);
    // Symfony returns an empty array when an array option is not set
    if (null === $value || [] === $value) {
      return null;
    }
    is_array($value) or throw new InvalidArgumentException('Input value must be array');
    foreach ($value as $item) {
      is_string($item) or throw new UnexpectedValueException('Array element must be string');
    }

    /** @var non-empty-array<string> $value */
    return $value;
  }
}
