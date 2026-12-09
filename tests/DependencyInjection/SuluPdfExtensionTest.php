<?php

declare(strict_types=1);

namespace Manuxi\SuluPdfBundle\Tests\DependencyInjection;

use Manuxi\SuluPdfBundle\DependencyInjection\SuluPdfExtension;
use Manuxi\SuluPdfBundle\Profile\EventProfile;
use Manuxi\SuluPdfBundle\Profile\ExcerptProfile;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SuluPdfExtensionTest extends TestCase
{
    /**
     * @param array<string, mixed> $config
     * @param array<string, string> $bundles
     */
    private function load(array $config, array $bundles = []): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', $bundles);
        (new SuluPdfExtension())->load([$config], $container);

        return $container;
    }

    public function testBundledProfilesAreRegisteredWithTheirExcerptSwitches(): void
    {
        $container = $this->load(['excerpt' => ['pages' => true, 'articles' => true]]);

        $this->assertTrue($container->hasDefinition(ExcerptProfile::class . '.pages'));
        $this->assertTrue($container->hasDefinition(ExcerptProfile::class . '.articles'));
    }

    public function testEnabledFalseSwitchesTheBundledPageProfileOff(): void
    {
        $container = $this->load([
            'excerpt' => ['pages' => true, 'articles' => true],
            'profiles' => ['pages' => ['enabled' => false]],
        ]);

        $this->assertFalse($container->hasDefinition(ExcerptProfile::class . '.pages'));
        $this->assertTrue($container->hasDefinition(ExcerptProfile::class . '.articles'));
    }

    public function testEnabledFalseSwitchesTheBundledArticleProfileOff(): void
    {
        $container = $this->load([
            'excerpt' => ['pages' => true, 'articles' => true],
            'profiles' => ['articles' => ['enabled' => false]],
        ]);

        $this->assertFalse($container->hasDefinition(ExcerptProfile::class . '.articles'));
        $this->assertTrue($container->hasDefinition(ExcerptProfile::class . '.pages'));
    }

    public function testRulesWithoutEnabledKeepTheProfile(): void
    {
        $container = $this->load([
            'excerpt' => ['pages' => true],
            'profiles' => ['pages' => ['rules' => []]],
        ]);

        $this->assertTrue($container->hasDefinition(ExcerptProfile::class . '.pages'));
    }

    public function testTheEventProfileStillGetsEnabledAsArgument(): void
    {
        $container = $this->load(['profiles' => ['events' => ['enabled' => false]]], ['SuluEventBundle' => 'X']);

        $this->assertTrue($container->hasDefinition(EventProfile::class));
        $this->assertFalse($container->getDefinition(EventProfile::class)->getArgument(2));
    }
}
