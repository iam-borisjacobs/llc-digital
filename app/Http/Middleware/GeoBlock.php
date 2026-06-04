<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class GeoBlock
{
    /**
     * Cities to block — add or remove as needed (all lowercase).
     * These are matched against the visitor's detected city.
     */
    protected array $blockedCities = [
        'dallas',
        'fort worth',
        'arlington',
        'plano',
        'frisco',
        'mckinney',
        'irving',
        'garland',
        'mesquite',
        'grand prairie',
        'carrollton',
        'denton',
        'richardson',
        'lewisville',
        'allen',
    ];

    /**
     * If you also want to restrict by state, add state names here (lowercase).
     * Leave empty to only use city matching.
     */
    protected array $blockedStates = [
        // 'texas',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // -------------------------------------------------------------
        // SITE OFFLINE CHECK
        // -------------------------------------------------------------
        // Allow all requests starting with /admin or /livewire to pass through unconditionally
        if (!$request->is('admin') && !$request->is('admin/*') && !$request->is('livewire/*')) {
            $settings = [];
            try {
                $settings = json_decode(\Illuminate\Support\Facades\Storage::get('settings.json') ?? '{}', true);
            } catch (\Exception $e) {}

            if (isset($settings['site_offline']) && $settings['site_offline'] === true) {
                abort(503, 'Service Unavailable');
            }
        }
        // -------------------------------------------------------------
        // Always allow in local development
        if (app()->environment('local')) {
            return $next($request);
        }

        $ip = $request->ip();

        // Always allow private/local IPs (server health checks, etc.)
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $next($request);
        }

        // Cache geo result per IP for 24 hours to avoid hitting API on every request
        $geo = Cache::remember("geoblock_{$ip}", now()->addHours(24), function () use ($ip) {
            try {
                $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,city,regionName,countryCode',
                ]);

                if ($response->successful() && $response->json('status') === 'success') {
                    return [
                        'city'    => strtolower($response->json('city', '')),
                        'state'   => strtolower($response->json('regionName', '')),
                        'country' => strtolower($response->json('countryCode', '')),
                    ];
                }
            } catch (\Throwable) {
                // If API is unreachable, fail open (allow the request)
            }

            return null;
        });

        if ($geo) {
            $cityBlocked  = in_array($geo['city'], $this->blockedCities);
            $stateBlocked = !empty($this->blockedStates) && in_array($geo['state'], $this->blockedStates);

            if ($cityBlocked || $stateBlocked) {
                abort(403, 'Access is not available in your region.');
            }
        }

        return $next($request);
    }
}
