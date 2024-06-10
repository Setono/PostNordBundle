<?php

declare(strict_types=1);

namespace Setono\PostNordBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('setono_post_nord');
        $rootNode = $treeBuilder->getRootNode();

        /** @psalm-suppress UndefinedMethod,MixedMethodCall */
        $rootNode
            ->addDefaultsIfNotSet()
            ->children()
                ->scalarNode('api_key')
                    ->isRequired()
                    ->cannotBeEmpty()
                    ->info('The API key you have received from PostNord')
        ;

        return $treeBuilder;
    }
}
