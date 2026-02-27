<?php

declare(strict_types=1);

// Configurar headers de segurança
function setSecurityHeaders(): void
{
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Content-Security-Policy: default-src \'self\'; script-src \'self\'; style-src \'self\' \'unsafe-inline\'; img-src \'self\' data: https:; font-src \'self\'');
}

// Gerar CSRF token
function generateCSRFToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validar CSRF token
function validateCSRFToken(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Rate limiting para login (máx 5 tentativas por 15 minutos por IP)
function checkLoginAttempts(): bool
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $lockoutFile = __DIR__ . '/../data/.lockout_' . md5($ip);
    
    if (file_exists($lockoutFile)) {
        $data = json_decode(file_get_contents($lockoutFile), true);
        $timeout = 900; // 15 minutos em segundos
        
        if (time() - $data['timestamp'] < $timeout) {
            if ($data['attempts'] >= 5) {
                return false;
            }
        } else {
            unlink($lockoutFile);
        }
    }
    
    return true;
}

// Registrar tentativa de login
function recordLoginAttempt(bool $success): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $lockoutFile = __DIR__ . '/../data/.lockout_' . md5($ip);
    
    if ($success) {
        if (file_exists($lockoutFile)) {
            unlink($lockoutFile);
        }
        return;
    }
    
    $data = ['timestamp' => time(), 'attempts' => 1];
    
    if (file_exists($lockoutFile)) {
        $existing = json_decode(file_get_contents($lockoutFile), true);
        $timeout = 900;
        
        if (time() - $existing['timestamp'] < $timeout) {
            $data['attempts'] = $existing['attempts'] + 1;
        }
    }
    
    file_put_contents($lockoutFile, json_encode($data));
}

// Obter credenciais de forma segura
function getAdminCredentials(): array
{
    // Prioridade: variáveis de ambiente > arquivo de configuração > valores padrão seguros
    $user = $_ENV['ADMIN_USER'] ?? $_SERVER['ADMIN_USER'] ?? null;
    $password = $_ENV['ADMIN_PASSWORD'] ?? $_SERVER['ADMIN_PASSWORD'] ?? null;
    
    // Se não encontrar em variáveis de ambiente, tentar arquivo de configuração privado
    if (!$user || !$password) {
        $configFile = __DIR__ . '/../.env.local';
        if (file_exists($configFile) && is_readable($configFile)) {
            $env = parse_ini_file($configFile);
            $user = $user ?? ($env['ADMIN_USER'] ?? null);
            $password = $password ?? ($env['ADMIN_PASSWORD'] ?? null);
        }
    }
    
    // Valores padrão (MUDE IMEDIATAMENTE!)
    if (!$user || !$password) {
        $user = 'admin';
        // Usar hash bcrypt ao invés de plain text
        $password = password_hash('cafeshow123', PASSWORD_BCRYPT);
    }
    
    return ['user' => $user, 'password_hash' => $password];
}

// Validar senha com hash bcrypt
function validatePassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

// Regenerar session ID após login
function regenerateSessionId(): void
{
    session_regenerate_id(true);
}

// Validar se sessão está ativa e não expirou (timeout de 1 hora)
function validateSession(): bool
{
    $timeout = 3600; // 1 hora
    
    if (!isset($_SESSION['admin_logged_in'])) {
        return false;
    }
    
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
        return true;
    }
    
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_destroy();
        return false;
    }
    
    $_SESSION['last_activity'] = time();
    return true;
}

// Sanitizar entrada de usuário
function sanitizeInput(mixed $input): string
{
    if (!is_string($input)) {
        return '';
    }
    
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validar email
function validateEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validar URL
function validateImagePath(string $path): bool
{
    // Apenas aceitar caminhos relativos dentro da pasta public/assets
    if (strpos($path, '..') !== false || strpos($path, '//') !== false) {
        return false;
    }
    
    if (!preg_match('#^assets/[a-zA-Z0-9_/.-]+$#', $path)) {
        return false;
    }
    
    return true;
}

// Sanitizar conteúdo HTML do Instagram (apenas iframes específicos)
function sanitizeInstagramEmbed(string $html): string
{
    // Remover qualquer script ou evento
    $html = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i', '', $html);
    $html = preg_replace('/\bon\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);
    $html = preg_replace('/\bon\w+\s*=\s*[^\s>]*/i', '', $html);
    
    // Permitir apenas iframes de formadores confiáveis
    $allowedDomains = ['elfsight.com', 'snapwidget.com', 'juicer.io', 'www.instagram.com'];
    
    if (!empty($html)) {
        $valid = false;
        foreach ($allowedDomains as $domain) {
            if (strpos($html, $domain) !== false) {
                $valid = true;
                break;
            }
        }
        
        if (!$valid) {
            return '';
        }
    }
    
    return $html;
}
