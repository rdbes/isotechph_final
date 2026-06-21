<?php

if (!function_exists('cms_session_start')) {
    function cms_session_start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        
        
        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        );

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('cms_is_https')) {
    function cms_is_https(): bool
    {
        return (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        );
    }
}

if (!function_exists('cms_auth_secret')) {
    function cms_auth_secret(): string
    {
        
        
        if (function_exists('env_config')) {
            $secret = env_config('CMS_AUTH_SECRET', '');
            if ($secret !== '') {
                return $secret;
            }

            $appKey = env_config('APP_KEY', '');
            if ($appKey !== '') {
                return $appKey;
            }

            $dbPassword = env_config('DB_PASSWORD', '');
            if ($dbPassword !== '') {
                return $dbPassword;
            }
        }

        return 'isotechph-cms-auth-fallback';
    }
}

if (!function_exists('cms_set_auth_cookie')) {
    function cms_set_auth_cookie(int $adminId, string $adminName): void
    {
        
        
        $expires = time() + 86400;
        $payload = base64_encode(json_encode([
            'id' => $adminId,
            'name' => $adminName,
            'exp' => $expires,
        ]));
        $signature = hash_hmac('sha256', $payload, cms_auth_secret());

        setcookie('isotech_cms_auth', $payload . '.' . $signature, [
            'expires' => $expires,
            'path' => '/',
            'secure' => cms_is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

if (!function_exists('cms_restore_auth_from_cookie')) {
    function cms_restore_auth_from_cookie(): bool
    {
        if (!empty($_SESSION['admin_id'])) {
            return true;
        }

        $cookie = $_COOKIE['isotech_cms_auth'] ?? '';
        if ($cookie === '' || !str_contains($cookie, '.')) {
            return false;
        }

        [$payload, $signature] = explode('.', $cookie, 2);
        $expected = hash_hmac('sha256', $payload, cms_auth_secret());
        if (!hash_equals($expected, $signature)) {
            return false;
        }

        $data = json_decode(base64_decode($payload, true) ?: '', true);
        if (!is_array($data) || empty($data['id']) || empty($data['name']) || empty($data['exp'])) {
            return false;
        }

        if ((int)$data['exp'] < time()) {
            return false;
        }

        $_SESSION['admin_id'] = (int)$data['id'];
        $_SESSION['admin_name'] = (string)$data['name'];

        return true;
    }
}

if (!function_exists('cms_clear_auth_cookie')) {
    function cms_clear_auth_cookie(): void
    {
        setcookie('isotech_cms_auth', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => cms_is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

if (!function_exists('cms_auth_token')) {
    function cms_auth_token(): string
    {
        $adminId = (int)($_SESSION['admin_id'] ?? 0);
        $adminName = (string)($_SESSION['admin_name'] ?? '');
        if ($adminId <= 0 || $adminName === '') {
            return '';
        }

        
        
        $expires = time() + 3600;
        $payload = base64_encode(json_encode([
            'id' => $adminId,
            'name' => $adminName,
            'exp' => $expires,
        ]));
        $signature = hash_hmac('sha256', $payload, cms_auth_secret());

        return $payload . '.' . $signature;
    }
}

if (!function_exists('cms_restore_auth_from_token')) {
    function cms_restore_auth_from_token(): bool
    {
        if (!empty($_SESSION['admin_id'])) {
            return true;
        }

        $token = $_GET['auth'] ?? $_POST['auth'] ?? '';
        if ($token === '' && !empty($_SERVER['HTTP_REFERER'])) {
            $referer = parse_url($_SERVER['HTTP_REFERER']);
            if (!empty($referer['query'])) {
                parse_str($referer['query'], $refererQuery);
                $token = $refererQuery['auth'] ?? '';
            }
        }

        if (!is_string($token) || $token === '' || !str_contains($token, '.')) {
            return false;
        }

        [$payload, $signature] = explode('.', $token, 2);
        $expected = hash_hmac('sha256', $payload, cms_auth_secret());
        if (!hash_equals($expected, $signature)) {
            return false;
        }

        $data = json_decode(base64_decode($payload, true) ?: '', true);
        if (!is_array($data) || empty($data['id']) || empty($data['name']) || empty($data['exp'])) {
            return false;
        }

        if ((int)$data['exp'] < time()) {
            return false;
        }

        $_SESSION['admin_id'] = (int)$data['id'];
        $_SESSION['admin_name'] = (string)$data['name'];
        cms_set_auth_cookie((int)$data['id'], (string)$data['name']);

        return true;
    }
}

if (!function_exists('cms_is_authenticated')) {
    function cms_is_authenticated(): bool
    {
        return cms_restore_auth_from_cookie() || cms_restore_auth_from_token();
    }
}
