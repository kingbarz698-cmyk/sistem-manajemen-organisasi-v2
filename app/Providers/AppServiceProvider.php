<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Custom Blade directive: @hasrole('admin', 'pengurus') ... @endhasrole
        Blade::directive('hasrole', function ($expression) {
            // Parse argumen: bisa 'admin' atau 'admin', 'pengurus'
            $roles = array_map(
                fn ($r) => trim(trim($r), "'\""),
                explode(',', $expression)
            );
            $rolesJson = json_encode($roles);
            return "<?php if(auth()->check() && in_array(auth()->user()->role, {$rolesJson})): ?>";
        });

        Blade::directive('endhasrole', function () {
            return '<?php endif; ?>';
        });

        // Pagination view menggunakan Tailwind
        \Illuminate\Pagination\Paginator::defaultView('pagination::tailwind');
        \Illuminate\Pagination\Paginator::defaultSimpleView('pagination::simple-tailwind');
    }
}
