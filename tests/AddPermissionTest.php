<?php

declare(strict_types=1);

use Light\Rbac\Rbac;
use PHPUnit\Framework\TestCase;

final class AddPermissionTest extends TestCase
{
    public function testDuplicatePermissionsKeepTheirFirstValueAndPosition(): void
    {
        $rbac = new Rbac();

        foreach ([$rbac->addRole('editor'), $rbac->addUser('alice')] as $subject) {
            foreach (['post:read', '01', 'post:read', '1', '01', 'post:write'] as $permission) {
                $subject->addPermission($permission);
            }

            $expected = ['post:read', '01', '1', 'post:write'];
            $stored = new ReflectionProperty($subject, 'permissions');
            $this->assertSame($expected, $stored->getValue($subject));
            $this->assertSame($expected, $subject->getPermissions(false));
        }
    }
}
