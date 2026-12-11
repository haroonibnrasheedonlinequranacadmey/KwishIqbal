<?php
declare(strict_types=1);

/**
 * Server-side Supabase Data API client.
 * Requires SUPABASE_URL and SUPABASE_PUBLISHABLE_KEY in the host environment.
 * Uses the current user's access token so PostgreSQL RLS remains authoritative.
 * Never use or expose a service-role key in this class.
 */
final class SupabaseClient
{
    private string $url;
    private string $apiKey;
    private ?string $accessToken;

    public function __construct(?string $accessToken = null)
    {
        $this->url = rtrim((string)getenv('SUPABASE_URL'), '/');
        $this->apiKey = (string)getenv('SUPABASE_PUBLISHABLE_KEY');
        $this->accessToken = $accessToken;
        if ($this->url === '' || $this->apiKey === '') {
            throw new RuntimeException('Supabase environment is not configured.');
        }
        if (!function_exists('curl_init')) {
            throw new RuntimeException('PHP cURL extension is required.');
        }
    }

    public function request(string $method, string $resource, ?array $payload = null, array $query = []): array
    {
        if (strtoupper($method) === 'GET' && $payload !== null && $query === []) { $query = $payload; $payload = null; }
        $resource = ltrim($resource, '/');
        if (!preg_match('/^[a-zA-Z0-9_.,()=*]+$/', $resource)) {
            throw new InvalidArgumentException('Invalid Supabase resource path.');
        }
        $url = $this->url . '/rest/v1/' . $resource;
        if ($query) $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $headers = [
            'apikey: ' . $this->apiKey,
            'Authorization: Bearer ' . ($this->accessToken ?: $this->apiKey),
            'Accept: application/json',
        ];
        if ($payload !== null) { $headers[] = 'Content-Type: application/json'; $headers[] = 'Prefer: return=representation'; }
        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        if ($payload !== null) curl_setopt($handle, CURLOPT_POSTFIELDS, json_encode($payload, JSON_THROW_ON_ERROR));
        $body = curl_exec($handle);
        $status = (int)curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);
        curl_close($handle);
        if ($body === false) throw new RuntimeException('Supabase transport error: ' . $error);
        $decoded = json_decode((string)$body, true);
        if ($status < 200 || $status >= 300) {
            $message = is_array($decoded) ? ($decoded['message'] ?? 'Request failed') : 'Request failed';
            throw new RuntimeException('Supabase API HTTP ' . $status . ': ' . $message);
        }
        return is_array($decoded) ? $decoded : [];
    }
}
