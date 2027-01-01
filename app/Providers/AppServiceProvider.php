<?php

namespace App\Providers;

use App\Models\Pesan;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('pagination.default');
        Paginator::defaultSimpleView('pagination.default');

        Route::bind('pelanggan', function (string $value) {
            return User::where('role', 'pelanggan')->findOrFail($value);
        });

        View::composer('layouts.app', function ($view) {
            $unread = 0;
            $user = auth()->user();

            if ($user && Schema::hasTable('pesan')) {
                if ($user->isAdmin()) {
                    $unread = Pesan::query()
                        ->whereNull('dibaca_pada')
                        ->whereHas('pengirim', fn ($q) => $q->where('role', 'pelanggan'))
                        ->count();
                } elseif ($user->isPelanggan()) {
                    $unread = Pesan::query()
                        ->whereNull('dibaca_pada')
                        ->whereHas('pengirim', fn ($q) => $q->where('role', 'admin'))
                        ->whereHas('percakapan', fn ($q) => $q->where('id_user', $user->id))
                        ->count();
                }
            }

            $view->with('unreadPesan', $unread);
        });
    }
}
