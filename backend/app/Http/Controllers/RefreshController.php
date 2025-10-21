<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\RefreshToken;

class RefreshController extends Controller
{
    protected function cookieForRefresh(string $plainToken, bool $remember): \Symfony\Component\HttpFoundation\Cookie
    {
        $minutes = $remember ? 60 * 24 * 30 : 0;
        $sameSite = env('COOKIE_SAMESITE', app()->environment('local') ? 'Lax' : 'None');
        $forceSecure = filter_var(env('FORCE_SECURE_COOKIES', false), FILTER_VALIDATE_BOOLEAN);
        $secure = $forceSecure ? true : (request()->isSecure() || app()->environment('production'));
        $usePartitioned = filter_var(env('PARTITIONED_COOKIES', false), FILTER_VALIDATE_BOOLEAN);

        if ($usePartitioned) {
            return cookie('refresh_token', $plainToken, $minutes, '/', null, $secure, true, false, $sameSite);
        }

        $domain = env('COOKIE_DOMAIN', null);
        return cookie('refresh_token', $plainToken, $minutes, '/', $domain, $secure, true, false, $sameSite);
    }

    protected function clearRefreshCookie(): void
    {
        Cookie::queue(Cookie::forget('refresh_token'));
        $domain = env('COOKIE_DOMAIN', null);
        if ($domain) {
            Cookie::queue(cookie('refresh_token', '', -2628000, '/', $domain));
        }
    }

    public function me(Request $request)
    {
        // 1) Authorization Bearer path
        $authHeader = $request->header('Authorization');
        if ($authHeader && Str::startsWith($authHeader, 'Bearer ')) {
            $token = Str::substr($authHeader, 7);
            $pat = PersonalAccessToken::findToken($token);

            if ($pat && $pat->tokenable) {
                $entity = $pat->tokenable;
                return response()->json($this->formatResponse($entity, $token, false));
            }
        }

        // 2) Refresh cookie path
        $refreshToken = $request->cookie('refresh_token');
        if (! $refreshToken) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $hashedToken = hash('sha256', $refreshToken);
        $refresh = RefreshToken::where('token', $hashedToken)->valid()->first();

        if (! $refresh) {
            $this->clearRefreshCookie();
            return response()->json(['message' => 'Invalid or expired refresh token'], 401);
        }

        // 3) Rotate tokens atomically
        return DB::transaction(function () use ($refresh, $request) {
            $entity = $refresh->tokenable;
            if (! $entity) {
                $refresh->delete();
                $this->clearRefreshCookie();
                return response()->json(['message' => 'Invalid token owner'], 401);
            }

            // CREATE new access token first
            $newAccess = $entity->createToken('auth_token');
            $accessTokenPlain = $newAccess->plainTextToken;
            $newTokenId = $newAccess->accessToken->id ?? null;

            // DELETE old access tokens named 'auth_token' EXCEPT the newly created one
            if ($newTokenId) {
                $entity->tokens()
                    ->where('name', 'auth_token')
                    ->where('id', '!=', $newTokenId)
                    ->delete();
            } else {
                $entity->tokens()->where('name', 'auth_token')->delete();
            }

            // Rotate refresh token
            $newPlain = bin2hex(random_bytes(40));
            $refresh->delete();

            RefreshToken::create([
                'tokenable_id' => $entity->id,
                'tokenable_type' => get_class($entity),
                'token' => hash('sha256', $newPlain),
                'device_name' => $request->userAgent() ?? 'unknown',
                'expires_at' => now()->addDays(30),
            ]);

            $cookie = $this->cookieForRefresh($newPlain, true);

            $payload = $this->formatResponse($entity, $accessTokenPlain, true);

            return response()->json($payload)->withCookie($cookie);
        });
    }

    protected function formatResponse($entity, string $accessToken, bool $refreshed = false)
    {
        $base = [
            'message' => $refreshed ? 'Token refreshed successfully' : 'Authenticated successfully',
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
        ];

        if ($entity instanceof \App\Models\User) {
            $roleValue = $entity->role ?? null;
            if ($roleValue) {
                $base[$roleValue] = $entity;
            } else {
                $base['user'] = $entity;
            }
        } else {
            abort(401, 'Unauthorized');
        }

        return $base;
    }
}