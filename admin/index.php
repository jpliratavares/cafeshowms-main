<?php

declare(strict_types=1);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
    'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
]);

require __DIR__ . '/../public/bootstrap.php';

setSecurityHeaders();

// Validar sessão existente
if (isset($_SESSION['admin_logged_in'])) {
    if (!validateSession()) {
        session_destroy();
        $_SESSION = [];
    }
}

$data = loadSiteData();
$error = null;
$success = null;
$isLoggedIn = false;

// Login
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    if (!checkLoginAttempts()) {
        $error = 'Muitas tentativas de login. Tente novamente em 15 minutos.';
    } elseif (!isset($_POST['csrf_token']) || !validateCSRFToken((string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Requisição inválida. Tente novamente.';
    } else {
        $username = sanitizeInput((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        
        $credentials = getAdminCredentials();
        
        // Validar credenciais
        $isValid = ($username === $credentials['user'] && 
                    validatePassword($password, $credentials['password_hash']));
        
        if ($isValid && !empty($username) && !empty($password)) {
            recordLoginAttempt(true);
            regenerateSessionId();
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['last_activity'] = time();
            header('Location: index.php');
            exit;
        }
        
        recordLoginAttempt(false);
        $error = 'Credenciais inválidas.';
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    $_SESSION = [];
    header('Location: index.php');
    exit;
}

$isLoggedIn = !empty($_SESSION['admin_logged_in']) && validateSession();

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar CSRF token em todas as ações
    if (!isset($_POST['csrf_token']) || !validateCSRFToken((string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Requisição inválida. Tente novamente.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'update_site') {
            $email = sanitizeInput((string) ($_POST['email'] ?? ''));
            
            // Validar email se fornecido
            if (!empty($email) && !validateEmail($email)) {
                $error = 'E-mail inválido.';
            } else {
                $data['site']['headline'] = sanitizeInput((string) ($_POST['headline'] ?? ''));
                $data['site']['description'] = sanitizeInput((string) ($_POST['description'] ?? ''));
                $data['site']['contact']['phone'] = sanitizeInput((string) ($_POST['phone'] ?? ''));
                $data['site']['contact']['email'] = $email;
                $data['site']['contact']['whatsapp'] = sanitizeInput((string) ($_POST['whatsapp'] ?? ''));
                $data['site']['address']['street'] = sanitizeInput((string) ($_POST['street'] ?? ''));
                $data['site']['address']['district'] = sanitizeInput((string) ($_POST['district'] ?? ''));
                $data['site']['address']['city'] = sanitizeInput((string) ($_POST['city'] ?? ''));
                $data['site']['address']['state'] = sanitizeInput((string) ($_POST['state'] ?? ''));
                $data['site']['address']['zip'] = sanitizeInput((string) ($_POST['zip'] ?? ''));
                $data['site']['instagram_embed'] = sanitizeInstagramEmbed((string) ($_POST['instagram_embed'] ?? ''));

                $success = saveSiteData($data) ? 'Informações da loja atualizadas.' : 'Erro ao salvar alterações.';
            }
        }

        if ($action === 'update_credentials') {
            $credentials = getAdminCredentials();
            $currentPassword = (string) ($_POST['current_password'] ?? '');
            $newUser = sanitizeInput((string) ($_POST['new_user'] ?? ''));
            $newPassword = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if (!validatePassword($currentPassword, $credentials['password_hash'])) {
                $error = 'Senha atual incorreta.';
            } elseif (empty($newUser) || empty($newPassword)) {
                $error = 'Novo usuário e nova senha são obrigatórios.';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'A confirmação da nova senha não confere.';
            } else {
                $configFile = __DIR__ . '/../.env.local';
                $env = [];

                if (file_exists($configFile) && is_readable($configFile)) {
                    $parsed = parse_ini_file($configFile);
                    if (is_array($parsed)) {
                        $env = $parsed;
                    }
                }

                $env['ADMIN_USER'] = $newUser;
                $env['ADMIN_PASSWORD'] = password_hash($newPassword, PASSWORD_BCRYPT);

                $lines = [];
                foreach ($env as $key => $value) {
                    $lines[] = $key . '=' . $value;
                }

                $dir = dirname($configFile);
                $savedCreds = is_dir($dir) && is_writable($dir) && @file_put_contents($configFile, implode(PHP_EOL, $lines) . PHP_EOL) !== false;

                if ($savedCreds) {
                    $success = 'Credenciais atualizadas com sucesso.';
                } else {
                    $error = 'Não foi possível salvar as credenciais. Verifique as permissões do servidor.';
                }
            }
        }

        if ($action === 'save_product') {
            $id = (int) ($_POST['id'] ?? 0);
            $image = sanitizeInput((string) ($_POST['image'] ?? ''));
            
            // Validar caminho da imagem se fornecido
            if (!empty($image) && !validateImagePath($image)) {
                $error = 'Caminho de imagem inválido. Use apenas caminhos relativos como "assets/produtos/imagem.jpg".';
            } else {
                $product = [
                    'id' => $id > 0 ? $id : (int) (microtime(true) * 1000),
                    'name' => sanitizeInput((string) ($_POST['name'] ?? '')),
                    'category' => sanitizeInput((string) ($_POST['category'] ?? '')),
                    'description' => sanitizeInput((string) ($_POST['description'] ?? '')),
                    'image' => $image,
                    'price' => sanitizeInput((string) ($_POST['price'] ?? '')),
                    'whatsapp_message' => sanitizeInput((string) ($_POST['whatsapp_message'] ?? '')),
                    'highlight' => isset($_POST['highlight']),
                ];

                // Validar campos obrigatórios
                if (empty($product['name']) || empty($product['category']) || empty($product['description'])) {
                    $error = 'Nome, categoria e descrição são obrigatórios.';
                } else {
                    $updated = false;
                    foreach ($data['products'] as $index => $existing) {
                        if ((int) ($existing['id'] ?? 0) === $product['id']) {
                            $data['products'][$index] = $product;
                            $updated = true;
                            break;
                        }
                    }

                    if (!$updated) {
                        $data['products'][] = $product;
                    }

                    $success = saveSiteData($data) ? 'Produto salvo com sucesso.' : 'Não foi possível salvar o produto.';
                }
            }
        }

        if ($action === 'delete_product') {
            $id = (int) ($_POST['id'] ?? 0);
            $data['products'] = array_values(array_filter(
                $data['products'],
                static fn (array $product): bool => (int) ($product['id'] ?? 0) !== $id
            ));

            $success = saveSiteData($data) ? 'Produto removido.' : 'Erro ao remover produto.';
        }
    }

    $data = loadSiteData();
}

$site = $data['site'] ?? [];
$products = $data['products'] ?? [];
$editingId = (int) ($_GET['edit'] ?? 0);
$currentProduct = ['id' => '', 'name' => '', 'category' => '', 'description' => '', 'image' => '', 'price' => '', 'whatsapp_message' => '', 'highlight' => false];

foreach ($products as $product) {
    if ((int) ($product['id'] ?? 0) === $editingId) {
        $currentProduct = $product;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel administrativo | Café Show</title>
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    * { box-sizing: border-box; }
    
    .admin-body {
      background: #fafafa;
      min-height: 100vh;
      padding: 0;
      margin: 0;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    .admin-header {
      background: #6b4a36;
      color: white;
      padding: 1rem 0;
      border-bottom: 3px solid #4f3729;
    }
    
    .admin-header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
    }
    
    .admin-header h1 {
      margin: 0;
      font-size: 1.25rem;
      font-weight: 600;
    }
    
    .admin-nav {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }
    
    .admin-nav a {
      color: white;
      text-decoration: none;
      padding: 0.5rem 0.75rem;
    }
    
    .admin-nav a:hover {
      text-decoration: underline;
    }
    
    .admin-main {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    
    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f5f5f5;
    }
    
    .login-card {
      background: white;
      border: 1px solid #ddd;
      padding: 2rem;
      width: 100%;
      max-width: 400px;
    }
    
    .login-card h2 {
      margin: 0 0 1.5rem 0;
      color: #2e2119;
      text-align: center;
      font-weight: 600;
    }
    
    .tabs {
      display: flex;
      gap: 0;
      margin-bottom: 2rem;
      border-bottom: 2px solid #ddd;
    }
    
    .tab-button {
      padding: 0.75rem 1.5rem;
      background: none;
      border: none;
      color: #666;
      font-weight: 600;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      margin-bottom: -2px;
    }
    
    .tab-button:hover {
      color: #6b4a36;
    }
    
    .tab-button.active {
      color: #6b4a36;
      border-bottom-color: #6b4a36;
    }
    
    .tab-content {
      display: none;
    }
    
    .tab-content.active {
      display: block;
    }
    
    .card {
      background: white;
      border: 1px solid #ddd;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
    }
    
    .card h2 {
      margin: 0 0 1.5rem 0;
      color: #2e2119;
      font-size: 1.125rem;
      font-weight: 600;
      padding-bottom: 0.75rem;
      border-bottom: 2px solid #6b4a36;
    }
    
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
    }
    
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .form-group.full-width {
      grid-column: 1 / -1;
    }
    
    .form-group label {
      font-weight: 600;
      color: #333;
      font-size: 0.875rem;
    }
    
    .form-group input,
    .form-group textarea,
    .form-group select {
      padding: 0.5rem;
      border: 1px solid #ccc;
      font-size: 1rem;
      font-family: inherit;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      outline: none;
      border-color: #6b4a36;
    }
    
    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }
    
    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem;
      background: #f5f5f5;
      border: 1px solid #ddd;
    }
    
    .checkbox-group input[type="checkbox"] {
      width: 1.25rem;
      height: 1.25rem;
      cursor: pointer;
    }
    
    .checkbox-group label {
      margin: 0;
      cursor: pointer;
    }
    
    .btn-admin {
      padding: 0.625rem 1.25rem;
      border: none;
      font-weight: 600;
      cursor: pointer;
      font-size: 0.9375rem;
    }
    
    .btn-admin.primary {
      background: #6b4a36;
      color: white;
    }
    
    .btn-admin.primary:hover {
      background: #4f3729;
    }
    
    .btn-admin.secondary {
      background: #6c757d;
      color: white;
    }
    
    .btn-admin.secondary:hover {
      background: #5a6268;
    }
    
    .btn-admin.danger {
      background: #dc3545;
      color: white;
    }
    
    .btn-admin.danger:hover {
      background: #c82333;
    }
    
    .btn-admin.ghost {
      background: white;
      color: #6b4a36;
      border: 1px solid #6b4a36;
    }
    
    .btn-admin.ghost:hover {
      background: #6b4a36;
      color: white;
    }
    
    .alert {
      padding: 0.75rem 1rem;
      margin-bottom: 1.5rem;
      border-left: 3px solid;
    }
    
    .alert.success {
      background: #d4edda;
      color: #155724;
      border-left-color: #28a745;
    }
    
    .alert.error {
      background: #f8d7da;
      color: #721c24;
      border-left-color: #dc3545;
    }
    
    .products-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
    }
    
    .products-table thead {
      background: #f5f5f5;
    }
    
    .products-table th {
      padding: 0.75rem;
      text-align: left;
      font-weight: 600;
      color: #333;
      border-bottom: 2px solid #ddd;
    }
    
    .products-table td {
      padding: 0.75rem;
      border-bottom: 1px solid #eee;
    }
    
    .products-table tr:hover {
      background: #fafafa;
    }
    
    .product-image-preview {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border: 1px solid #ddd;
    }
    
    .badge {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .badge.highlight {
      background: #fff3cd;
      color: #856404;
      border: 1px solid #ffc107;
    }
    
    .badge.category {
      background: #e7f3ff;
      color: #004085;
      border: 1px solid #b8daff;
    }
    
    .actions-group {
      display: flex;
      gap: 0.5rem;
    }
    
    .hint-text {
      margin-top: 1rem;
      text-align: center;
      color: #666;
      font-size: 0.875rem;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 2rem;
    }
    
    .stat-card {
      background: white;
      padding: 1.25rem;
      border: 1px solid #ddd;
    }
    
    .stat-card h3 {
      margin: 0;
      font-size: 1.75rem;
      color: #6b4a36;
      font-weight: 600;
    }
    
    .stat-card p {
      margin: 0.5rem 0 0 0;
      color: #666;
      font-size: 0.875rem;
    }
    
    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .products-table {
        font-size: 0.875rem;
      }
      
      .products-table th,
      .products-table td {
        padding: 0.75rem 0.5rem;
      }
    }
  </style>
</head>
<body class="admin-body">
  <?php if (!$isLoggedIn): ?>
    <div class="login-wrapper">
      <div class="login-card">
        <h2>Acesso Administrativo</h2>
        <?php if ($error): ?>
          <div class="alert error"><?= esc($error); ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="form-group">
            <label>Usuário</label>
            <input type="text" name="username" required autofocus autocomplete="username">
          </div>
          <div class="form-group">
            <label>Senha</label>
            <input type="password" name="password" required autocomplete="current-password">
          </div>
          <input type="hidden" name="action" value="login">
          <input type="hidden" name="csrf_token" value="<?= esc(generateCSRFToken()); ?>">
          <button type="submit" class="btn-admin primary" style="width: 100%; margin-top: 1rem;">
            Entrar
          </button>
        </form>
      </div>
    </div>
  <?php else: ?>
    <header class="admin-header">
      <div class="container">
        <h1>Café Show - Painel Administrativo</h1>
        <nav class="admin-nav">
          <a href="../public/index.php" target="_blank">Ver Site</a>
          <a href="?logout=1">Sair</a>
        </nav>
      </div>
    </header>
    
    <main class="admin-main">
      <?php if ($success): ?>
        <div class="alert success"><?= esc($success); ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert error"><?= esc($error); ?></div>
      <?php endif; ?>
      
      <div class="stats-grid">
        <div class="stat-card">
          <h3><?= count($products); ?></h3>
          <p>Total de Produtos</p>
        </div>
        <div class="stat-card">
          <h3><?= count(array_filter($products, fn($p) => !empty($p['highlight']))); ?></h3>
          <p>Produtos em Destaque</p>
        </div>
        <div class="stat-card">
          <h3><?= count(array_unique(array_column($products, 'category'))); ?></h3>
          <p>Categorias Ativas</p>
        </div>
      </div>
      
      <div class="tabs">
        <button type="button" class="tab-button" data-tab="products-tab">Produtos</button>
        <button type="button" class="tab-button" data-tab="add-product-tab">Adicionar Produto</button>
        <button type="button" class="tab-button" data-tab="site-info-tab">Informações do Site</button>
        <button type="button" class="tab-button" data-tab="credentials-tab">Credenciais</button>
      </div>
      
      <div id="products-tab" class="tab-content<?= $editingId > 0 ? '' : ' active'; ?>">
        <div class="card">
          <h2>Lista de Produtos</h2>
          <table class="products-table">
            <thead>
              <tr>
                <th>Imagem</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Destaque</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $product): ?>
                <tr>
                  <td>
                    <?php if (!empty($product['image'])): ?>
                      <img src="../<?= esc($product['image']); ?>" alt="" class="product-image-preview" onerror="this.style.display='none'">
                    <?php else: ?>
                      <span style="color: #999;">Sem imagem</span>
                    <?php endif; ?>
                  </td>
                  <td><strong><?= esc($product['name']); ?></strong></td>
                  <td><span class="badge category"><?= esc($product['category']); ?></span></td>
                  <td>
                    <?php if (!empty($product['highlight'])): ?>
                      <span class="badge highlight">⭐ Destaque</span>
                    <?php else: ?>
                      —
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="actions-group">
                      <a href="?edit=<?= (int) $product['id']; ?>" class="btn-admin ghost" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Editar</a>
                      <form method="post" class="delete-product-form" style="display: inline;">
                        <input type="hidden" name="action" value="delete_product">
                        <input type="hidden" name="id" value="<?= (int) $product['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?= esc(generateCSRFToken()); ?>">
                        <button type="submit" class="btn-admin danger" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Excluir</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <div id="add-product-tab" class="tab-content<?= $editingId > 0 ? ' active' : ''; ?>">
        <div class="card">
          <h2><?= $editingId > 0 ? 'Editar Produto' : 'Novo Produto'; ?></h2>
          <form method="post">
            <input type="hidden" name="action" value="save_product">
            <input type="hidden" name="id" value="<?= esc((string) $currentProduct['id']); ?>">
            <input type="hidden" name="csrf_token" value="<?= esc(generateCSRFToken()); ?>">
            
            <div style="display: flex; gap: 0.75rem; margin-bottom: 1.25rem;">
              <button type="submit" class="btn-admin primary">
                <?= $editingId > 0 ? 'Salvar Alterações' : 'Adicionar Produto'; ?>
              </button>
              <?php if ($editingId > 0): ?>
                <a href="index.php" class="btn-admin secondary">Cancelar</a>
              <?php endif; ?>
            </div>

            <div class="form-grid">
              <div class="form-group">
                <label>Nome do Produto *</label>
                <input type="text" name="name" value="<?= esc($currentProduct['name']); ?>" required>
              </div>
              
              <div class="form-group">
                <label>Categoria *</label>
                <select name="category" required>
                  <option value="">Selecione...</option>
                  <option value="Aluguel de Máquina" <?= $currentProduct['category'] === 'Aluguel de Máquina' ? 'selected' : ''; ?>>Aluguel de Máquina</option>
                  <option value="Venda de Café" <?= $currentProduct['category'] === 'Venda de Café' ? 'selected' : ''; ?>>Venda de Café</option>
                  <option value="Venda de Cappuccino" <?= $currentProduct['category'] === 'Venda de Cappuccino' ? 'selected' : ''; ?>>Venda de Cappuccino</option>
                  <option value="Variados" <?= $currentProduct['category'] === 'Variados' ? 'selected' : ''; ?>>Variados</option>
                </select>
              </div>
              
              <div class="form-group full-width">
                <label>Descrição *</label>
                <textarea name="description" required><?= esc($currentProduct['description']); ?></textarea>
              </div>
              
              <div class="form-group full-width">
                <label>Imagem do Produto *</label>
                <div style="position: relative;">
                  <input type="file" id="image-upload" name="image-file" accept="image/jpeg,image/png,image/webp" style="display: none;">
                  <input type="hidden" id="image-path" name="image" value="<?= esc($currentProduct['image']); ?>">
                  <button type="button" id="upload-button" class="btn-admin primary">
                    📤 Fazer Upload de Imagem
                  </button>
                  <div id="upload-progress" style="display: none; margin-top: 0.75rem; font-size: 0.875rem; color: #6c757d;">
                    Enviando...
                  </div>
                  <div id="upload-preview" style="margin-top: 1rem;">
                    <?php if (!empty($currentProduct['image'])): ?>
                      <img src="../<?= esc($currentProduct['image']); ?>" style="max-width: 150px; max-height: 150px; border-radius: 4px;" alt="Preview">
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              

              
              <div class="form-group full-width">
                <label>Mensagem WhatsApp</label>
                <input type="text" name="whatsapp_message" value="<?= esc($currentProduct['whatsapp_message']); ?>" placeholder="Olá! Gostaria de saber mais sobre...">
              </div>
              
              <div class="form-group full-width">
                <div class="checkbox-group">
                  <input type="checkbox" name="highlight" id="highlight" <?= !empty($currentProduct['highlight']) ? 'checked' : ''; ?>>
                  <label for="highlight">⭐ Exibir como produto em destaque na homepage</label>
                </div>
              </div>
              
            </div>
          </form>
        </div>
      </div>
      
      <div id="site-info-tab" class="tab-content">
        <div class="card">
          <h2>Configurações Gerais do Site</h2>
          <form method="post">
            <input type="hidden" name="action" value="update_site">
            <input type="hidden" name="csrf_token" value="<?= esc(generateCSRFToken()); ?>">
            
            <div class="form-grid">
              <div class="form-group full-width">
                <label>Headline Principal *</label>
                <input type="text" name="headline" value="<?= esc($site['headline']); ?>" required>
              </div>
              
              <div class="form-group full-width">
                <label>Descrição *</label>
                <textarea name="description" required><?= esc($site['description']); ?></textarea>
              </div>
              
              <div class="form-group">
                <label>📞 Telefone</label>
                <input type="text" name="phone" value="<?= esc($site['contact']['phone']); ?>">
              </div>
              
              <div class="form-group">
                <label>📧 E-mail</label>
                <input type="email" name="email" value="<?= esc($site['contact']['email']); ?>">
              </div>
              
              <div class="form-group">
                <label>💬 WhatsApp</label>
                <input type="text" name="whatsapp" value="<?= esc($site['contact']['whatsapp']); ?>" placeholder="5567999990000">
              </div>
              
              <div class="form-group full-width">
                <label>📍 Endereço (Rua)</label>
                <input type="text" name="street" value="<?= esc($site['address']['street']); ?>">
              </div>
              
              <div class="form-group">
                <label>Bairro</label>
                <input type="text" name="district" value="<?= esc($site['address']['district']); ?>">
              </div>
              
              <div class="form-group">
                <label>Cidade</label>
                <input type="text" name="city" value="<?= esc($site['address']['city']); ?>">
              </div>
              
              <div class="form-group">
                <label>Estado</label>
                <input type="text" name="state" value="<?= esc($site['address']['state']); ?>" maxlength="2" placeholder="MS">
              </div>
              
              <div class="form-group">
                <label>CEP</label>
                <input type="text" name="zip" value="<?= esc($site['address']['zip']); ?>" placeholder="00000-000">
              </div>
              
              <div class="form-group full-width">
                <label>Instagram Feed (Código Embed)</label>
                <textarea name="instagram_embed" rows="6" placeholder="Cole aqui o código de embed do Instagram (ex: código do Elfsight, SnapWidget, etc.)"><?= esc($site['instagram_embed'] ?? ''); ?></textarea>
                <small style="color: #6c757d; margin-top: 0.5rem; display: block;">
                  Para adicionar um feed do Instagram, use serviços como:
                  <a href="https://elfsight.com/instagram-feed-instashow/" target="_blank" style="color: #6b4a36;">Elfsight</a>,
                  <a href="https://snapwidget.com/" target="_blank" style="color: #6b4a36;">SnapWidget</a>, ou
                  <a href="https://www.juicer.io/" target="_blank" style="color: #6b4a36;">Juicer</a>.
                  Cole o código completo de embedding aqui.
                </small>
              </div>
              
              <div class="form-group full-width">
                <button type="submit" class="btn-admin primary">Salvar Configurações</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      
      <div id="credentials-tab" class="tab-content">
        <div class="card">
          <h2>Alterar Credenciais de Acesso</h2>
          <form method="post">
            <input type="hidden" name="action" value="update_credentials">
            <input type="hidden" name="csrf_token" value="<?= esc(generateCSRFToken()); ?>">
            
            <div class="form-grid">
              <div class="form-group full-width">
                <label>Usuário atual</label>
                <?php $currentCreds = getAdminCredentials(); ?>
                <input type="text" value="<?= esc($currentCreds['user']); ?>" disabled>
              </div>
              
              <div class="form-group full-width">
                <label>Senha atual *</label>
                <input type="password" name="current_password" required autocomplete="current-password">
              </div>
              
              <div class="form-group">
                <label>Novo usuário *</label>
                <input type="text" name="new_user" required autocomplete="username">
              </div>
              
              <div class="form-group">
                <label>Nova senha *</label>
                <input type="password" name="new_password" required autocomplete="new-password">
              </div>
              
              <div class="form-group full-width">
                <label>Confirmar nova senha *</label>
                <input type="password" name="confirm_password" required autocomplete="new-password">
              </div>
              
              <div class="form-group full-width">
                <button type="submit" class="btn-admin primary">Salvar Credenciais</button>
              </div>
            </div>
            
            <p class="hint-text">
              Ao alterar as credenciais, use o novo usuário e senha no próximo login.
            </p>
          </form>
        </div>
      </div>
    </main>
    
    <script src="../assets/admin.js"></script>
    <script src="../assets/upload.js"></script>
  <?php endif; ?>
</body>
</html>
