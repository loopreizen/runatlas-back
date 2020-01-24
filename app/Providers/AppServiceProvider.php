<?php

namespace App\Providers;

use Collective\Html\FormFacade as Form;
use Collective\Html\HtmlFacade as Html;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use WhichBrowser\Parser as WhichBrowser;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*','App\Http\View\Composers\Site\MasterComposer');
        View::composer('site.layouts.partials.left-filter','App\Http\View\Composers\Site\LeftFilterComposer');

        // Defining a component
        // Blade::component('component.alert', 'alert');
        Blade::component('components.stars', 'stars');
        Blade::component('components.icon', 'icon');

        // Template Components
        Blade::component('components.trip-card', 'tripcard');
        Blade::component('components.mobile-only', 'mobile');
        Blade::component('components.desktop-only', 'desktop');

        // Blade Directive
        Blade::directive('icon', function ($icon) {
            $i = str_replace("'", "", $icon);
            $i = str_replace('"', "", $i);

            $packs = explode('-', $i);
            switch (strtolower($packs[0])) {
                case 'h':
                    $pack = 'gih.svg';
                    break;

                case 'ft':
                    $pack = 'gift.svg';
                    break;
                
                case 'ra':
                    $pack = 'rai.svg';
                    break;

                default:
                    $pack = 'gib.svg';
                    break;
            }
            return '<svg class="gi" fill="currentColor" stroke="none"><use href="'.asset("images/icons/{$pack}#{$i}").'" xlink:href="'.asset("images/icons/{$pack}#{$i}").'" /></svg>';
        });

        //Defining a if
        Blade::if('env', function($env){
            return app()->environment($env);
        });

        Blade::if('IE', function(){
            $r = new WhichBrowser(getallheaders());
            if ($r->browser->name === 'Internet Explorer')
                return true;

            return false;
        });

        // setlocale(LC_TIME, 'nl_NL.utf8');
    }
}
