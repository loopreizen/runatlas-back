<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Collective\Html\FormFacade as Form;
use Collective\Html\HtmlFacade as Html;

class BackendServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {

        View::composer(
            ['bhr.layouts.partials.sidebar'],
            'App\Http\View\Composers\Bhr\SidebarComposer'
        );

        //Dashboard Components
        /*        
        Blade::include('bhr.components.input');
        Blade::include('bhr.components.select');
        Blade::include('bhr.components.hidden');
        Blade::include('bhr.components.switchinput');
        Blade::include('bhr.components.textarea');
        Blade::include('bhr.components.submit');
*/
        Blade::aliasComponent('bhr.components.table', 'bhrtable');
        Blade::aliasComponent('bhr.components.hidden', 'hidden');

        // Template Components
        Blade::aliasComponent('components.trip-card', 'tripcard');

        /* Form Section */
        Form::component('inputWithIcon', 'components.form.input-with-icon', ['type', 'name', 'label', 'required' => false, 'icon' => 'globe', 'value', 'attributes' => []]);
        Form::component('zfInput', 'components.form.input', ['type', 'name', 'label', 'required' => false, 'value', 'attributes' => []]);
        Form::component('zfCheckbox', 'components.form.checkbox', ['name', 'label', 'required' => false, 'value', 'attributes' => []]);
        Form::component('zfSwitch', 'components.form.switch', ['name', 'label', 'required' => false, 'value', 'attributes' => []]);
        Form::component('quill', 'components.form.quill', ['name', 'label' => null, 'value' => null]);
    }
}
