<?php
    namespace App\Http\Middlewares;

    class AuthMiddleware {
        public function handle($request, $next) {

            return $next($request);
        }
    }
?>