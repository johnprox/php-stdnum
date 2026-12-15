<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Integration\SymfonyApplication;

use Stdnum\RO\Cnp\Symfony\StdnumRoCnpBundle;
use Stdnum\Symfony\StdnumBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

final class Kernel extends BaseKernel
{
    public function __construct(
        private readonly string $bundleMode = 'new',
        private readonly ?bool $translation = false,
        private readonly string $locale = 'en',
        private readonly bool $overrides = false,
        private readonly bool $forms = false,
        private readonly bool $serializer = false,
        private readonly bool $stdnumSerializer = true,
        private readonly ?bool $overrideBundleFirst = null,
    ) {
        parent::__construct('test', true);
        (new Filesystem())->mkdir($this->getProjectDir().'/config');
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        if ($this->overrideBundleFirst !== null) {
            require_once __DIR__.'/application/OverrideBundle.php';
        }
        if ($this->overrideBundleFirst === true) {
            yield new OverrideBundle();
        }
        if ($this->bundleMode === 'old' || $this->bundleMode === 'both') {
            yield new StdnumRoCnpBundle();
        }
        if ($this->bundleMode === 'new' || $this->bundleMode === 'both' || $this->bundleMode === 'both-new-first') {
            yield new StdnumBundle();
        }
        if ($this->bundleMode === 'both-new-first') {
            yield new StdnumRoCnpBundle();
        }
        if ($this->overrideBundleFirst === false) {
            yield new OverrideBundle();
        }
    }

    private function translationMode(): string
    {
        $mode = $this->translation === null ? 'implicit' : ($this->translation ? 'translated' : 'plain');

        return $mode.match ($this->overrideBundleFirst) {
            true => '_app_first',
            false => '_app_last',
            null => '',
        };
    }

    public function getCacheDir(): string
    {
        $base = getenv('STDNUM_SYMFONY_ENV') ?: sys_get_temp_dir();

        return $base.'/var/cache/'.PHP_VERSION_ID.'/'.getmypid().'/'.$this->bundleMode.'-'.$this->translationMode().'-'.$this->locale.'-'.($this->overrides ? 'overrides' : 'defaults').'-'.($this->forms ? 'forms' : 'validation').'-'.($this->serializer ? 'serializer' : 'no_serializer').'-'.($this->stdnumSerializer ? 'enabled' : 'disabled');
    }

    public function getLogDir(): string
    {
        return $this->getCacheDir().'/logs';
    }

    public function getProjectDir(): string
    {
        $base = getenv('STDNUM_SYMFONY_ENV') ?: sys_get_temp_dir();

        return $base.'/var/project/'.PHP_VERSION_ID.'/'.getmypid().'/'.$this->getContainerClass();
    }

    protected function getContainerClass(): string
    {
        // Symfony caches a compiled class by name within the PHP process. Each
        // fixture configuration needs its own class, as well as its own files.
        return parent::getContainerClass().'_'.str_replace('-', '_', $this->bundleMode)
            .'_'.$this->translationMode().'_'.$this->locale.'_'.($this->overrides ? 'overrides' : 'defaults').'_'.($this->forms ? 'forms' : 'validation').'_'.($this->serializer ? 'serializer' : 'no_serializer').'_'.($this->stdnumSerializer ? 'enabled' : 'disabled');
    }

    protected function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new class () implements CompilerPassInterface {
            public function process(ContainerBuilder $container): void
            {
                $resources = $container->hasDefinition('translator.default')
                    ? $container->getDefinition('translator.default')->getArgument(4)['resource_files'] ?? []
                    : [];
                $container->setParameter('stdnum_test.translation_files', $resources);
                $tags = [];
                foreach ($container->findTaggedServiceIds('validator.constraint_validator') as $id => $attributes) {
                    if (str_starts_with($id, 'Stdnum\\')) {
                        $tags[$id] = count($attributes);
                    }
                }
                ksort($tags);
                $container->setParameter('stdnum_test.validator_tags', $tags);
                $formTags = $container->findTaggedServiceIds('form.type');
                $container->setParameter('stdnum_test.form_tag_count', count($formTags[\Stdnum\Symfony\Form\Type\IdentifierType::class] ?? []));
                $container->setParameter('stdnum_test.serializer_tags', $container->findTaggedServiceIds('serializer.normalizer'));
                $container->setParameter('stdnum_test.identifier_normalizer_loaded', class_exists(\Stdnum\Symfony\Serializer\IdentifierNormalizer::class, false));
            }
        });
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $translation = $this->translation;
        $locale = $this->locale;
        $overrides = $this->overrides;
        $forms = $this->forms;
        $serializer = $this->serializer;
        $stdnumSerializer = $this->stdnumSerializer;
        $genericBundle = $this->bundleMode !== 'old';
        $loader->load(static function (ContainerBuilder $container) use ($translation, $locale, $overrides, $forms, $serializer, $stdnumSerializer, $genericBundle): void {
            $framework = [
                'secret' => 'disposable-framework-fixture',
                'default_locale' => $locale,
                'http_method_override' => false,
                'validation' => ['enabled' => true, 'enable_attributes' => true],
            ];
            if ($translation !== null) {
                $framework['translator'] = ['enabled' => $translation, 'fallbacks' => ['en']];
            }
            if ($overrides) {
                $framework['translator']['paths'] = [__DIR__.'/overrides'];
            }
            if ($forms) {
                $framework['form'] = ['enabled' => true];
                $container->loadFromExtension('stdnum', ['forms' => true]);
            }
            if ($serializer) {
                $framework['serializer'] = ['enabled' => true];
                if ($genericBundle) {
                    $container->loadFromExtension('stdnum', ['serializer' => ['enabled' => $stdnumSerializer]]);
                }
                $container->setAlias('stdnum_test.serializer', 'serializer')->setPublic(true);
            }
            $container->loadFromExtension('framework', $framework);
            $container->setAlias('stdnum_test.validator', 'validator')->setPublic(true);
            if ($forms) {
                $container->setAlias('stdnum_test.form_factory', 'form.factory')->setPublic(true);
            }
            if ($translation) {
                $container->setAlias('stdnum_test.translator', 'translator')->setPublic(true);
            }
        });
    }
}
