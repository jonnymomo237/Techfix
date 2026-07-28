<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        /* ── @active('path') Blade directive ──────────────────
         *  Usage: class="nav-link @active('admin/dashboard')"
         *  Adds the 'active' class when the current URL contains the given segment.
         */
        Blade::directive('active', function (string $path) {
            return "<?php echo request()->is(trim({$path}, '/') . '*') ? 'active' : ''; ?>";
        });
    }
}
