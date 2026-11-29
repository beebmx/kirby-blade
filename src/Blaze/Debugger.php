<?php

namespace Beebmx\KirbyBlade\Blaze;

use Livewire\Blaze\BladeService;
use Livewire\Blaze\Debugger\Debugger as BlazeDebugger;

class Debugger extends BlazeDebugger
{
    public function __construct(BladeService $blade)
    {
        $this->blade = $blade;
    }
}
