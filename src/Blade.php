<?php

namespace Beebmx\KirbyBlade;

use Beebmx\Blade\Blade as BladeProvider;
use Beebmx\KirbyBlade\Blaze\BlazeServiceProvider;
use Beebmx\KirbyBlade\View\ViewServiceProvider;
use Illuminate\Container\Container;
use Illuminate\Contracts\Container\Container as ContainerInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Facade;
use Illuminate\View\Compilers\BladeCompiler;

class Blade extends BladeProvider
{
    protected $container;

    protected $factory;

    protected $compiler;

    public function __construct($viewPaths, string $cachePath, ?ContainerInterface $container = null)
    {
        $this->container = $container ?: Container::getInstance();
        Container::setInstance($this->container);

        if (! $this->container->has('blade.compiler') || ! $this->container->has('view')) {
            $this->setupContainer((array) $viewPaths, $cachePath);
            (new ViewServiceProvider($this->container))->register();
        }

        $this->factory = $this->container->get('view');
        $this->compiler = $this->container->get('blade.compiler');
    }

    protected function setupContainer(array $viewPaths, string $cachePath, string $basePath = ''): void
    {
        parent::setupContainer($viewPaths, $cachePath, $basePath);

        // The facades (used by Blaze) may still hold the instances of a previous or
        // flushed container (like after kirby-scheduler's `Schedule::destroy()`)
        Facade::clearResolvedInstances();

        $this->container->instance('config', $this->container->make('config'));
        $this->container->instance('events', $this->container->make('events'));

        $this->container['config']->set(
            'view.compiled_extension',
            BlazeServiceProvider::enabled() ? 'blaze.php' : 'php',
        );
    }

    public function make($view, $data = [], $mergeData = []): View
    {
        return $this->factory->make($view, $data, $mergeData);
    }

    public function file($path, $data = [], $mergeData = []): View
    {
        return $this->factory->file($path, $data, $mergeData);
    }

    public function compiler(): BladeCompiler
    {
        return $this->compiler;
    }

    public function container(): ContainerInterface
    {
        return $this->container;
    }
}
