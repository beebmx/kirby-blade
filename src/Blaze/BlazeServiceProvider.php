<?php

namespace Beebmx\KirbyBlade\Blaze;

use Illuminate\Contracts\View\Factory as FactoryContract;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory;
use Kirby\Cms\App as Kirby;
use Livewire\Blaze\BladeService as BlazeBladeService;
use Livewire\Blaze\BlazeServiceProvider as ServiceProvider;
use Livewire\Blaze\Debugger\Debugger as BlazeDebugger;
use Livewire\Blaze\Runtime\BlazeRuntime as BlazeBlazeRuntime;

class BlazeServiceProvider extends ServiceProvider
{
    public static function enabled(): bool
    {
        return Kirby::instance()->option('beebmx.kirby-blade.blaze', true) === true;
    }

    public function register(): void
    {
        parent::register();

        $this->app->alias('view', Factory::class);
        $this->app->alias('view', FactoryContract::class);
        $this->app->alias('blade.compiler', BladeCompiler::class);

        $this->app->singleton(BlazeBladeService::class, BladeService::class);
        $this->app->singleton(BlazeBlazeRuntime::class, BlazeRuntime::class);
        $this->app->singleton(BlazeDebugger::class, Debugger::class);
    }

    protected function registerConfig(): void
    {
        $this->app['config']->set('blaze', [
            'enabled' => true,
            'debug' => false,
        ]);
    }

    public function boot(): void
    {
        $this->registerBlazeDirectives();
        $this->registerViewComposer();
        $this->registerBladeMacros();
        $this->interceptBladeCompilation();
    }

    public function registerDirectives(): void
    {
        $this->registerBlazeDirectives();
    }
}
