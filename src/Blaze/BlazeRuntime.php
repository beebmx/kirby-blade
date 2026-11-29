<?php

namespace Beebmx\KirbyBlade\Blaze;

use Illuminate\Container\Container;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\Compilers\BladeCompiler;
use Livewire\Blaze\BladeService;
use Livewire\Blaze\Debugger\Debugger;
use Livewire\Blaze\Runtime\BlazeRuntime as BlazeBlazeRuntime;

class BlazeRuntime extends BlazeBlazeRuntime
{
    public function __construct(Factory $env, Debugger $debugger, BladeCompiler $compiler, BladeService $blade)
    {
        $this->env = $env;
        $this->debugger = $debugger;
        $this->compiler = $compiler;
        $this->blade = $blade;

        unset($this->app);
    }

    public function __get(string $name): mixed
    {
        return $name === 'app'
            ? Container::getInstance()
            : parent::__get($name);
    }
}
