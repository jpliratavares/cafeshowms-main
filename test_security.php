<?php

declare(strict_types=1);

/**
 * Script de teste para validar as funções de segurança
 * 
 * Use: php test_security.php
 */

require_once __DIR__ . '/public/security.php';

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  TESTE DE FUNÇÕES DE SEGURANÇA DO BACKOFFICE          ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

$tests = 0;
$passed = 0;

// Teste 1: Validação de Email
echo "[TESTE 1] Validação de Email\n";
$tests++;
$validEmails = ['admin@cafe.com', 'contato@cafeshow.com.br'];
$invalidEmails = ['admin@', '@cafe.com', 'noemail'];

$allValid = true;
foreach ($validEmails as $email) {
    if (!validateEmail($email)) {
        $allValid = false;
        echo "  ✗ Email válido rejeitado: $email\n";
    }
}

foreach ($invalidEmails as $email) {
    if (validateEmail($email)) {
        $allValid = false;
        echo "  ✗ Email inválido aceito: $email\n";
    }
}

if ($allValid) {
    echo "  ✓ Validação de email funcionando\n";
    $passed++;
} else {
    echo "  ✗ Falha na validação de email\n";
}
echo "\n";

// Teste 2: Validação de Caminho de Imagem
echo "[TESTE 2] Validação de Caminho de Imagem (Path Traversal Protection)\n";
$tests++;
$validPaths = ['assets/produtos/cafe.jpg', 'assets/marcas/logo.png'];
$invalidPaths = ['../../../etc/passwd', 'assets/../../../etc/passwd', 'http://malicious.com/image.jpg', '//malicious.com/image.jpg'];

$allValid = true;
foreach ($validPaths as $path) {
    if (!validateImagePath($path)) {
        $allValid = false;
        echo "  ✗ Caminho válido rejeitado: $path\n";
    }
}

foreach ($invalidPaths as $path) {
    if (validateImagePath($path)) {
        $allValid = false;
        echo "  ✗ Caminho inválido aceito: $path\n";
    }
}

if ($allValid) {
    echo "  ✓ Proteção contra path traversal funcionando\n";
    $passed++;
} else {
    echo "  ✗ Falha na proteção contra path traversal\n";
}
echo "\n";

// Teste 3: Sanitização de Input
echo "[TESTE 3] Sanitização de Input (XSS Protection)\n";
$tests++;
$maliciousInput = '<script>alert("XSS")</script>Café';
$sanitized = sanitizeInput($maliciousInput);

if (strpos($sanitized, '<script>') === false && strpos($sanitized, 'Café') !== false) {
    echo "  ✓ Input sanitizado corretamente\n";
    echo "    Original: " . $maliciousInput . "\n";
    echo "    Sanitized: " . $sanitized . "\n";
    $passed++;
} else {
    echo "  ✗ Falha na sanitização de input\n";
}
echo "\n";

// Teste 4: Sanitização de Instagram Embed
echo "[TESTE 4] Sanitização de Instagram Embed\n";
$tests++;
$maliciousEmbed = '<blockquote class="instagram-media"><p>Post</p><script>alert("XSS")</script></blockquote>';
$sanitized = sanitizeInstagramEmbed($maliciousEmbed);

if (strpos($sanitized, '<script>') === false) {
    echo "  ✓ Script removido de Instagram embed\n";
    $passed++;
} else {
    echo "  ✗ Falha na sanitização de embed\n";
}
echo "\n";

// Teste 5: Password Hash Verification
echo "[TESTE 5] Verificação de Password com Bcrypt\n";
$tests++;
$testPassword = 'cafeshow123';
$hash = password_hash($testPassword, PASSWORD_BCRYPT);

if (validatePassword($testPassword, $hash)) {
    echo "  ✓ Password verificado corretamente\n";
    $passed++;
} else {
    echo "  ✗ Falha na verificação de password\n";
}

if (!validatePassword('wrongpassword', $hash)) {
    echo "  ✓ Password incorreta rejeitada\n";
} else {
    echo "  ✗ Password incorreta foi aceita\n";
}
echo "\n";

// Teste 6: CSRF Token Generation
echo "[TESTE 6] CSRF Token Generation\n";
$tests++;
session_start();
$token1 = generateCSRFToken();
$token2 = generateCSRFToken();

if ($token1 === $token2 && !empty($token1) && strlen($token1) === 64) {
    echo "  ✓ Token CSRF gerado corretamente\n";
    echo "    Token: " . substr($token1, 0, 20) . "...\n";
    $passed++;
} else {
    echo "  ✗ Falha na geração de token CSRF\n";
}
echo "\n";

// Teste 7: CSRF Token Validation
echo "[TESTE 7] CSRF Token Validation\n";
$tests++;
$tokenToValidate = $_SESSION['csrf_token'];

if (validateCSRFToken($tokenToValidate)) {
    echo "  ✓ Token CSRF validado corretamente\n";
    $passed++;
} else {
    echo "  ✗ Falha na validação de token CSRF\n";
}

if (!validateCSRFToken('token_falso')) {
    echo "  ✓ Token inválido rejeitado\n";
} else {
    echo "  ✗ Token inválido foi aceito\n";
}
echo "\n";

// Teste 8: Credenciais e Configuração
echo "[TESTE 8] Carregamento de Credenciais\n";
$tests++;
$creds = getAdminCredentials();

if (!empty($creds['user']) && !empty($creds['password_hash'])) {
    echo "  ✓ Credenciais carregadas corretamente\n";
    echo "    Usuário: " . $creds['user'] . "\n";
    echo "    Password Hash: " . substr($creds['password_hash'], 0, 20) . "...\n";
    $passed++;
} else {
    echo "  ✗ Falha ao carregar credenciais\n";
}
echo "\n";

// Resumo
echo "╔════════════════════════════════════════════════════════╗\n";
printf("║  RESULTADO: %d/%d testes passaram                    ║\n", $passed, $tests);
echo "╚════════════════════════════════════════════════════════╝\n";

if ($passed === $tests) {
    echo "✓ Todas as funcionalidades de segurança estão operacionais!\n";
    exit(0);
} else {
    echo "✗ Alguns testes falharam. Revise a configuração.\n";
    exit(1);
}
