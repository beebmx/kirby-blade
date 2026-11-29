<?php

use Beebmx\KirbyBlade\Application;
use Beebmx\KirbyBlade\Facades\Blade;
use Beebmx\KirbyBlade\Template;
use Kirby\Filesystem\Dir;

it('enables Blaze by default', function () {
    expect(kirbyApp()->option('beebmx.kirby-blade.blaze'))->toBeTrue();
});

it('renders the components marked with @blaze', function () {
    expect(render(kirbyApp(), 'blaze'))
        ->toContain('<button type="submit" class="btn primary">Blaze</button>')
        ->toContain('<div class="card"> <div class="card-header">Card header</div> <div class="card-body">Card body</div> </div>')
        ->toContain('<ul class="group"><li class="text-red">Aware item</li></ul>')
        ->toContain('<i class="icon icon-star"></i> <i class="icon icon-star"></i>')
        ->toContain('<span class="badge-folded">Folded</span>')
        ->toContain('<a href="http://example.com/about" class="link">About</a>')
        ->toContain('<h2 class="plain">Plain Blade</h2>');
});

it('escapes the bound attributes of the components marked with @blaze', function () {
    expect(render(kirbyApp(), 'blaze'))
        ->toContain('title="&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;">Unsafe</button>')
        ->not->toContain('<script>');
});

it('compiles the components marked with @blaze into functions', function () {
    kirbyApp();

    expect(compiledComponent('card'))
        ->toContain('function _')
        ->toContain('class="card-header"');
});

it('calls the components marked with @blaze as functions', function () {
    render(kirbyApp(), 'blaze');

    expect(compiledViewWith('$__blaze->pushData'))
        ->toContain('require $__blaze->compile(\''.fixtures('site/templates/components/blaze/card.blade.php').'\')')
        ->not->toContain('<x-blaze');
});

it('keeps the components without @blaze as Blade components', function () {
    render(kirbyApp(), 'blaze');

    expect(compiledViewWith('$__blaze->pushData'))
        ->toContain('Illuminate\\View\\AnonymousComponent::resolve')
        ->toContain("'view' => 'components.title'");
});

it('folds the components marked with @blaze(fold: true)', function () {
    render(kirbyApp(), 'blaze');

    expect(compiledViewWith('$__blaze->pushData'))
        ->toContain('<span class="badge-folded">Folded</span>');
});

it('memoizes the components marked with @blaze(memo: true)', function () {
    render(kirbyApp(), 'blaze');

    expect(compiledViewWith('$__blaze->pushData'))
        ->toContain('Memo::key(');
});

it('renders the same output with Blaze disabled', function () {
    expect(render(withoutBlaze(), 'blaze'))
        ->toBe(render(kirbyApp(), 'blaze'));
});

it('renders the components marked with @blaze with Blade when Blaze is disabled', function () {
    $output = render(withoutBlaze(), 'blaze');

    expect($output)
        ->toContain('<button type="submit" class="btn primary">Blaze</button>')
        ->not->toContain('@blaze')
        ->and(compiledViewWith('__blaze'))->toBeNull()
        ->and(compiledComponent('card'))->not->toContain('function _');
});

it('turns Blaze on and off without clearing the compiled views', function () {
    $blaze = render(kirbyApp(), 'blaze');

    expect(render(withoutBlaze(), 'blaze'))->toBe($blaze)
        ->and(render(kirbyApp(), 'blaze'))->toBe($blaze);
});

it('stores the views compiled with Blaze apart', function () {
    render(kirbyApp(), 'blaze');
    render(withoutBlaze(), 'blaze');

    $files = array_keys(compiledViews());

    expect(array_filter($files, fn ($file) => str_ends_with($file, '.blaze.php')))->not->toBeEmpty()
        ->and(array_filter($files, fn ($file) => ! str_ends_with($file, '.blaze.php')))->not->toBeEmpty();
});

it('renders the components marked with @blaze without an application namespace', function () {
    $index = temporarySite();
    file_put_contents($index.'/composer.json', '{"require": {"getkirby/cms": "*"}}');

    expect(render(kirbyApp(roots: ['index' => $index]), 'blaze'))
        ->toContain('<button type="submit" class="btn primary">Blaze</button>');
});

it('compiles the @blaze directive to nothing when Blaze is disabled', function () {
    withoutBlaze();

    expect(Blade::compileString('@blaze'))->toBe('')
        ->and(Blade::compileString('@blaze(memo: true)'))->toBe('');
});

it('renders the components marked with @blaze after the container is flushed', function () {
    // Like kirby-scheduler's `Schedule::destroy()`, which shares the container
    $kirby = kirbyApp();
    $blaze = render($kirby, 'blaze');

    Application::getInstance()->flush();
    Template::flush();
    Dir::remove(cachePath().'/views');

    expect(render($kirby, 'blaze'))->toBe($blaze);
});

describe('folding parameters', function () {
    it('renders the same output with and without Blaze', function () {
        expect(render(kirbyApp(), 'blaze-fold'))
            ->toBe('<div class="heading" data-level="3">Safe heading</div> <span class="badge-folded">Blaze Fold</span> <div class="panel">Unsafe slot</div> <div class="panel"></div>')
            ->toBe(render(withoutBlaze(), 'blaze-fold'));
    });

    it('folds the components with dynamic props marked as safe', function () {
        render(kirbyApp(), 'blaze-fold');

        expect(compiledViewWith('$__blaze->pushData'))
            ->toContain('<div class="heading" data-level=')
            ->toContain('[BlazeFolded]:{blaze.heading}')
            ->not->toContain('require $__blaze->compile(\''.fixtures('site/templates/components/blaze/heading.blade.php').'\')');
    });

    it("doesn't fold the components with dynamic props that aren't safe", function () {
        render(kirbyApp(), 'blaze-fold');

        expect(compiledViewWith('$__blaze->pushData'))
            ->toContain('require $__blaze->compile(\''.fixtures('site/templates/components/blaze/badge.blade.php').'\')')
            ->not->toContain('badge-folded');
    });

    it("doesn't fold the components with a slot marked as unsafe", function () {
        render(kirbyApp(), 'blaze-fold');

        expect(compiledViewWith('$__blaze->pushData'))
            ->toContain('require $__blaze->compile(\''.fixtures('site/templates/components/blaze/panel.blade.php').'\')')
            ->toContain('<div class="panel"></div>');
    });
});
