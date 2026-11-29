<?php

namespace Beebmx\KirbyBlade\Blaze;

use Beebmx\KirbyBlade\View\Compiler\ComponentTagCompiler;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory;
use Livewire\Blaze\BladeService as BlazeBladeService;
use RuntimeException;

class BladeService extends BlazeBladeService
{
    public function __construct(BladeCompiler $compiler, Factory $view)
    {
        parent::__construct($compiler, $view);

        $this->tagCompiler = new ComponentTagCompiler(
            $compiler->getClassComponentAliases(),
            $compiler->getClassComponentNamespaces(),
            $compiler,
        );
    }

    public function earliestPreCompilationHook(callable $callback): void
    {
        $this->compiler->prepareStringsForCompilationUsing(
            fn ($input) => $callback($input, $this->compiler->getPath())
        );
    }

    protected function hasClassBasedComponent(string $name): bool
    {
        try {
            return parent::hasClassBasedComponent($name);
        } catch (RuntimeException) {
            return false;
        }
    }
}
