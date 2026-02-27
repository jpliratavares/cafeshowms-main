<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$data = loadSiteData();
$site = $data['site'];
$products = $data['products'];

$address = $site['address'] ?? [];
$contact = $site['contact'] ?? [];
$waLink = whatsappLink((string) ($contact['whatsapp'] ?? ''));

$featuredProducts = array_values(array_filter($products, static fn (array $product): bool => !empty($product['highlight'])));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc((string) ($site['name'] ?? 'Café Show')); ?> | Café e Máquinas</title>
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    .instagram-feed {
      max-width: 100%;
      margin: 2rem auto;
      overflow: hidden;
      position: relative;
    }
    
    .instagram-feed iframe {
      max-width: 100%;
      border: none;
    }

    .instagram-watermark-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 50px;
      background: white;
      z-index: 10;
      pointer-events: none;
    }
    
    .section--instagram {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      padding: 3rem 0;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
  </style>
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
        <a href="produtos.php">PRODUTOS</a>
        <a href="parceiros.php">PARCEIROS</a>
        <a href="contato.php">CONTATO</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero container">
      <p class="badge">Locação + Venda</p>
      <h1><?= esc((string) ($site['headline'] ?? 'Soluções completas em café')); ?></h1>
      <p><?= esc((string) ($site['description'] ?? '')); ?></p>
      <div class="hero__actions">
        <a href="produtos.php" class="btn btn--primary">Conhecer produtos</a>
        <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Falar no WhatsApp</a>
      </div>
    </section>


    <?php if (!empty($site['instagram_embed'])): ?>
    <section class="section section--instagram container">
      <div class="instagram-feed">
        <?= $site['instagram_embed']; ?>
        <div class="instagram-watermark-overlay"></div>
      </div>
    </section>

        <section id="produtos" class="section container">
      <div class="section__header">
        <h2>Destaques Café Show</h2>
        <p>Alugue máquinas e compre cafés especiais em um só lugar.</p>
      </div>

      <div class="grid grid--cards">
        <?php foreach ($featuredProducts as $product): ?>
          <article class="card card--highlight">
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
      </div>
    </section>
    <?php endif; ?>
  </main>

  <footer style="border-top: 1px solid #ddd; padding: 2rem 0; margin-top: 4rem; text-align: center; color: #666;">
    <div class="container">
      <p style="margin: 0.5rem 0;"><strong><?= esc((string) ($site['name'] ?? 'Café Show')); ?></strong></p>
      <p style="margin: 0.5rem 0; font-size: 0.9rem;">© 2026 Alternativa Comércio e Comunicação Ltda - Todos os direitos reservados</p>
      <p style="margin: 0.5rem 0;"><a href="../admin/index.php" style="color: #6b4a36; text-decoration: none;">Área administrativa</a></p>
    </div>
  </footer>
  <script src="../assets/image-fit.js"></script>
</body>
</html>
