<?php

namespace App;

use Closure;
use Exception;
use Illuminate\Foundation\Http\Middleware\Concerns\ExcludesPaths;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\ResolvesCallables;
use Inertia\Ssr\DisablesSsr;
use Inertia\Ssr\ExcludesSsrPaths;
use Inertia\Ssr\Gateway;
use Inertia\Ssr\Response;
use Inertia\Ssr\SsrErrorType;
use Inertia\Ssr\SsrException;
use Inertia\Ssr\SsrRenderFailed;

class CustomInertiaGateway implements DisablesSsr, ExcludesSsrPaths, Gateway
{
    use ExcludesPaths;
    use ResolvesCallables;

    /**
     * The paths that should be excluded from server-side rendering.
     *
     * @var array<int, string>
     */
    protected $except = [];

    /**
     * The condition that determines if SSR is disabled.
     */
    protected Closure|bool|null $disabled = null;

    /**
     * Dispatch the Inertia page to the SSR engine via HTTP.
     *
     * @param  array<string, mixed>  $page
     */
    public function dispatch(array $page, ?Request $request = null): ?Response
    {
        if (! $this->ssrIsEnabled($request ?? request())) {
            return null;
        }

        if (!extension_loaded('boa')) {

            $this->handleSsrFailure($page, [
                'error' => '"boa" extension not loaded.',
            ]);

            return null;
        }

        try {
            $pageJson = json_encode($page);
            $contentJson = exec_eval_js(
                base_path('bootstrap/ssr/ssr_boa.js'),
                <<<JS
                globalThis.render($pageJson)
                JS
            );

            $data = json_decode($contentJson, true);

            return new Response(
                implode("\n", $data['head'] ?? []),
                $data['body'] ?? ''
            );
        } catch (Exception $e) {

            $this->handleSsrFailure($page, [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Set the condition that determines if SSR should be disabled.
     */
    public function disable(Closure|bool $condition): void
    {
        $this->disabled = $condition;
    }

    /**
     * Exclude the given paths from server-side rendering.
     *
     * @param  array<int, string>|string  $paths
     */
    public function except(array|string $paths): void
    {
        $this->except = array_merge($this->except, Arr::wrap($paths));
    }

    /**
     * Handle an SSR rendering failure.
     *
     * @param  array<string, mixed>  $page
     * @param  array<string, mixed>|null  $error
     *
     * @throws SsrException
     */
    protected function handleSsrFailure(array $page, ?array $error): void
    {
        $event = new SsrRenderFailed(
            page: $page,
            error: $error['error'] ?? 'Unknown SSR error',
            type: SsrErrorType::fromString($error['type'] ?? null),
            hint: $error['hint'] ?? null,
            browserApi: $error['browserApi'] ?? null,
            stack: $error['stack'] ?? null,
            sourceLocation: $error['sourceLocation'] ?? null,
        );

        // Dispatch the event so users can listen for SSR failures
        SsrRenderFailed::dispatch(
            $event->page,
            $event->error,
            $event->type,
            $event->hint,
            $event->browserApi,
            $event->stack,
            $event->sourceLocation,
        );

        // Throw an exception if configured (useful for E2E testing)
        if (config('inertia.ssr.throw_on_error', false)) {
            throw SsrException::fromEvent($event);
        }
    }

    /**
     * Determine if the SSR feature is enabled.
     */
    protected function ssrIsEnabled(Request $request): bool
    {
        $enabled = $this->disabled !== null
            ? ! $this->resolveCallable($this->disabled)
            : config('inertia.ssr.enabled', true);

        return $enabled && ! $this->inExceptArray($request);
    }
}
