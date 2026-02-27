<?php

declare(strict_types=1);

// Definir header JSON imediatamente
header('Content-Type: application/json; charset=utf-8');

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
    'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
]);

require __DIR__ . '/bootstrap.php';

// Validar se usuário está logado
if (empty($_SESSION['admin_logged_in']) || !validateSession()) {
    http_response_code(401);
    echo json_encode(['error' => 'Acesso negado. Você precisa estar logado.']);
    exit;
}

// Validar CSRF token se fornecido
if (!empty($_POST['csrf_token'])) {
    if (!validateCSRFToken((string) $_POST['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Token de segurança inválido.']);
        exit;
    }
}

// Validar se arquivo foi enviado
if (empty($_FILES) || empty($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Nenhum arquivo foi enviado.']);
    exit;
}

$file = $_FILES['image'];

// Verificar erros de upload
if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'Arquivo maior que o limite do servidor.',
        UPLOAD_ERR_FORM_SIZE => 'Arquivo maior que o permitido.',
        UPLOAD_ERR_PARTIAL => 'Upload incompleto.',
        UPLOAD_ERR_NO_FILE => 'Nenhum arquivo foi enviado.',
        UPLOAD_ERR_NO_TMP_DIR => 'Erro no servidor.',
        UPLOAD_ERR_CANT_WRITE => 'Erro ao salvar arquivo.',
        UPLOAD_ERR_EXTENSION => 'Extensão não permitida.',
    ];
    $errorMsg = $errors[$file['error']] ?? 'Erro desconhecido.';
    http_response_code(400);
    echo json_encode(['error' => $errorMsg]);
    exit;
}

// Validações de segurança
$maxSize = 5 * 1024 * 1024; // 5MB
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

// Validar tamanho
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'Arquivo muito grande. Máximo: 5MB']);
    exit;
}

// Validar MIME type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Tipo de arquivo inválido. Apenas JPG, PNG e WebP.']);
    exit;
}

// Validar extensão
$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($extension, $allowedExtensions, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Extensão inválida.']);
    exit;
}

// Criar diretório se não existir
$uploadDir = __DIR__ . '/../assets/produtos';
if (!is_dir($uploadDir)) {
    $created = @mkdir($uploadDir, 0755, true);
    if (!$created) {
        http_response_code(500);
        echo json_encode(['error' => 'Não foi possível criar o diretório de upload.']);
        exit;
    }
}

// Gerar nome único e seguro
$timestamp = (string) time();
$random = bin2hex(random_bytes(4));
$newFilename = $timestamp . '-' . $random . '.' . $extension;
$filepath = $uploadDir . '/' . $newFilename;

// Mover arquivo
if (!move_uploaded_file($file['tmp_name'], $filepath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao salvar o arquivo no servidor.']);
    exit;
}

// Definir permissões do arquivo
@chmod($filepath, 0644);

// Retornar caminho relativo para usar no JSON
$relativePath = 'assets/produtos/' . $newFilename;

http_response_code(200);
echo json_encode([
    'success' => true,
    'imagePath' => $relativePath,
    'filename' => $newFilename
]);


