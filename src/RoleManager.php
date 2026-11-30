<?php

namespace Light\Rbac;

class RoleManager
{
    private Rbac $rbac;
    private array $roles = [];

    public function __construct(Rbac $rbac)
    {
        $this->rbac = $rbac;
    }

    public function remove(string $name): void
    {
        $role = $this->get($name);
        if ($role === null) {
            return;
        }

        foreach ($role->getChildren() as $child) {
            $role->removeChild($child);
        }

        foreach ($role->getParents() as $parent) {
            $role->removeParent($parent);
        }

        unset($this->roles[$name]);
    }

    public function add(string $name): void
    {
        //empty name
        if ($name == "") {
            throw new \Exception("Role name cannot be empty");
        }

        $this->roles[$name] = new Role($this->rbac, $name);
    }

    public function has(string $name): bool
    {
        return isset($this->roles[$name]);
    }

    public function get(string $name): ?Role
    {
        if ($this->has($name)) {
            return $this->roles[$name];
        }
        return null;
    }

    /** @return Role[] */
    public function all(): array
    {
        return array_values($this->roles);
    }
}
