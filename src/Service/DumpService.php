<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Service;

use function file_put_contents;

/**
 * Save the diagram into a file.
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
class DumpService
{
  public function __construct(
    private readonly Toolbox $toolbox,
    private readonly string $erFilename,
    private readonly string $classFilename,
    private readonly string $format,
  ) {}

  /**
   * @param string      $content  the content to write into the file
   * @param null|string $filename Target file name. This can be a path, {@see Filesystem} is able to handle it.
   * @param null|string $format   target file extension
   *
   * @return string the filename with the current extension
   */
  public function dumpErDiagram(string $content, ?string $filename, ?string $format): string
  {
    // Fallback values from doctrine_diagram.yaml
    $filename ??= $this->erFilename;

    return $this->dumpDiagram($content, $filename, $format);
  }

  public function dumpClassDiagram(string $content, ?string $filename, ?string $format): string
  {
    // Fallback values from doctrine_diagram.yaml
    $filename ??= $this->classFilename;

    return $this->dumpDiagram($content, $filename, $format);
  }

  /**
   * Dump the image into a file.
   *
   * @param string      $content  the content to write into the file
   * @param string      $filename Target file name. This can be a path, {@see Filesystem} is able to handle it.
   * @param null|string $format   target file extension
   */
  private function dumpDiagram(string $content, string $filename, ?string $format): string
  {
    // Fallback values from doctrine_diagram.yaml
    $format ??= $this->format;

    if (!$this->toolbox->isWrapper($filename)) {
      $filename = $this->toolbox->appendExtension($filename, $format);
    }
    file_put_contents($filename, $content);

    return $filename;
  }
}
