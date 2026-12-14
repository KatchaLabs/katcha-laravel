<?php

namespace Katcha\Laravel;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Katcha\Katcha;

class KatchaServiceProvider extends ServiceProvider
{
    /**
     * service provider register method.
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/katcha.php',
            'katcha'
        );

        $this->app->singleton('katcha', function () {
            $config = config('katcha');

            return new Katcha(
                $config['site_key'],
                $config['secret_key'],
                ['verify_url' => $config['verify_url'] ?? '']
            );
        });
    }

    /**
     *service provider boot method.
     */
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/katcha.php' => config_path('katcha.php')
        ], 'config');

        $this->addValidationRule();

        $this->addBladeDirective();
    }

    /**
     * Add Validation Rule.
     */
    protected function addValidationRule(): void
    {
        Validator::extendImplicit('katcha', function ($attribute, $value, $parameters) {
            if (!is_string($value) || trim($value) === '') {
                return false;
            }
            return app('katcha')->verify($value);
        }, $this->app['translator']->has('validation.katcha')
            ? trans('validation.katcha')
            : 'The :attribute verification failed.');
    }

    /**
     * add blade Directive.
     */
    protected function addBladeDirective(): void
    {
        Blade::directive('katchaScript', function () {
            return "<?php echo app('katcha')->getScript(); ?>";
        });
        Blade::directive('katchaWidget', function ($options) {
            return "<?php echo app('katcha')->getWidget({$options}); ?>";
        });
    }
}
