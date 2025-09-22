<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

// tambahkan ini
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\UserAccess;

class Kernel extends HttpKernel
{
    protected $routeMiddleware = [
        'auth' => Authenticate::class, // WAJIB ADA!
        'user-access' => \App\Http\Middleware\UserAccess::class,
    ];
}
