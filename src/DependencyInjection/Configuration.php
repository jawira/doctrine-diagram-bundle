<?php declare(strict_types=1);

namespace Jawira\DoctrineDiagramBundle\DependencyInjection;

use Jawira\DoctrineDiagramBundle\Constants\Config;
use Jawira\DoctrineDiagramBundle\Constants\Converter;
use Jawira\DoctrineDiagramBundle\Constants\Fallback;
use Jawira\DoctrineDiagramBundle\Constants\Info;
use Jawira\DoctrineDiagramBundle\Constants\Size;
use Jawira\DoctrineDiagramBundle\Constants\Format;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * @author  Jawira PORTUGAL
 * @copyright © 2021-2026 Jawira Portugal
 */
class Configuration implements ConfigurationInterface
{
  public function getConfigTreeBuilder(): TreeBuilder
  {
    $buildTree = new TreeBuilder(Config::ROOT);
    $rootNode = $buildTree->getRootNode();
    $rootNode->children()
      ->append($this->erNode())
      ->append($this->classNode())
      ->append($this->convertNode())
      ->end()
    ;

    return $buildTree;
  }

  private function classNode(): ArrayNodeDefinition
  {
    $treeBuilder = new TreeBuilder(Config::CLASSN);
    $node = $treeBuilder->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->scalarNode(Config::FILENAME)
      ->info(Info::FILE_NAME)
      ->defaultValue(Fallback::FILENAME_CLASS)
      ->end()
      ->enumNode(Config::SIZE)
      ->info(Info::SIZE)
      ->values(Size::allSizes())
      ->defaultValue(Fallback::SIZE)
      ->end()
      ->scalarNode(Config::THEME)
      ->info(Info::THEME)
      ->defaultValue(Fallback::THEME)
      ->end()
      ->scalarNode(Config::EM)
      ->info(Info::EM)
      ->defaultValue(null)
      ->end()
      ->arrayNode(Config::INCLUDE)
      ->info(Info::INCLUDE_CLASS)
      ->scalarPrototype()->end()
      ->end()
      ->arrayNode(Config::EXCLUDE)
      ->info(Info::EXCLUDE_CLASS)
      ->scalarPrototype()->end()
      ->end()
      ->end()
    ;

    return $node;
  }

  private function erNode(): ArrayNodeDefinition
  {
    $treeBuilder = new TreeBuilder(Config::ER);
    $node = $treeBuilder->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->scalarNode(Config::FILENAME)
      ->info(Info::FILE_NAME)
      ->defaultValue(Fallback::FILENAME_ER)
      ->end()
      ->enumNode(Config::SIZE)
      ->info(Info::SIZE)
      ->values(Size::allSizes())
      ->defaultValue(Fallback::SIZE)
      ->end()
      ->scalarNode(Config::THEME)
      ->info(Info::THEME)
      ->defaultValue(Fallback::THEME)
      ->end()
      ->scalarNode(Config::CONNECTION)
      ->info(Info::CONNECTION)
      ->defaultValue(null)
      ->end()
      ->arrayNode(Config::INCLUDE)
      ->info(Info::INCLUDE_ER)
      ->scalarPrototype()->end()
      ->end()
      ->arrayNode(Config::EXCLUDE)
      ->info(Info::EXCLUDE_ER)
      ->scalarPrototype()->end()
      ->end()
      ->end()
    ;

    return $node;
  }

  private function convertNode(): ArrayNodeDefinition
  {
    $treeBuilder = new TreeBuilder(Config::CONVERT);
    $node = $treeBuilder->getRootNode();

    $node->addDefaultsIfNotSet()
      ->children()
      ->enumNode(Config::FORMAT)
      ->info(Info::FORMAT)
      ->values(Format::allFormats())
      ->defaultValue(Fallback::FORMAT)
      ->end()
      ->enumNode(Config::CONVERTER)
      ->info(Info::CONVERTER)
      ->values(Converter::allConverter())
      ->defaultValue(Fallback::CONVERTER)
      ->end()
      ->scalarNode(Config::JAR)
      ->info(Info::JAR)
      ->defaultValue(null)
      ->end()
      ->scalarNode(Config::SERVER)
      ->info(Info::SERVER)
      ->defaultValue(Fallback::SERVER)
      ->end()
      ->end()
    ;

    return $node;
  }
}
