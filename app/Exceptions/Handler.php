<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register()
    {
        $this->renderable(function (AccessDeniedHttpException $e, $request) {
            return response()->error('You are not allowed to access this page.', 102, 400);
        });

        $this->renderable(function (NotFoundHttpException $e, $request) {
            return response()->error('There is not an object with this ID', 104, 400);
        });

        $this->renderable(function (AuthenticationException $e, $request) {
            return response()->error('Unauthenticated.', 105, 401);
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
    
}
