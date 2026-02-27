<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$data = loadSiteData();
$site = $data['site'];
$products = $data['products'];

$address = $site['address'] ?? [];
$contact = $site['contact'] ?? [];
$waLink = whatsappLink((string) ($contact['whatsapp'] ?? ''));

// Filtrar apenas produtos não destacados
$otherProducts = array_values(array_filter($products, static fn (array $product): bool => empty($product['highlight'])));

// Agrupar produtos por categoria
$categorizedProducts = [];
foreach ($otherProducts as $product) {
    $category = (string) ($product['category'] ?? 'Outros');
    if (!isset($categorizedProducts[$category])) {
        $categorizedProducts[$category] = [];
    }
    $categorizedProducts[$category][] = $product;
}
ksort($categorizedProducts);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Máquinas | <?= esc((string) ($site['name'] ?? 'Café Show')); ?></title>
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
  <header class="legacy-header">
    <div class="container legacy-header__top">
      <img src="../assets/logo-clean.png" alt="Logo Café Show" class="legacy-header__logo" onerror="this.style.display='none'">
      <div class="legacy-header__slogan">
        <img src="../assets/slogan.png" alt="um bom café torna tudo melhor!" class="legacy-header__slogan-img" onerror="this.style.display='none'">
      </div>
      <div class="legacy-header__contact">
        <p>As melhores soluções em café para seu comércio ou empresa.</p>
        <strong><?= esc((string) ($contact['phone'] ?? '(11) 99999-0000')); ?></strong>
      </div>
    </div>

    <div class="legacy-nav-wrap">
      <nav class="container legacy-nav">
        <a href="index.php">CAFÉ SHOW</a>
        <a href="maquinas.php">MÁQUINAS</a>
        <a href="index.php#contato">CONTATO</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero container">
      <p class="badge">Catálogo Completo</p>
      <h1>Máquinas de Café</h1>
      <p>Explore nossa linha completa de máquinas para aluguel ou compra. Equipamentos de alta qualidade para empresas, cafeterias e eventos.</p>
      <div class="hero__actions">
        <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener" class="btn btn--primary">Falar no WhatsApp</a>
        <a href="index.php" class="btn btn--ghost">Voltar à Home</a>
      </div>
    </section>

    <section id="produtos" class="section container">
      <?php if ($otherProducts !== []): ?>
      <div class="section__header">
        <h2>Nossos Produtos</h2>
        <p>Filtre por categoria para encontrar a máquina ideal.</p>
      </div>
      
      <div class="filter-controls">
        <label for="category-filter">Filtrar por categoria:</label>
        <select id="category-filter" class="category-dropdown">
          <option value="all">Todos os produtos</option>
          <?php foreach (array_keys($categorizedProducts) as $category): ?>
            <option value="<?= esc(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category))); ?>"><?= esc($category); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid grid--cards" id="products-container">
        <?php foreach ($categorizedProducts as $category => $categoryProducts): ?>
          <?php foreach ($categoryProducts as $product): ?>
            <article class="card" data-category="<?= esc(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category))); ?>">
              <span class="card__tag"><?= esc((string) ($product['category'] ?? 'Produto')); ?></span>
              <div class="card__media">
                <?php if (!empty($product['image'])): ?>
                  <img src="../<?= esc((string) $product['image']); ?>" alt="<?= esc((string) ($product['name'] ?? 'Produto')); ?>">
                <?php else: ?>
                  <span class="card__placeholder">Sem imagem</span>
                <?php endif; ?>
              </div>
              <h3><?= esc((string) ($product['name'] ?? '')); ?></h3>
              <p><?= esc((string) ($product['description'] ?? '')); ?></p>
              <div class="card__actions">
                <?php if (!empty($product['whatsapp_message'])): ?>
                  <a href="<?= esc(whatsappLinkWithMessage((string) ($contact['whatsapp'] ?? ''), (string) ($product['whatsapp_message'] ?? ''))); ?>" target="_blank" rel="noopener" class="btn btn--primary btn--small">Consultar</a>
                <?php else: ?>
                  <strong><?= esc((string) ($product['price'] ?? 'Consulte')); ?></strong>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>

      <script>
        document.getElementById('category-filter').addEventListener('change', function() {
          const selectedCategory = this.value;
          const cards = document.querySelectorAll('#products-container .card');
          
          cards.forEach(card => {
            if (selectedCategory === 'all' || card.dataset.category === selectedCategory) {
              card.style.display = '';
            } else {
              card.style.display = 'none';
            }
          });
        });
      </script>
      <?php endif; ?>
    </section>

    <section id="contato" class="section section--contact">
      <div class="container contact">
        <div>
          <h2>Contato</h2>
          <ul>
            <li><strong>Telefone:</strong> <?= esc((string) ($contact['phone'] ?? '-')); ?></li>
            <li><strong>E-mail:</strong> <?= esc((string) ($contact['email'] ?? '-')); ?></li>
            <li><strong>WhatsApp:</strong> <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener"><?= esc((string) ($contact['whatsapp'] ?? '-')); ?></a></li>
          </ul>
        </div>
        <div>
          <h2>Endereço</h2>
          <p>
            <?= esc((string) ($address['street'] ?? '')); ?><br>
            <?= esc((string) ($address['district'] ?? '')); ?> - <?= esc((string) ($address['city'] ?? '')); ?>/<?= esc((string) ($address['state'] ?? '')); ?><br>
            CEP: <?= esc((string) ($address['zip'] ?? '')); ?>
          </p>
          <a href="../admin/index.php" class="admin-link">Área administrativa</a>
        </div>
      </div>
    </section>
  </main>
  <script src="../assets/image-fit.js"></script>
</body>
</html>
