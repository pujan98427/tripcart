<?php

namespace App\Exceptions;

use App\Response\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\ItemNotFoundException;
use Illuminate\Validation\UnauthorizedException;
use Sentry\Laravel\Integration;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Throwable;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Carbon;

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

    public function render($request, Throwable $e): JsonResponse|Response|RedirectResponse
    {
        if ($e instanceof PaymentGatewayException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'title' => $e->title,
                    'description' => $e->description
                ], $e->statusCode);
            }
            return response()->view('errors.payment-gateway', [
                'title' => $e->title,
                'description' => $e->description
            ], $e->statusCode);
        }
        if ($request->expectsJson()){
            if ($e instanceof ModelNotFoundException) {
                $message = @class_basename($e->getModel()) . ' not found.';
                $code = HttpResponse::HTTP_NOT_FOUND;
                return ApiResponse::error([], $message, $code);
            }

            if ($e instanceof ClassNotFoundException) {
                return ApiResponse::error([], $e->getMessage(), HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
            }

            if ($e instanceof UserPaymentCredentialNotFoundException) {
                return ApiResponse::error([], $e->getMessage(), HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
            }

            if ($e instanceof ItemNotFoundException) {
                return ApiResponse::error([], $e->getMessage());
            }

            if ($e instanceof UnauthorizedException) {
                return ApiResponse::error([], $e->getMessage());
            }

            if ($e instanceof ThrottleRequestsException) {
                $retryAfter = $e->getHeaders()['Retry-After'] ?? null;

                $message = 'Too Many Requests.';
                if ($retryAfter) {
                    $waitingTime = $this->formatRetryAfter($retryAfter);

                    $message .= " Please try again in $waitingTime later.";
                } else {
                    $message .= ' You have exceeded the rate limit. Please try again later.';
                }
                return ApiResponse::error([], $message);
            }
        }

        return parent::render($request, $e);
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
        $this->reportable(function (Throwable $e) {
            Integration::captureUnhandledException($e);
        });
    }


    private function formatRetryAfter($retryAfter)
    {
        $seconds = (int) $retryAfter;

        if ($seconds < 60) {
            return $seconds . ' seconds';
        } elseif ($seconds < 3600) {
            return round($seconds / 60) . ' minutes';
        } elseif ($seconds < 86400) {
            return round($seconds / 3600) . ' hours';
        } else {
            return round($seconds / 86400) . ' days';
        }
    }
}
