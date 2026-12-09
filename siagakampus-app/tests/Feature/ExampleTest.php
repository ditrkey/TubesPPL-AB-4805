<?php

use App\Models\User;

it('redirects guests to the login page', function () {
    $this->get('/')
        ->assertRedirect('/login');
});

it('redirects authenticated users to their role dashboard', function (string $role, string $expectedPath) {
    $user = User::factory()->make(['role' => $role]);

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect($expectedPath);
})->with([
    'warga' => ['warga', '/dashboard'],
    'admin' => ['admin', '/admin/dashboard'],
    'superadmin' => ['superadmin', '/admin/dashboard'],
]);
