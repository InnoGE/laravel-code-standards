<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rector;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;

final class FacadeToHelperRector extends AbstractRector implements ConfigurableRectorInterface
{
    public const array HELPERS = [
        'Illuminate\Support\Facades\Auth' => 'auth',
        'Illuminate\Support\Facades\Cache' => 'cache',
        'Illuminate\Support\Facades\Config' => 'config',
        'Illuminate\Support\Facades\Cookie' => 'cookie',
        'Illuminate\Support\Facades\Lang' => 'trans',
        'Illuminate\Support\Facades\Log' => 'logger',
        'Illuminate\Support\Facades\Redirect' => 'redirect',
        'Illuminate\Support\Facades\Request' => 'request',
        'Illuminate\Support\Facades\Response' => 'response',
        'Illuminate\Support\Facades\Session' => 'session',
        'Illuminate\Support\Facades\URL' => 'url',
        'Illuminate\Support\Facades\Validator' => 'validator',
        'Illuminate\Support\Facades\View' => 'view',
        'Illuminate\Support\Str' => 'str',
    ];

    private const array TEST_METHODS = ['fake', 'spy', 'partialMock', 'shouldReceive', 'shouldHaveReceived', 'shouldNotHaveReceived', 'expects', 'swap', 'getFacadeRoot', 'clearResolvedInstances'];

    /** @var array<string, string> */
    private array $helpers = self::HELPERS;

    /** @param  array<string, string>  $configuration */
    public function configure(array $configuration): void
    {
        $this->helpers = $configuration;
    }

    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof StaticCall || ! $node->name instanceof Identifier) {
            return null;
        }

        $class = $this->getName($node->class);
        $method = $node->name->toString();
        $helper = $this->helpers[$class] ?? null;

        if ($class === null || $helper === null || in_array($method, self::TEST_METHODS, true) || $this->isDeclaredOnTheFacade($class, $method)) {
            return null;
        }

        return new MethodCall(new FuncCall(new Name($helper)), $method, $node->args);
    }

    /** Methods a facade declares itself, like Cookie::get(), do not exist on the object its helper returns. */
    private function isDeclaredOnTheFacade(string $class, string $method): bool
    {
        return is_subclass_of($class, 'Illuminate\Support\Facades\Facade') && method_exists($class, $method);
    }
}
