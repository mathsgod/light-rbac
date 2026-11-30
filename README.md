# Light RBAC

Light RBAC is a simple and lightweight Role-Based Access Control (RBAC) library for PHP.

## Requirements

- PHP >= 8.3

## Installation

```bash
composer require mathsgod/light-rbac
```

## Quick Start

```php
$rbac = new \Light\Rbac\Rbac();

$role = $rbac->addRole('admin');
$role->addPermission('post:read');
$role->addPermission('post:write');

$user = $rbac->addUser('John Doe', ['admin']);

if ($user->can('post:read')) {
    echo 'John Doe can read posts.';
}
```

---

## Permissions

Permissions are strings in the format `resource:action`, e.g. `post:read`, `post:write`, `post:delete`.

The default separator is `:`. You can change it with `setPermissionSeparator()`.

```php
$role = $rbac->addRole('admin');
$role->addPermission('post:read');
$role->addPermission('post:write');
```

Use `addPermission()` to grant a permission directly to a role or user. Adding the same string again leaves its original position in the list.

The `$permissions` property is private on both `Role` and `User`. If your code accessed it directly, use `addPermission()` to add entries and `getPermissions(false)` to read the directly assigned permissions. Call `getPermissions()` to also include permissions from child roles for a role, or from assigned roles for a user.

Use `removePermission()` on a role or user to remove an exact, directly assigned permission string. Access can still come from another direct grant, a wildcard, or an inherited role.

### Wildcard Permissions

Use `*` to grant all permissions:

```php
$role->addPermission('*');

$role->can('post:read');   // true
$role->can('anything');    // true
```

Use `resource:*` to grant all actions on a specific resource:

```php
$role->addPermission('post:*');

$role->can('post:read');   // true
$role->can('post:delete'); // true
$role->can('user:read');   // false
```

---

## Roles

### Adding and Retrieving Roles

```php
$rbac->addRole('admin');
$rbac->addRole('editor');

$rbac->getRole('admin');    // returns Role object
$rbac->getRoles();          // returns all Role objects
$rbac->hasRole('admin');    // true
$rbac->removeRole('admin');
```

Removing a role also removes its hierarchy links and its assignments to registered users. Creating a role with the same name does not restore those assignments.

### Hierarchical Roles

A parent role inherits all permissions from its child roles.

```php
$admin = $rbac->addRole('admin');
$admin->addChild('editor');

$rbac->getRole('editor')->addPermission('post:read');

$admin->can('post:read'); // true — inherited from child
```

Use `getParents()` and `getChildren()` on a role, or `getRoles()` on a user, to read relationships as arrays of `Role` objects. The underlying arrays are private. Use the corresponding add and remove methods to change relationships.

Multi-level hierarchies are supported:

```php
$admin->addChild('editor');
$rbac->getRole('editor')->addChild('viewer');
$rbac->getRole('viewer')->addPermission('post:read');

$admin->can('post:read'); // true
```

Cyclic inheritance is detected and throws an `Exception`:

```php
$admin->addChild('editor');
$rbac->getRole('editor')->addChild('admin'); // throws Exception
```

---

## Users

### Adding and Retrieving Users

```php
$user = $rbac->addUser('John Doe', ['admin', 'editor']);

$rbac->getUser('John Doe');  // returns User object
$rbac->getUsers();           // returns all User objects
$rbac->hasUser('John Doe'); // true
$rbac->removeUser('John Doe');
```

### Checking Permissions

```php
$user->can('post:read');  // checks via assigned roles
```

Users can also have direct permissions independent of roles:

```php
$user->addPermission('report:view');
$user->can('report:view'); // true
```

### Checking Roles

```php
$user->hasRole('admin');  // true if directly assigned
$user->is('admin');       // true if directly assigned OR inherited via hierarchy
```

```php
$admin = $rbac->addRole('admin');
$admin->addChild('editor');

$user = $rbac->addUser('John Doe', ['admin']);
$user->is('editor'); // true — inherited via hierarchy
```

### Fluent Interface

`addRole()` and `removeRole()` on `User` return `static` for chaining:

```php
$user->addRole('admin')->addRole('editor');
$user->removeRole('editor');
```

---

## Custom Permission Separator

The default separator is `:`. You can change it if needed:

```php
$rbac->setPermissionSeparator('/');

$role->addPermission('post/*');
$role->can('post/read'); // true
```

