<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$data = loadSiteData();
$site = $data['site'];

$address = $site['address'] ?? [];
$contact = $site['contact'] ?? [];
$waLink = whatsappLink((string) ($contact['whatsapp'] ?? ''));

// Logos das marcas de máquinas
$marcas = [
    ['nome' => 'Philips Saeco', 'arquivo' => 'saeco.png'],
    ['nome' => 'Necta', 'arquivo' => 'necta.png'],
    ['nome' => 'Gaggia', 'arquivo' => 'gaggia.png'],
    ['nome' => 'Espressione', 'arquivo' => 'espressione.png'],
    ['nome' => 'Bianchi', 'arquivo' => 'bianchi.png'],
    ['nome' => 'Subasio', 'arquivo' => 'subasio2.jpg']
];

// Logos dos produtos de café
$produtosCafe = [
    ['nome' => 'América', 'arquivo' => 'America.jpg'],
    ['nome' => 'Mantissa', 'arquivo' => 'mantissa.jpg'],
    ['nome' => 'Savóris', 'arquivo' => 'SAVORS.jpg'],
    ['nome' => 'Baggio Café', 'arquivo' => 'Baggio.jpg'],
    ['nome' => 'Vendfoods', 'arquivo' => 'vendfoods.jpg'],
    ['nome' => 'Pilão', 'arquivo' => 'Pilo.jpg'],
    ['nome' => 'Café do Ponto', 'arquivo' => 'Cafe_do_Ponto.jpg'],
    ['nome' => 'Astro Café', 'arquivo' => 'Astro_Cafe.jpg'],
    ['nome' => 'Café do Centro', 'arquivo' => 'CafedoCentronova.jpg'],
    ['nome' => 'Qualimax Food Service', 'arquivo' => 'QualimaxFS.jpg']
];

// Logos dos clientes
$clientes = [
    ['nome' => 'SEBRAE MS', 'arquivo' => 'Sebrae_MS.jpg'],
    ['nome' => 'UFMS', 'arquivo' => 'UFMS.jpg'],
    ['nome' => 'TCU MS', 'arquivo' => 'TCU_MS.jpg'],
    ['nome' => 'UNIGRAN', 'arquivo' => 'UNIGRAN.jpg'],
    ['nome' => 'Sanesul', 'arquivo' => 'Sanesul.jpg'],
    ['nome' => 'Santa Casa', 'arquivo' => 'SANTA_CASA.jpg'],
    ['nome' => 'MS Gás', 'arquivo' => 'MS_Gas.jpg'],
    ['nome' => 'Wizard', 'arquivo' => 'WIZARD.jpg'],
    ['nome' => 'Cia das Ideias', 'arquivo' => 'Cia_de_Ideias.jpg'],
    ['nome' => 'Augustus', 'arquivo' => 'Augustus.jpg'],
    ['nome' => 'Mais Cinco', 'arquivo' => 'Mais_Cinco.jpg'],
    ['nome' => 'Auto Master', 'arquivo' => 'Auto_Master.jpg'],
    ['nome' => 'Discautol', 'arquivo' => 'Discautol.jpg'],
    ['nome' => 'Hospital Santa Marina', 'arquivo' => 'Hosp_Santa_Marina.jpg'],
    ['nome' => 'Shopping Campo Grande', 'arquivo' => 'Shopping_Campo_Grande.jpg'],
    ['nome' => 'Anita Doces', 'arquivo' => 'Anita_Doces.jpg'],
    ['nome' => 'Canto do Cupim', 'arquivo' => 'Canto_do_Cupim.jpg'],
    ['nome' => 'Clínica CG', 'arquivo' => 'CLINICA_CG.jpg'],
    ['nome' => 'PEX', 'arquivo' => 'PEX.jpg']
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parceiros | <?= esc((string) ($site['name'] ?? 'Café Show')); ?></title>
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="../assets/styles.css">
  <style>
    .brands-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      padding: 3rem 0;
      border-radius: 12px;
      margin: 2rem 0;
    }

    .parceiros-section {
      padding: 3rem 0;
      background: linear-gradient(to bottom, #f5f0e8 0%, #fffaf3 100%);
    }

    .parceiros-section:nth-child(even) {
      background: #fffaf3;
    }

    .parceiros-header {
      text-align: center;
      margin-bottom: 3rem;
    }

    .parceiros-header h2 {
      font-size: 2rem;
      color: #6b4a36;
      margin-bottom: 0.5rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .logos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
    }

    .logo-item {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 120px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .logo-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    .logo-item img {
      max-width: 100%;
      max-height: 80px;
      object-fit: contain;
    }

    .logo-placeholder {
      color: #999;
      font-size: 0.9rem;
      text-align: center;
    }

    @media (max-width: 768px) {
      .logos-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
      }

      .parceiros-header h2 {
        font-size: 1.5rem;
      }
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
      <p class="badge">Confiança e Qualidade</p>
      <h1>Nossos Parceiros</h1>
      <p>Trabalhamos com as melhores marcas do mercado e atendemos clientes de excelência em todo o país.</p>
      <div class="hero__actions">
        <a href="<?= esc($waLink); ?>" target="_blank" rel="noopener" class="btn btn--primary">Falar no WhatsApp</a>
        <a href="index.php" class="btn btn--ghost">Voltar à Home</a>
      </div>
    </section>

    <!-- Seção: As Melhores Marcas -->
    <section class="parceiros-section">
      <div class="container">
        <div class="parceiros-header">
          <h2>As Melhores Marcas</h2>
        </div>
        <div class="logos-grid">
          <?php foreach ($marcas as $marca): ?>
            <div class="logo-item">
              <img 
                src="../assets/marcas/<?= esc($marca['arquivo']); ?>" 
                alt="<?= esc($marca['nome']); ?>"
                onerror="this.parentElement.innerHTML='<span class=\'logo-placeholder\'><?= esc($marca['nome']); ?></span>'"
              >
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Seção: Produtos de Qualidade -->
    <section class="parceiros-section">
      <div class="container">
        <div class="parceiros-header">
          <h2>Produtos de Qualidade</h2>
        </div>
        <div class="logos-grid">
          <?php foreach ($produtosCafe as $produto): ?>
            <div class="logo-item">
              <img 
                src="../assets/marcas/<?= esc($produto['arquivo']); ?>" 
                alt="<?= esc($produto['nome']); ?>"
                onerror="this.parentElement.innerHTML='<span class=\'logo-placeholder\'><?= esc($produto['nome']); ?></span>'"
              >
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Seção: Alguns de Nossos Clientes -->
    <section class="parceiros-section">
      <div class="container">
        <div class="parceiros-header">
          <h2>Alguns de Nossos Clientes</h2>
        </div>
        <div class="logos-grid">
          <?php foreach ($clientes as $cliente): ?>
            <div class="logo-item">
              <img 
                src="../assets/marcas/<?= esc($cliente['arquivo']); ?>" 
                alt="<?= esc($cliente['nome']); ?>"
                onerror="this.parentElement.innerHTML='<span class=\'logo-placeholder\'><?= esc($cliente['nome']); ?></span>'"
              >
            </div>
          <?php endforeach; ?>
        </div>
      </div>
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
