// app/Providers/RouteServiceProvider.php - Add this to boot method
<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        // Register the admin middleware
        Route::aliasMiddleware('admin', \App\Http\Middleware\AdminMiddleware::class);
    }
}