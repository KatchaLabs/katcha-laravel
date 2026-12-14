<?php

namespace Katcha\Laravel\Facade;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string getScript()
 * @method static string getWidget(array $options = [])
 * @method static bool verify(string $challenge_id)
 */
class Katcha extends Facade
{
    /**
     * getFacadeAccessor method.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'katcha';
    }
}
