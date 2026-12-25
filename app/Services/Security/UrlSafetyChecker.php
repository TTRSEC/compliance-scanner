<?php

namespace App\Services\Security;

/**
 * UrlSafetyChecker validates URLs against SSRF-sensitive targets.
 */
class UrlSafetyChecker
{
    /**
     * Public ranges that PHP's global-range filter may accept but that can
     * still reach internal hosts: multicast, 6to4, Teredo and NAT64.
     */
    private const EXTRA_BLOCKED_CIDRS = [
        '224.0.0.0/4',
        '2002::/16',
        '2001::/32',
        '64:ff9b::/96',
        'fec0::/10',
        'ff00::/8',
    ];

    /**
     * @return array{0: bool, 1: ?string}
     */
    public function validate(string $url): array
    {
        [$ok, $message] = $this->inspect($url);

        return [$ok, $message];
    }

    /**
     * Validates the URL and returns the IPs that passed. The caller must
     * connect to one of these IPs. A second DNS lookup could return another one.
     *
     * @return array{0: bool, 1: ?string, 2: list<string>}
     */
    public function inspect(string $url): array
    {
        $parts = parse_url($url);
        if (! $parts || empty($parts['scheme']) || empty($parts['host'])) {
            return [false, 'Geçersiz URL formatı.', []];
        }

        if (! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return [false, 'Sadece http/https URL kabul edilir.', []];
        }

        $host = strtolower(trim($parts['host'], '[]'));
        if (rtrim($host, '.') === 'localhost') {
            return [false, 'Localhost URL kabul edilmez.', []];
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : $this->resolveHost($host);
        if ($ips === []) {
            return [false, 'Alan adı çözümlenemedi.', []];
        }

        foreach ($ips as $ip) {
            if ($this->isBlockedIp($ip)) {
                return [false, 'Özel IP aralığına erişim engellendi.', []];
            }
        }

        return [true, null, $ips];
    }

    /**
     * @return list<string>
     */
    protected function resolveHost(string $host): array
    {
        $ips = [];

        $records = @dns_get_record($host, DNS_A + DNS_AAAA);
        foreach (is_array($records) ? $records : [] as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;
            if ($ip) {
                $ips[] = $ip;
            }
        }

        return array_values(array_unique($ips ?: (gethostbynamel($host) ?: [])));
    }

    private function isBlockedIp(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return true;
        }

        foreach (self::EXTRA_BLOCKED_CIDRS as $cidr) {
            if ($this->isInCidr($ip, $cidr)) {
                return true;
            }
        }

        // IPv4-mapped (::ffff:a.b.c.d) and IPv4-compatible (::a.b.c.d) addresses.
        $packed = inet_pton($ip);

        return strlen($packed) === 16 && str_starts_with($packed, str_repeat("\0", 10));
    }

    private function isInCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = explode('/', $cidr, 2);
        $ipBytes = inet_pton($ip);
        $subnetBytes = inet_pton($subnet);
        if (strlen($ipBytes) !== strlen($subnetBytes)) {
            return false;
        }

        $toBits = fn (string $bytes): string => implode('', array_map(
            fn (string $byte): string => str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT),
            str_split($bytes)
        ));

        return strncmp($toBits($ipBytes), $toBits($subnetBytes), (int) $bits) === 0;
    }
}
