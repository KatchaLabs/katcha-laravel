<p align="center"><img src="resources/images/katcha-logo.png" alt="Katcha" width="500"></p>

# Laravel Katcha Package


Laravel Package for the Katcha
This package supports `PHP 7.3+`.

For **PHP** integration you can use [katcha/katcha-php](https://packagist.org/packages/katcha/katcha-php) package.

# List of contents

- [PHP Katcha Library](#PHP-Katcha-Library)
- [List of contents](#list-of-contents)
  - [Installation](#Installation)
  - [Configuration](#Configuration)
    - [Publish package](#publish-package)
    - [Set the environment](#set-the-environment)
    - [Customize error message](#customize-error-message)
  - [How to use](#how-to-use)
    - [Embed Script in Blade](#Embed-Script-in-Blade)
    - [Form setup](#Form-setup)
    - [Verify submitted data](#Verify-submitted-data)
  - [Upgrading from 1.x](#upgrading-from-1x)
  - [Credits](#credits)
  - [License](#license)

## Installation

You can install the package via composer:

```bash
composer require katcha/katcha-laravel
```

Laravel 5.5 (or greater) uses package auto-discovery, so doesn't require you to manually add the Service Provider, but if you
don't use auto-discovery KatchaServiceProvider must be registered in config/app.php:

```php
'providers' => [
    ...
    Katcha\Laravel\KatchaServiceProvider::class,
];
```

You can use the facade for shorter code. Add Katcha to your aliases:

```php
'aliases' => [
    ...
    'Katcha' => Katcha\Laravel\Facade\Katcha::class,
];
```

## Configuration

### Publish package

Create config/katcha.php configuration file using the following artisan command:

```php
php artisan vendor:publish --provider="Katcha\Laravel\KatchaServiceProvider"
```

### Set the environment

Set the site key, secret key, and verification URL in your Laravel `.env` file. Use the HTTPS verification URL provided by your Katcha operator.

```dotenv
# in your .env file
KATCHA_SITE_KEY=YOUR_API_SITE_KEY
KATCHA_SECRET_KEY=YOUR_API_SECRET_KEY

KATCHA_VERIFY_URL=https://your-katcha-service.example/verify
```

### Customize error message

To override the default validation message, add the `katcha` entry to your application's validation translations.

```php
return [
    ...
    'katcha' => 'Hey!!! :attribute is wrong!',
];
```

## How to use

How to use Katcha in Laravel.

### Embed Script in Blade

Insert `@katchaScript` blade directive before closing `</head>` tag.

You can also use `Katcha::getScript()`.

```html
<!DOCTYPE html>
<html>
  <head>
    ... @katchaScript
  </head>
</html>
```

### Form setup

After you have to insert `@katchaWidget` blade directive inside the form where you want to use the field `katcha-token`.

You can also use `Katcha::getWidget()`.

_Note : You can pass widget options into getWidget function or katchaWidget directive like this : @katchaWidget(['lang'=>'en'])_

_To see available options on widget see [here](https://docs.katcha.eu#katcha-container-configuration)_

```html
<form method="POST">
  @csrf
  @katchaWidget
  <input type="submit" />
</form>
```

### Verify submitted data

Add `katcha` to your rules

```php
$validator = Validator::make(request()->all(), [
        ...
        'katcha-token' => 'katcha',
    ]);

    // check if validator fails
    if($validator->fails()) {
        ...
        $errors = $validator->errors();
    }
```

## Invisible mode example

Just try to pass `size` and `callback` option to getWidget function. Make sure to define callback function in global scope:

```html
<form>
  {!! Katcha::getWidget([ 'size'=>'invisible','callback'=>'callback']) !!}
  <input type="submit" />

  <script>
    function callback(token) {
      // Challenge is solved! Just submit the form!
    }
  </script>
</form>
```

## Upgrading from 1.x

When upgrading from 1.x, update explicit service provider and facade references
to the `Katcha\Laravel` namespace and rebuild Laravel's configuration cache.
Verification errors now reject the token.

## Credits

- [Katcha contributors](https://github.com/KatchaLabs/katcha-laravel/graphs/contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
