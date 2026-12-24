<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('rupiah', fn (string $value) => "<?php echo 'Rp'.number_format($value, 0, ',', '.'); ?>");

        // Keterangan mode uji hilang sendiri saat memakai alamat Midtrans production.
        Blade::if('sandbox', fn () => str_contains(config('services.midtrans.snap_url'), 'sandbox'));

        // bcrypt hanya memakai 72 byte pertama
        Password::defaults(fn () => Password::min(8)->max(72));

        Gate::define('admin', fn (User $user) => $user->role === 'admin');
    }
}
