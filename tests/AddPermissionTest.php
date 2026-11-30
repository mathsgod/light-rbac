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

    public function testRemovePermissionOnlyRemovesTheExactDirectGrant(): void
    {
        $rbac = new Rbac();
        $reader = $rbac->addRole('reader');
        $reader->addPermission('post:read');
        $editor = $rbac->addRole('editor');
        $editor->addChild($reader);
        $user = $rbac->addUser('alice', ['editor']);

        foreach ([$editor, $user] as $subject) {
            $subject->addPermission('01');
            $subject->addPermission('post:read');
            $subject->addPermission('post:*');
            $this->assertFalse($subject->can('1'));
            $this->assertTrue($subject->can('post:write'));

            $subject->removePermission('1');
            $this->assertTrue($subject->can('01'));
            $subject->removePermission('01');
            $subject->removePermission('post:*');
            $subject->removePermission('post:read');
            $subject->removePermission('post:read');

            $this->assertSame([], $subject->getPermissions(false));
            $this->assertFalse($subject->can('01'));
            $this->assertFalse($subject->can('post:write'));
            $this->assertTrue($subject->can('post:read'));
        }
    }
}
