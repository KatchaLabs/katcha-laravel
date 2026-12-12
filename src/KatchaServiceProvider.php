<?php

namespace Mohammadv184\Katcha\Laravel;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Mohammadv184\Katcha\Katcha;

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
                ['verify_exception_value' => $config['verify_exception_value']]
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
            if (is_null($value)) {
                return false;
            }
            return app('katcha')->verify($value);
        }, trans('validation.katcha'));
    }

    /**
     * add blade Directive.
     */
    protected function addBladeDirective(): void
    {
        Blade::directive('katchaScript', function () {
            return '<?php echo Katcha::getScript()?>';
        });
        Blade::directive('katchaWidget', function ($options) {
            return "<?php echo Katcha::getWidget(${options})?>";
        });
    }
}
