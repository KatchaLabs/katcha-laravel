<p align="center"><img src="resources/images/katcha-logo.png" alt="Katcha" width="500"></p>

# Laravel Katcha Package


Laravel Package for the Katcha
This package supports `PHP 7.3+`.

For **PHP** integration you can use [mohammadv184/katcha](https://docs.katcha.eu/plugins) package.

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
  - [Credits](#credits)
  - [License](#license)

## Installation

You can install the package via composer:

```bash
composer install
```

Laravel 5.5 (or greater) uses package auto-discovery, so doesn't require you to manually add the Service Provider, but if you
don't use auto-discovery KatchaServiceProvider must be registered in config/app.php:

```php
'providers' => [
    ...
    Mohammadv184\Katcha\Laravel\KatchaServiceProvider::class,
];
```

You can use the facade for shorter code. Add Katcha to your aliases:

```php
'aliases' => [
    ...
    'Katcha' => Mohammadv184\Katcha\Laravel\Facade\Katcha::class,
];
```

## Configuration

### Publish package

Create config/katcha.php configuration file using the following artisan command:

```php
php artisan vendor:publish --provider="Mohammadv184\Katcha\Laravel\KatchaServiceProvider"
```

### Set the environment

Open .env file and set `KATCHA_SITE_KEY` and `KATCHA_SECRET_KEY`:

```dotenv
# in your .env file
KATCHA_SITE_KEY=YOUR_API_SITE_KEY
KATCHA_SECRET_KEY=YOUR_API_SECRET_KEY

# Optional: Default returned value from verify function
# when there is an Network or any other unexpected issue.
KATCHA_VERIFY_EXCEPTION_VALUE=true
```

### Customize error message

Before starting please add the validation message to `resources/lang/[LANG]/validation.php` file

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
<form>
  @csrf ... @katchaWidget
  <!-- OR -->
  {!! Katcha::getWidget() !!}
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

## Credits

- [Mohammad Abbasi](https://github.com/mohammadv184)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

For a Laravel application, register both plugin folders as Composer path repositories in the application before requiring `katcha/katcha-laravel`. Set the path repository versions to match the constraints in the package manifests.
