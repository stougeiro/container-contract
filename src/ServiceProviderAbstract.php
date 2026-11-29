<?php declare(strict_types=1);

namespace STDW\Contract\Container;


/**
 * The single executable contract in this package: it fixes the injection
 * point. The final constructor guarantees an implementation receives only
 * the container and cannot add constructor dependencies, so the manager can
 * hand every provider the same, single collaborator.
 */
abstract class ServiceProviderAbstract implements ServiceProviderInterface
{
    /**
     * @param ContainerInterface $container
     * @return void
     */
    final public function __construct(
        protected ContainerInterface $container
    ) { }


    /**
     * @return void
     */
    abstract public function register(): void;


    /**
     * @return void
     */
    public function boot(): void
    { }

    /**
     * @return void
     */
    public function terminate(): void
    { }
}
