<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use App\Models\VisitorPageVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (!$this->shouldTrack($request, $response)) {
                return $response;
            }

            if (!Schema::hasTable('visitors') || !Schema::hasTable('visitor_page_visits')) {
                return $response;
            }

            $ip = $this->resolveClientIp($request);
            $now = now();
            $pageUrl = Str::limit($request->fullUrl(), 500, '');
            $pagePath = '/' . ltrim($request->path(), '/');
            $pageTitle = $this->resolvePageTitle($request, $response);
            $referrer = $request->headers->get('referer');
            $referrer = $referrer ? Str::limit($referrer, 500, '') : null;
            $userAgent = Str::limit((string) $request->userAgent(), 1000, '');
            $uaInfo = $this->parseUserAgent($userAgent);

            // Unique IP: only one row per IP address in `visitors`
            $visitor = Visitor::where('ip_address', $ip)->first();

            if (!$visitor) {
                $geo = $this->lookupGeoLocation($ip);

                $visitor = Visitor::create([
                    'ip_address' => $ip,
                    'country' => $geo['country'],
                    'country_code' => $geo['country_code'],
                    'region' => $geo['region'],
                    'city' => $geo['city'],
                    'isp' => $geo['isp'],
                    'latitude' => $geo['latitude'],
                    'longitude' => $geo['longitude'],
                    'user_agent' => $userAgent ?: null,
                    'browser' => $uaInfo['browser'],
                    'platform' => $uaInfo['platform'],
                    'device' => $uaInfo['device'],
                    'referrer' => $referrer,
                    'first_page' => Str::limit($pagePath, 500, ''),
                    'last_page' => Str::limit($pagePath, 500, ''),
                    'visits_count' => 1,
                    'first_visited_at' => $now,
                    'last_visited_at' => $now,
                ]);
            } else {
                $updates = [
                    'last_page' => Str::limit($pagePath, 500, ''),
                    'last_visited_at' => $now,
                    'visits_count' => ($visitor->visits_count ?? 0) + 1,
                ];

                if (empty($visitor->country) || $visitor->country === 'Unknown') {
                    $geo = $this->lookupGeoLocation($ip);
                    if (!empty($geo['country']) && $geo['country'] !== 'Unknown') {
                        $updates['country'] = $geo['country'];
                        $updates['country_code'] = $geo['country_code'];
                        $updates['region'] = $geo['region'];
                        $updates['city'] = $geo['city'];
                        $updates['isp'] = $geo['isp'];
                        $updates['latitude'] = $geo['latitude'];
                        $updates['longitude'] = $geo['longitude'];
                    }
                }

                if (empty($visitor->browser) && $uaInfo['browser']) {
                    $updates['browser'] = $uaInfo['browser'];
                    $updates['platform'] = $uaInfo['platform'];
                    $updates['device'] = $uaInfo['device'];
                }

                $visitor->update($updates);
            }

            // Record every visited page in full history for this IP
            VisitorPageVisit::create([
                'visitor_id' => $visitor->id,
                'ip_address' => $ip,
                'page_url' => $pageUrl,
                'page_path' => Str::limit($pagePath, 255, ''),
                'page_title' => $pageTitle ? Str::limit($pageTitle, 255, '') : null,
                'referrer' => $referrer,
                'visited_at' => $now,
            ]);
        } catch (\Throwable $e) {
            // Never disrupt frontend rendering due to analytics errors
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return false;
        }

        $path = trim($request->path(), '/');
        $skipPrefixes = ['admin', 'setup-database', 'up', 'sitemap.xml', 'robots.txt', 'llms.txt', 'favicon', 'assets', 'uploads'];
        foreach ($skipPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return false;
            }
        }

        return true;
    }

    protected function resolveClientIp(Request $request): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'HTTP_CLIENT_IP',
        ];

        foreach ($headers as $header) {
            $value = $request->server($header);
            if ($value) {
                $parts = explode(',', $value);
                $candidate = trim($parts[0]);
                if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                    return $candidate;
                }
            }
        }

        return $request->ip() ?: '0.0.0.0';
    }

    protected function resolvePageTitle(Request $request, Response $response): ?string
    {
        $content = $response->getContent();
        if (is_string($content) && preg_match('/<title[^>]*>(.*?)<\/title>/is', $content, $matches)) {
            $title = html_entity_decode(trim(strip_tags($matches[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($title !== '') {
                return preg_replace('/\s+/', ' ', $title);
            }
        }

        $routeName = $request->route()?->getName();
        if ($routeName) {
            return ucwords(str_replace(['.', '-', '_'], ' ', $routeName));
        }

        return '/' . ltrim($request->path(), '/');
    }

    protected function lookupGeoLocation(string $ip): array
    {
        $empty = [
            'country' => 'Unknown',
            'country_code' => null,
            'region' => null,
            'city' => null,
            'isp' => null,
            'latitude' => null,
            'longitude' => null,
        ];

        // Local or private IP check
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return [
                'country' => 'Local Network',
                'country_code' => 'LOCAL',
                'region' => null,
                'city' => 'Localhost',
                'isp' => 'Local',
                'latitude' => null,
                'longitude' => null,
            ];
        }

        $url = "http://ip-api.com/json/" . urlencode($ip) . "?fields=status,country,countryCode,regionName,city,lat,lon,isp";
        $raw = null;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT => 2,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'PearlconRailAnalytics/1.0',
            ]);
            $raw = @curl_exec($ch);
            curl_close($ch);
        } elseif (ini_get('allow_url_fopen')) {
            $ctx = stream_context_create([
                'http' => [
                    'timeout' => 2,
                    'ignore_errors' => true,
                ],
            ]);
            $raw = @file_get_contents($url, false, $ctx);
        }

        if ($raw) {
            $data = json_decode($raw, true);
            if (is_array($data) && ($data['status'] ?? '') === 'success') {
                return [
                    'country' => $data['country'] ?? 'Unknown',
                    'country_code' => $data['countryCode'] ?? null,
                    'region' => $data['regionName'] ?? null,
                    'city' => $data['city'] ?? null,
                    'isp' => isset($data['isp']) ? Str::limit($data['isp'], 150, '') : null,
                    'latitude' => isset($data['lat']) ? (float) $data['lat'] : null,
                    'longitude' => isset($data['lon']) ? (float) $data['lon'] : null,
                ];
            }
        }

        return $empty;
    }

    protected function parseUserAgent(string $ua): array
    {
        $browser = 'Unknown';
        $platform = 'Unknown';
        $device = 'Desktop';

        if ($ua === '') {
            return compact('browser', 'platform', 'device');
        }

        // Device
        if (preg_match('/bot|crawl|spider|slurp|mediapartners/i', $ua)) {
            $device = 'Bot';
        } elseif (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
            $device = 'Mobile';
        }

        // Platform
        if (preg_match('/windows nt 10/i', $ua)) {
            $platform = 'Windows';
        } elseif (preg_match('/windows/i', $ua)) {
            $platform = 'Windows';
        } elseif (preg_match('/android/i', $ua)) {
            $platform = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $ua)) {
            $platform = 'iOS';
        } elseif (preg_match('/mac os x|macintosh/i', $ua)) {
            $platform = 'macOS';
        } elseif (preg_match('/linux/i', $ua)) {
            $platform = 'Linux';
        }

        // Browser
        if (preg_match('/edg\//i', $ua)) {
            $browser = 'Edge';
        } elseif (preg_match('/opr\/|opera/i', $ua)) {
            $browser = 'Opera';
        } elseif (preg_match('/chrome|crios/i', $ua)) {
            $browser = 'Chrome';
        } elseif (preg_match('/firefox|fxios/i', $ua)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/i', $ua)) {
            $browser = 'Safari';
        } elseif (preg_match('/msie|trident/i', $ua)) {
            $browser = 'Internet Explorer';
        }

        return compact('browser', 'platform', 'device');
    }
}
