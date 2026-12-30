<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

/** Pesan mengikuti APP_LOCALE (id atau en). */
final class LocaleTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('ddd.recaptcha.enabled', false);
        app()->setLocale('id');
    }

    public function test_login_and_validation_messages_are_translated(): void
    {
        $this->post(route('login'), ['email' => 'tidak-ada@example.test', 'password' => 'salah-salah'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->post(route('login'), [])
            ->assertSessionHasErrors(['password' => 'password wajib diisi.']);
    }

    public function test_success_messages_are_translated(): void
    {
        $modules = array_values(config('ddd-modules.modules', []));

        if ($modules === []) {
            $this->markTestSkipped('Belum ada module yang dideklarasikan.');
        }

        $meta = array_values($modules[0])[0];
        $this->actingAsUser(['*']);

        $this->post(route("{$meta['module_slug']}.{$meta['slug']}.store"), ['name' => 'X'])
            ->assertSessionHas('success', fn (string $message): bool => str_ends_with($message, 'berhasil dibuat.'));
    }
}
