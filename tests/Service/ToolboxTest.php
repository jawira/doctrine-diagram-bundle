<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Tests\Service;

use InvalidArgumentException;
use Jawira\DoctrineDiagramBundle\Service\Toolbox;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;
use UnexpectedValueException;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
#[CoversClass(Toolbox::class)]
class ToolboxTest extends TestCase
{
  #[DataProvider('appendExtensionProvider')]
  public function testAppendExtension(string $filename, string $extension, string $expected): void
  {
    self::assertSame($expected, (new Toolbox())->appendExtension($filename, $extension));
  }

  /**
   * @return iterable<string, array{string, string, string}>
   */
  public static function appendExtensionProvider(): iterable
  {
    yield 'extension is missing' => ['diagram', 'svg', 'diagram.svg'];

    yield 'extension already present' => ['diagram.svg', 'svg', 'diagram.svg'];

    yield 'another extension' => ['diagram.png', 'svg', 'diagram.png.svg'];

    yield 'ends with extension but without dot' => ['mysvg', 'svg', 'mysvg.svg'];

    yield 'extension in the middle' => ['diagram.svg.old', 'svg', 'diagram.svg.old.svg'];

    yield 'with directory' => ['docs/diagram', 'puml', 'docs/diagram.puml'];
  }

  #[DataProvider('isWrapperProvider')]
  public function testIsWrapper(string $string, bool $expected): void
  {
    self::assertSame($expected, (new Toolbox())->isWrapper($string));
  }

  /**
   * @return iterable<string, array{string, bool}>
   */
  public static function isWrapperProvider(): iterable
  {
    yield 'php' => ['php://stdout', true];

    yield 'file' => ['file:///tmp/diagram.svg', true];

    yield 'protocol with symbols' => ['my-app.v2+zip://diagram', true];

    yield 'empty string' => ['', false];

    yield 'filename' => ['diagram.svg', false];

    yield 'absolute path' => ['/tmp/diagram.svg', false];

    yield 'windows path' => ['C:\diagram.svg', false];

    yield 'missing protocol' => ['://stdout', false];

    yield 'missing slash' => ['php:/stdout', false];

    yield 'protocol is not at the beginning' => ['/tmp/php://stdout', false];
  }

  #[DataProvider('isValidFormatProvider')]
  public function testIsValidFormat(string $format, bool $expected): void
  {
    self::assertSame($expected, (new Toolbox())->isValidFormat($format));
  }

  /**
   * @return iterable<string, array{string, bool}>
   */
  public static function isValidFormatProvider(): iterable
  {
    yield 'puml' => ['puml', true];

    yield 'svg' => ['svg', true];

    yield 'png' => ['png', true];

    yield 'unknown format' => ['gif', false];

    yield 'uppercase' => ['SVG', false];

    yield 'empty string' => ['', false];
  }

  /**
   * @param string[] $params
   */
  #[DataProvider('concatProvider')]
  public function testConcat(array $params, string $expected): void
  {
    self::assertSame($expected, Toolbox::concat(...$params));
  }

  /**
   * @return iterable<string, array{string[], string}>
   */
  public static function concatProvider(): iterable
  {
    yield 'no params' => [[], ''];

    yield 'one param' => [['foo'], 'foo'];

    yield 'many params' => [['foo', 'bar', 'baz'], 'foo.bar.baz'];
  }

  /**
   * @param array<string, string> $parameters
   */
  #[DataProvider('stringOptionProvider')]
  public function testReadStringOrNullOption(array $parameters, ?string $expected): void
  {
    $option = new InputOption('size', null, InputOption::VALUE_REQUIRED);
    $input = new ArrayInput($parameters, new InputDefinition([$option]));

    self::assertSame($expected, (new Toolbox())->readStringOrNullOption($input, 'size'));
  }

  /**
   * @return iterable<string, array{array<string, string>, null|string}>
   */
  public static function stringOptionProvider(): iterable
  {
    yield 'option not set' => [[], null];

    yield 'with value' => [['--size' => 'mini'], 'mini'];

    yield 'empty string' => [['--size' => ''], ''];
  }

  public function testReadStringOrNullOptionIgnoresNonStringValue(): void
  {
    $option = new InputOption('force', null, InputOption::VALUE_NONE);
    $input = new ArrayInput(['--force' => true], new InputDefinition([$option]));

    self::assertNull((new Toolbox())->readStringOrNullOption($input, 'force'));
  }

  /**
   * @param array<string, string[]> $parameters
   * @param null|string[]           $expected
   */
  #[DataProvider('arrayOptionProvider')]
  public function testReadArrayOrNullOption(array $parameters, ?array $expected): void
  {
    $option = new InputOption('exclude', null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY);
    $input = new ArrayInput($parameters, new InputDefinition([$option]));

    self::assertSame($expected, (new Toolbox())->readArrayOrNullOption($input, 'exclude'));
  }

  /**
   * @return iterable<string, array{array<string, string[]>, null|string[]}>
   */
  public static function arrayOptionProvider(): iterable
  {
    yield 'option not set' => [[], null];

    yield 'one value' => [['--exclude' => ['foo']], ['foo']];

    yield 'many values' => [['--exclude' => ['foo', 'bar']], ['foo', 'bar']];
  }

  public function testReadArrayOrNullOptionReturnsNullWhenValueIsNull(): void
  {
    $option = new InputOption('size', null, InputOption::VALUE_REQUIRED);
    $input = new ArrayInput([], new InputDefinition([$option]));

    self::assertNull((new Toolbox())->readArrayOrNullOption($input, 'size'));
  }

  public function testReadArrayOrNullOptionThrowsWhenValueIsNotArray(): void
  {
    $option = new InputOption('size', null, InputOption::VALUE_REQUIRED);
    $input = new ArrayInput(['--size' => 'mini'], new InputDefinition([$option]));

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('Input value must be array');

    (new Toolbox())->readArrayOrNullOption($input, 'size');
  }

  public function testReadArrayOrNullOptionThrowsWhenElementIsNotString(): void
  {
    $option = new InputOption('exclude', null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY);
    $input = new ArrayInput(['--exclude' => ['foo', 123]], new InputDefinition([$option]));

    $this->expectException(UnexpectedValueException::class);
    $this->expectExceptionMessage('Array element must be string');

    (new Toolbox())->readArrayOrNullOption($input, 'exclude');
  }
}
