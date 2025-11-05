<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Session Driver
    |--------------------------------------------------------------------------
    |
    | This option determines the default session driver that will be used by
    | the application. Laravel provides several drivers out of the box:
    |
    | Supported: "file", "cookie", "database", "memcached", "redis", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Session Lifetime
    |--------------------------------------------------------------------------
    |
    | Here you may specify the number of minutes that the session should be
    | allowed to remain idle before it expires. If you want them to expire
    | immediately when the browser is closed, set the expire_on_close option
    | to true.
    |
    */

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

    /*
    |--------------------------------------------------------------------------
    | Session Encrypted
    |--------------------------------------------------------------------------
    |
    | This option determines if all of the session data should be encrypted
    | before being stored. This offers great security, but may slow down
    | the application a little.
    |
    */

    'encrypt' => false,

    /*
    |--------------------------------------------------------------------------
    | Session File Location
    |--------------------------------------------------------------------------
    |
    | When using the "file" session driver, we need a location where files
    | may be stored. A sensible default is provided for you; however, you
    | are free to change this as needed.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Session Database Connection
    |--------------------------------------------------------------------------
    |
    | When using the "database" session driver, you may specify the database
    | connection that should be used to store your sessions. Of course, a
    | sensible default is provided for you; however, you're free to change
    | this to another table.
    |
    */

    'connection' => env('SESSION_CONNECTION', null),

    /*
    |--------------------------------------------------------------------------
    | Session Database Table
    |--------------------------------------------------------------------------
    |
    | When using the "database" session driver, you may specify the table
    | that should be used to store your sessions. Of course, a sensible
    | default is provided for you; however, you're free to change this
    | to another table.
    |
    */

    'table' => 'sessions',

    /*
    |--------------------------------------------------------------------------
    | Session Cache Store
    |--------------------------------------------------------------------------
    |
    | While using one of the framework's cache driven session backends you may
    | list a cache store that should be used for these sessions. This value
    | must correspond to one of your defined cache stores.
    |
    */

    'store' => env('SESSION_STORE', null),

    /*
    |--------------------------------------------------------------------------
    | Session Sweeping Lottery
    |--------------------------------------------------------------------------
    |
    | Some session drivers must manually sweep their expired sessions. This
    | option determines the probability that session garbage collection will
    | happen on a given request. By default, the odds are 2 out of 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify the name of the cookie that will be used to store
    | a session ID when using a cookie session driver. This name must be
    | unique across all Laravel applications running on the same domain.
    |
    */

    'cookie' => 'jalahoaks_session',

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path
    |--------------------------------------------------------------------------
    |
    | The session cookie path determines the path for which the cookie will
    | be regarded as valid. Typically, this will be the root path of your
    | application, but you're free to change this when necessary.
    |
    */

    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Domain
    |--------------------------------------------------------------------------
    |
    | The session cookie domain determines the domain for which the cookie
    | will be regarded as valid. This means the cookie will be available to
    | this domain and all subdomains. Typically, this shouldn't be changed.
    |
    */

    'domain' => env('SESSION_DOMAIN', null),

    /*
    |--------------------------------------------------------------------------
    | HTTPS Only Cookies
    |--------------------------------------------------------------------------
    |
    | Setting this value to true will prevent the cookie from being sent to
    | you when it can't be done securely. It is recommended to enable this
    | option for production applications.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE', false),

    /*
    |--------------------------------------------------------------------------
    | HTTP Only Cookies
    |--------------------------------------------------------------------------
    |
    | Setting this value to true will prevent the cookie from being accessed
    | by JavaScript. This helps mitigate the risk of cross-site scripting
    | attacks and is recommended for production applications.
    |
    */

    'httponly' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | This option determines how your cookies behave when they are accessed
    | from another domain. It can be set to 'lax', 'strict', or 'none'.
    | Setting this to 'lax' provides a good balance of security and usability.
    |
    */

    'samesite' => 'lax',

];
