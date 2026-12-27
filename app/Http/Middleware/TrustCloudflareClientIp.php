<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class TrustCloudflareClientIp
{
    public function handle(Request $request, Closure $next): Response
    {
        $clientIp = $request->header('CF-Connecting-IP');
        $remoteAddr = (string) $request->server('REMOTE_ADDR');

        if (filter_var($clientIp, FILTER_VALIDATE_IP) && IpUtils::isPrivateIp($remoteAddr)) {
            $request->server->set('REMOTE_ADDR', $clientIp);
        }

        return $next($request);
    }
}
