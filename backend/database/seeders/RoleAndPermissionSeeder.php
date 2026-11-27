<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'pages.manage', 'label' => 'Manage Pages', 'module' => 'pages'],
            ['name' => 'news.manage', 'label' => 'Manage News & Announcements', 'module' => 'news'],
            ['name' => 'events.manage', 'label' => 'Manage Events', 'module' => 'events'],
            ['name' => 'programs.manage', 'label' => 'Manage Programs & Projects', 'module' => 'programs'],
            ['name' => 'gallery.manage', 'label' => 'Manage Gallery', 'module' => 'gallery'],
            ['name' => 'content.publish', 'label' => 'Publish / Unpublish Content', 'module' => 'publishing'],
            ['name' => 'settings.manage', 'label' => 'Manage Website Settings', 'module' => 'settings'],
            ['name' => 'users.manage', 'label' => 'Manage Users', 'module' => 'users'],
            ['name' => 'roles.manage', 'label' => 'Manage Roles & Permissions', 'module' => 'roles'],
        ];

        $permissionIdsByName = [];
        foreach ($permissions as $item) {
            $perm = Permission::query()->updateOrCreate(
                ['name' => $item['name']],
                ['label' => $item['label'], 'module' => $item['module']]
            );
            $permissionIdsByName[$item['name']] = $perm->id;
        }

        $superAdmin = Role::query()->updateOrCreate(
            ['name' => Role::SUPER_ADMIN],
            ['label' => 'Super Administrator', 'description' => 'Full unrestricted access to all CMS modules, settings, users, and roles.']
        );

        $administrator = Role::query()->updateOrCreate(
            ['name' => Role::ADMINISTRATOR],
            ['label' => 'Administrator', 'description' => 'Manages all CMS content, settings, and editor accounts.']
        );

        $contentEditor = Role::query()->updateOrCreate(
            ['name' => Role::CONTENT_EDITOR],
            ['label' => 'Content Editor', 'description' => 'Creates and edits pages, news, events, programs, and gallery items.']
        );

        $superAdmin->permissions()->sync(array_values($permissionIdsByName));

        $administrator->permissions()->sync([
            $permissionIdsByName['pages.manage'],
            $permissionIdsByName['news.manage'],
            $permissionIdsByName['events.manage'],
            $permissionIdsByName['programs.manage'],
            $permissionIdsByName['gallery.manage'],
            $permissionIdsByName['content.publish'],
            $permissionIdsByName['settings.manage'],
            $permissionIdsByName['users.manage'],
        ]);

        $contentEditor->permissions()->sync([
            $permissionIdsByName['pages.manage'],
            $permissionIdsByName['news.manage'],
            $permissionIdsByName['events.manage'],
            $permissionIdsByName['programs.manage'],
            $permissionIdsByName['gallery.manage'],
            $permissionIdsByName['content.publish'],
        ]);
    }
}
