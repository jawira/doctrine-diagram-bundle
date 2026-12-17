<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\Tests\Command;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\ClassMetadataFactory;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use Jawira\DoctrineDiagramBundle\DependencyInjection\DoctrineDiagramExtension;
use Jawira\DoctrineDiagramBundle\Tests\Fixture\Apple;
use Jawira\DoctrineDiagramBundle\Tests\Fixture\Banana;
use Jawira\DoctrineDiagramBundle\Tests\Fixture\Cherry;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\ContainerBuilder;

use function array_filter;
use function array_map;
use function array_values;
use function bin2hex;
use function file_get_contents;
use function is_file;
use function random_bytes;
use function str_contains;
use function sys_get_temp_dir;
use function unlink;

/**
 * Values from config file must be used when `--include` and `--exclude` are not set, otherwise options have priority.
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
#[CoversNothing]
class IncludeExcludeTest extends TestCase
{
  private const NAMES = ['Apple', 'Banana', 'Cherry'];

  private string $filename;

  protected function setUp(): void
  {
    $this->filename = sys_get_temp_dir().'/doctrine-diagram-'.bin2hex(random_bytes(8)).'.puml';
  }

  protected function tearDown(): void
  {
    if (is_file($this->filename)) {
      unlink($this->filename);
    }
  }

  /**
   * @param array<string, string[]> $config   Values from doctrine_diagram.yaml
   * @param array<string, string[]> $options  Command line options
   * @param string[]                $expected Elements present in the diagram
   */
  #[DataProvider('filterProvider')]
  public function testErCommand(array $config, array $options, array $expected): void
  {
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    foreach (self::NAMES as $name) {
      $connection->executeStatement("CREATE TABLE {$name} (id INTEGER PRIMARY KEY)");
    }
    $doctrine = self::createStub(ManagerRegistry::class);
    $doctrine->method('getConnection')->willReturn($connection);

    $puml = $this->runDiagramCommand('er', $doctrine, $config, $options);

    self::assertSame($expected, $this->findNames($puml));
  }

  /**
   * @param array<string, string[]> $config   Values from doctrine_diagram.yaml
   * @param array<string, string[]> $options  Command line options
   * @param string[]                $expected Elements present in the diagram
   */
  #[DataProvider('filterProvider')]
  public function testClassCommand(array $config, array $options, array $expected): void
  {
    $metadataFactory = self::createStub(ClassMetadataFactory::class);
    $metadataFactory->method('getAllMetadata')->willReturn(array_map($this->createMetadata(...), [Apple::class, Banana::class, Cherry::class]));
    $entityManager = self::createStub(EntityManagerInterface::class);
    $entityManager->method('getMetadataFactory')->willReturn($metadataFactory);
    $doctrine = self::createStub(ManagerRegistry::class);
    $doctrine->method('getManager')->willReturn($entityManager);

    $puml = $this->runDiagramCommand('class', $doctrine, $config, $options);

    self::assertSame($expected, $this->findNames($puml));
  }

  /**
   * Wildcards are used to match table names and fully qualified class names.
   *
   * @return iterable<string, array{array<string, string[]>, array<string, string[]>, string[]}>
   */
  public static function filterProvider(): iterable
  {
    yield 'no filters' => [[], [], ['Apple', 'Banana', 'Cherry']];

    yield 'exclude from config' => [['exclude' => ['*Apple']], [], ['Banana', 'Cherry']];

    yield 'include from config' => [['include' => ['*Apple']], [], ['Apple']];

    yield 'exclude option has priority' => [['exclude' => ['*Apple']], ['--exclude' => ['*Banana']], ['Apple', 'Cherry']];

    yield 'include option has priority' => [['include' => ['*Apple']], ['--include' => ['*Banana']], ['Banana']];

    yield 'include option keeps exclude from config' => [
      ['exclude' => ['*Apple']],
      ['--include' => ['*Apple', '*Banana']],
      ['Banana'],
    ];
  }

  /**
   * Load the bundle's services with the provided config, and then execute the command.
   *
   * @param array<string, string[]> $config
   * @param array<string, string[]> $options
   */
  private function runDiagramCommand(string $type, ManagerRegistry $doctrine, array $config, array $options): string
  {
    $config += ['size' => 'mini', 'filename' => $this->filename];

    $container = new ContainerBuilder();
    $container->setParameter('kernel.project_dir', sys_get_temp_dir());
    $container->setParameter('kernel.build_dir', sys_get_temp_dir());
    $container->setParameter('kernel.environment', 'test');
    $container->set('doctrine', $doctrine);
    (new DoctrineDiagramExtension())->load([[$type => $config, 'convert' => ['format' => 'puml']]], $container);

    $command = $container->get("jawira.doctrine_diagram.{$type}_command");
    self::assertInstanceOf(Command::class, $command);
    $tester = new CommandTester($command);
    $tester->execute($options);
    $tester->assertCommandIsSuccessful();

    return (string) file_get_contents($this->filename);
  }

  /**
   * @param class-string $className
   *
   * @return ClassMetadata<object>
   */
  private function createMetadata(string $className): ClassMetadata
  {
    $metadata = new ClassMetadata($className);
    $metadata->initializeReflection(new RuntimeReflectionService());

    return $metadata;
  }

  /**
   * @return string[]
   */
  private function findNames(string $puml): array
  {
    return array_values(array_filter(self::NAMES, static fn (string $name): bool => str_contains($puml, $name)));
  }
}
