<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Constants;

/**
 * All different versions for a Diagram.
 *
 * Must match values from {@see \Jawira\DoctrineDiagramContracts\Size}.
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
class Size
{
  public const MINI = 'mini';
  public const MIDI = 'midi';
  public const MAXI = 'maxi';

  /**
   * @return string[]
   */
  public static function allSizes(): array
  {
    return [Size::MINI, Size::MIDI, Size::MAXI];
  }
}
