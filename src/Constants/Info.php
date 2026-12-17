<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Constants;

/**
 * All descriptions for configuration flags and config files.
 *
 * Do not use console tags (e.g. `<info>`) in constants used by the bundle
 * configuration, because `bin/console config:dump-reference doctrine_diagram`
 * prints them verbatim instead of rendering them. Tags are allowed in HELP and
 * CREDITS since these constants are only used by console commands.
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
class Info
{
  public const FILE_NAME = 'Destination file name, the extension is added automatically.';
  public const FORMAT = 'Diagram format ('.Format::SVG.', '.Format::PNG.' or '.Format::PUML.').';
  public const SIZE = 'Diagram size ('.Size::MINI.', '.Size::MIDI.' or '.Size::MAXI.').';
  public const CONVERTER = 'How to convert puml to svg or png ('.Converter::AUTO.', '.Converter::JAR.' or '.Converter::SERVER.'), '.Converter::AUTO.' tries a local PlantUML first, then the server.';
  public const SERVER = 'PlantUML server URL, used to convert puml diagrams to svg or png.';
  public const JAR = 'Path to plantuml.jar, when omitted common locations are checked.';
  public const CONNECTION = 'Doctrine connection to use, the default one is used when omitted.';
  public const EM = 'Entity Manager to use, the default one is used when omitted.';
  public const THEME = 'Theme name, this will change colors and style.';
  public const INCLUDE_ER = 'Tables and views to include in the diagram, wildcards * and ? are allowed.';
  public const EXCLUDE_ER = 'Tables and views to exclude from the diagram, wildcards * and ? are allowed.';
  public const INCLUDE_CLASS = 'Classes to include in the diagram (with namespace), wildcards * and ? are allowed.';
  public const EXCLUDE_CLASS = 'Classes to exclude from the diagram (with namespace), wildcards * and ? are allowed.';
  public const HELP = <<<'HELP'
    <comment>THEMES</comment>
    Well-known themes: <info>amiga</info>, <info>blueprint</info>, <info>cerulean</info>, <info>crt-amber</info>, <info>crt-green</info>, <info>cyborg</info>, <info>lightgray</info>, <info>plain</info>, <info>silver</info>, <info>vibrant</info>.
    Please note that the availability of themes may vary depending on the specific version of PlantUML being used to render the diagrams.
    More about PlantUML themes: https://plantuml.com/theme

    <comment>FORMATS</comment>
    Use PlantUML format <info>puml</info> if you are experiencing problems when creating a diagram.
    Unlike <info>png</info> and <info>svg</info>, <info>puml</info> doesn't require PlantUML or a remote server.
    HELP;
  public const CREDITS = '<info>Doctrine Diagram Bundle</info> by <info>Jawira Portugal</info>';
}
