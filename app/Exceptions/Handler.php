<?php

namespace App\Exceptions;

use Throwable;
use ErrorException;
use Error;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //ErrorException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function report(Throwable $exception)
    {
        if(($exception instanceof Error || $exception instanceof TypeError) && strpos(strtolower(@$exception->getMessage()), 'cookie') > -1){
            error_reporting(0);
            return false;
        }
        
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ErrorException && ($exception->getPrevious() instanceof ErrorException || substr($exception->getMessage(), 0, 9) == 'Undefined' || substr($exception->getMessage(), 0, 24) == 'Attempt to read property'  || substr($exception->getMessage(), -7) == 'on null')) {
            error_reporting(0);

            $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
            $response = $kernel->handle($request)->send();
            return $kernel->terminate($request, $response);
        }elseif(($exception instanceof Error || $exception instanceof TypeError) && strpos(strtolower(@$exception->getMessage()), 'cookie') > -1){
            error_reporting(0);
            return false;
        }

        return parent::render($request, $exception);
    }
	
	protected function unauthenticated($request, \Illuminate\Auth\AuthenticationException $exception)
    {
      if($request->expectsJson()){
        return response()->json(['error' => 'Unauthenticated.'], 401);
      }
      return redirect()->route('welcome');
    }
}
