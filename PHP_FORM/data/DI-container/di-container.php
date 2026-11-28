<?php

class Container
{
    private array $singletons = [];

    private array $scoped = [];

    private array $transient = [];

    public function setSingleton(string $id, $dependency): void
    {
        $this->singletons[$id] = $dependency;
    }

    public function setScope(string $id, $dependency): void
    {
        $this->scoped[$id] = $dependency;
    }

    public function getScope(string $id)
    {
        if (isset($id, $this->scoped)) {
            return $this->scoped[$id];
        }
    }

    public function clearScope()
    {
        $this->scoped = [];
    }

    public function getSingleton(string $id)
    {
        if (isset($this->singletons[$id])) {
            return $this->singletons[$id];
        }
    }

    public function setTransient(string $id, Closure $dependency): void
    {
        $this->transient[$id] = $dependency;
    }

    public function getTransient(string $id)
    {
        if (isset($this->transient[$id])) {
            return ($this->transient[$id])();
        }
    }
}

$container = new Container();

register_shutdown_function(function () use ($container) {
    $container->clearScope();
});
