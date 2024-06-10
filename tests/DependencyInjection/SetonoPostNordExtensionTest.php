<?php

declare(strict_types=1);

namespace Tests\Setono\PostNordBundle\DependencyInjection;

use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use Setono\PostNord\Client\Client;
use Setono\PostNord\Client\ClientInterface;
use Setono\PostNordBundle\DependencyInjection\SetonoPostNordExtension;

final class SetonoPostNordExtensionTest extends AbstractExtensionTestCase
{
    protected function getContainerExtensions(): array
    {
        return [new SetonoPostNordExtension()];
    }

    protected function getMinimalConfiguration(): array
    {
        return ['api_key' => 'api key'];
    }

    /**
     * @test
     */
    public function after_loading_the_correct_parameter_has_been_set(): void
    {
        $this->load();

        $this->assertContainerBuilderHasParameter('setono_post_nord.api_key', 'api key');
    }

    /**
     * @test
     */
    public function after_loading_the_services_exist(): void
    {
        $this->load();

        $this->assertContainerBuilderHasService('setono_post_nord.client', Client::class);
    }

    /**
     * @test
     */
    public function after_loading_the_aliases_exist(): void
    {
        $this->load();

        $this->assertContainerBuilderHasAlias(ClientInterface::class, 'setono_post_nord.client');
    }
}
