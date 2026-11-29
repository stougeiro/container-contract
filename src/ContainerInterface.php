<?php declare(strict_types=1);

namespace STDW\Contract\Container;

use Psr\Container\ContainerInterface as PsrContainerInterface;


interface ContainerInterface extends PsrContainerInterface
{
    /**
     * Registers an entry. When $implementation is null the identifier itself
     * names the concrete (class or service key). When $shareable is true the
     * resolved instance is reused (singleton); otherwise a fresh one is built
     * per resolution. Registering an already-registered identifier fails.
     *
     * @param string $id
     * @param callable|string|null $implementation
     * @param bool $shareable
     * @return void
     */
    public function set(string $id, callable|string|null $implementation = null, bool $shareable = false): void;

    /**
     * Registers a non-shared entry (a fresh instance per resolution); shorthand
     * for set($id, $implementation, false).
     *
     * @param string $id
     * @param callable|string|null $implementation
     * @return void
     */
    public function bind(string $id, callable|string|null $implementation = null): void;

    /**
     * Registers a shared entry (the instance is reused); shorthand for
     * set($id, $implementation, true).
     *
     * @param string $id
     * @param callable|string|null $implementation
     * @return void
     */
    public function singleton(string $id, callable|string|null $implementation = null): void;

    /**
     * @param string $id
     * @return mixed
     */
    public function make(string $id): mixed;
}
