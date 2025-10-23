protected $routeMiddleware = [
    // ...
    'check.license' => \App\Http\Middleware\CheckCompanyLicense::class,
];
