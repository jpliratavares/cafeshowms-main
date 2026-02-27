<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$data = loadSiteData();
$site = $data['site'];

$address = $site['address'] ?? [];
$contact = $site['contact'] ?? [];
$waLink = whatsappLink((string) ($contact['whatsapp'] ?? ''));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contato | <?= esc((string) ($site['name'] ?? 'Café Show')); ?></title>
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    .contact-section {
      padding: 3rem 0;
    }

    .contact-section h1 {
      margin: 0 0 2rem 0;
      color: #2e2119;
    }

    .contact-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
    }

    .contact-info-item h3 {
      color: #6b4a36;
      margin: 0 0 1rem 0;
      font-size: 1.25rem;
    }

    .contact-info-item p {
      margin: 0.5rem 0;
      line-height: 1.6;
    }

    .contact-info-item a {
      color: #6b4a36;
      text-decoration: none;
    }

    .contact-info-item a:hover {
      text-decoration: underline;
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
    <section class="contact-section container">
      <h1>Contato</h1>
      
      <div class="contact-info">
        <div class="contact-info-item">
          <h3>Telefone e WhatsApp</h3>
          <p><strong>Telefone:</strong> <?= esc((string) ($contact['phone'] ?? '-')); ?></p>
          <p><strong>WhatsApp:</strong> <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener"><?= esc((string) ($contact['phone'] ?? '-')); ?></a></p>
        </div>

        <div class="contact-info-item">
          <h3>E-mail</h3>
          <p><a href="mailto:<?= esc((string) ($contact['email'] ?? '')); ?>"><?= esc((string) ($contact['email'] ?? '-')); ?></a></p>
        </div>

        <div class="contact-info-item">
          <h3>Endereço</h3>
          <p><?= esc((string) ($address['street'] ?? '')); ?><br>
          <?= esc((string) ($address['district'] ?? '')); ?><br>
          <?= esc((string) ($address['city'] ?? '')); ?> - <?= esc((string) ($address['state'] ?? '')); ?><br>
          CEP: <?= esc((string) ($address['zip'] ?? '')); ?></p>
        </div>
      </div>

      <p style="margin-top: 2rem;">
        <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener" class="btn btn--primary">Falar no WhatsApp</a>
      </p>
    </section>
  </main>

  <footer style="border-top: 1px solid #ddd; padding: 2rem 0; margin-top: 4rem; text-align: center; color: #666;">
    <div class="container">
      <p style="margin: 0.5rem 0;"><strong><?= esc((string) ($site['name'] ?? 'Café Show')); ?></strong></p>
      <p style="margin: 0.5rem 0; font-size: 0.9rem;">© 2026 Alternativa Comércio e Comunicação Ltda - Todos os direitos reservados</p>
      <p style="margin: 0.5rem 0;"><a href="../admin/index.php" style="color: #6b4a36; text-decoration: none;">Área administrativa</a></p>
    </div>
  </footer>
</body>
</html>
