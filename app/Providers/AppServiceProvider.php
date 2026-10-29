<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        \Illuminate\Support\Facades\View::composer('layout', function ($view) {
            if (\Illuminate\Support\Facades\Auth::check()) {
                $user = \Illuminate\Support\Facades\Auth::user();
                $isImpersonating = session()->has('impersonated_by');

                if ($user->isAdmin() || $isImpersonating) {
                    $admins = \App\Models\User::where('role', 'admin')->get();
                    $clients = \App\Models\User::where('role', 'client')->with('project')->latest()->get();

                    $view->with([
                        'canSwitchAccounts' => true,
                        'switchAdmins' => $admins,
                        'switchClients' => $clients,
                        'impersonatorId' => session('impersonated_by'),
                    ]);
                } else {
                    $view->with([
                        'canSwitchAccounts' => false,
                        'switchAdmins' => collect(),
                        'switchClients' => collect(),
                        'impersonatorId' => null,
                    ]);
                }
            } else {
                $view->with([
                    'canSwitchAccounts' => false,
                    'switchAdmins' => collect(),
                    'switchClients' => collect(),
                    'impersonatorId' => null,
                ]);
            }
        });
    }
}
