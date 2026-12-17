<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\DependencyInjection;

use Jawira\DoctrineDiagramBundle\Constants\Config as C;
use Jawira\DoctrineDiagramBundle\Constants\Converter;
use Jawira\DoctrineDiagramBundle\Constants\Fallback;
use Jawira\DoctrineDiagramBundle\Constants\Format;
use Jawira\DoctrineDiagramBundle\Constants\Info;
use Jawira\DoctrineDiagramBundle\Constants\Size;
use Jawira\DoctrineDiagramBundle\Service\Toolbox;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\AbstractExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/**
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2021-2026 Jawira Portugal
 */
class DoctrineDiagramExtension extends AbstractExtension
{
  public function configure(DefinitionConfigurator $definition): void
  {
    $definition->rootNode()
      ->children()
      ->append($this->erNode())
      ->append($this->classNode())
      ->append($this->convertNode())
      ->end()
    ;
  }

  /**
   * Every config option is exposed as a "doctrine_diagram.<section>.<option>" parameter.
   *
   * @param array{
   *    er: array{
   *      size: null|non-empty-string,
   *      filename: null|non-empty-string,
   *      theme: null|non-empty-string,
   *      connection: null|non-empty-string,
   *      include: null|list<string>,
   *      exclude: null|list<string>
   *    },
   *    class: array{
   *      size: null|non-empty-string,
   *      filename: null|non-empty-string,
   *      theme: null|non-empty-string,
   *      em: null|non-empty-string,
   *      include: null|list<string>,
   *      exclude: null|list<string>
   *    },
   *    convert: array{
   *      format: non-empty-string,
   *      converter: non-empty-string,
   *      jar: non-empty-string,
   *      server: non-empty-string
   *    }
   *  } $config
   */
  public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
  {
    $parameters = $container->parameters();
    foreach ($config as $section => $options) {
      foreach ($options as $option => $value) {
        $parameters->set(Toolbox::concat(C::ROOT, $section, $option), $value);
      }
    }

    $container->import('../Resources/config/services.php');
  }

  private function erNode(): ArrayNodeDefinition
  {
    $node = (new TreeBuilder(C::ER))->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->scalarNode(C::FILENAME)
      ->info(Info::FILE_NAME)
      ->defaultValue(Fallback::FILENAME_ER)
      ->end()
      ->enumNode(C::SIZE)
      ->info(Info::SIZE)
      ->values(Size::allSizes())
      ->defaultValue(Fallback::SIZE)
      ->end()
      ->scalarNode(C::THEME)
      ->info(Info::THEME)
      ->defaultValue(Fallback::THEME)
      ->end()
      ->scalarNode(C::CONNECTION)
      ->info(Info::CONNECTION)
      ->defaultValue(null)
      ->end()
      ->arrayNode(C::INCLUDE)
      ->info(Info::INCLUDE_ER)
      ->scalarPrototype()->end()
      ->end()
      ->arrayNode(C::EXCLUDE)
      ->info(Info::EXCLUDE_ER)
      ->scalarPrototype()->end()
      ->end()
      ->end()
    ;

    return $node;
  }

  private function classNode(): ArrayNodeDefinition
  {
    $node = (new TreeBuilder(C::CLASSN))->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->scalarNode(C::FILENAME)
      ->info(Info::FILE_NAME)
      ->defaultValue(Fallback::FILENAME_CLASS)
      ->end()
      ->enumNode(C::SIZE)
      ->info(Info::SIZE)
      ->values(Size::allSizes())
      ->defaultValue(Fallback::SIZE)
      ->end()
      ->scalarNode(C::THEME)
      ->info(Info::THEME)
      ->defaultValue(Fallback::THEME)
      ->end()
      ->scalarNode(C::EM)
      ->info(Info::EM)
      ->defaultValue(null)
      ->end()
      ->arrayNode(C::INCLUDE)
      ->info(Info::INCLUDE_CLASS)
      ->scalarPrototype()->end()
      ->end()
      ->arrayNode(C::EXCLUDE)
      ->info(Info::EXCLUDE_CLASS)
      ->scalarPrototype()->end()
      ->end()
      ->end()
    ;

    return $node;
  }

  private function convertNode(): ArrayNodeDefinition
  {
    $node = (new TreeBuilder(C::CONVERT))->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->enumNode(C::FORMAT)
      ->info(Info::FORMAT)
      ->values(Format::allFormats())
      ->defaultValue(Fallback::FORMAT)
      ->end()
      ->enumNode(C::CONVERTER)
      ->info(Info::CONVERTER)
      ->values(Converter::allConverter())
      ->defaultValue(Fallback::CONVERTER)
      ->end()
      ->scalarNode(C::JAR)
      ->info(Info::JAR)
      ->defaultValue(null)
      ->end()
      ->scalarNode(C::SERVER)
      ->info(Info::SERVER)
      ->defaultValue(Fallback::SERVER)
      ->end()
      ->end()
    ;

    return $node;
  }
}
