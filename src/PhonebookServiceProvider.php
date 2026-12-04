<?php

namespace Arrocy\Phonebook;

use Illuminate\Support\ServiceProvider;

class PhonebookServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/phonebook.php', 'phonebook');
    }

    public function boot(): void
    {
        $this->loadJsonTranslationsFrom(__DIR__.'/../lang');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'phonebook');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->injectSidebarMenu();
        $this->registerDashboardCard();
    }

    protected function injectSidebarMenu(): void
    {
        $items = config('menu.sidebar.workspace.items');

        if (isset($items)) {
            $items[] = ['label' => 'Phonebooks', 'icon' => 'fa-solid fa-address-book', 'route' => 'phonebook.index'];
            config(['menu.sidebar.workspace.items' => $items]);
        }
    }

    protected function registerDashboardCard(): void
    {
        $cards = config('dashboard.cards', []);
        $cards[] = 'phonebook::dashboard-card';

        config(['dashboard.cards' => $cards]);
    }
}