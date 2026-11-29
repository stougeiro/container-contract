<?php declare(strict_types=1);

namespace STDW\Contract\Container;


interface ServiceManagerInterface
{
    /**
     * Registers a provider. Only providers that extend ServiceProviderAbstract
     * are accepted, so the final container constructor invariant holds for
     * every provider the manager handles.
     *
     * @param ServiceProviderAbstract $provider
     * @return void
     */
    public function add(ServiceProviderAbstract $provider): void;

    /**
     * @return void
     */
    public function register(): void;

    /**
     * @return void
     */
    public function boot(): void;

    /**
     * @return void
     */
    public function terminate(): void;
}
