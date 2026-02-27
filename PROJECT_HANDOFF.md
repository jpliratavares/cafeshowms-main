# Café Show MS - Documentação de Handoff

## Índice
1. [Visão Geral do Projeto](#visão-geral-do-projeto)
2. [Estrutura de Arquivos](#estrutura-de-arquivos)
3. [Como Executar o Projeto](#como-executar-o-projeto)
4. [Arquitetura e Tecnologias](#arquitetura-e-tecnologias)
5. [Modelo de Dados](#modelo-de-dados)
6. [Funcionalidades Implementadas](#funcionalidades-implementadas)
7. [Painel Administrativo](#painel-administrativo)
8. [Sistema de Importação](#sistema-de-importação)
9. [Estilização (SCSS/CSS)](#estilização-scsscss)
10. [Integração WhatsApp](#integração-whatsapp)
11. [Sistema de Filtros](#sistema-de-filtros)
12. [Tratamento de Imagens](#tratamento-de-imagens)
13. [Melhorias Futuras](#melhorias-futuras)

---

## Visão Geral do Projeto

**Café Show MS** é um site institucional para uma empresa de aluguel de máquinas de café expresso e venda de cafés especiais. O projeto foi desenvolvido em PHP puro (sem frameworks) com armazenamento de dados em JSON.

### Objetivos Principais:
- Apresentar catálogo de produtos (máquinas e cafés)
- Facilitar contato via WhatsApp com mensagens pré-preenchidas
- Destacar produtos em promoção/destaque
- Fornecer painel administrativo para gerenciamento de conteúdo
- Sistema de filtros por categoria

### Público-Alvo:
- Empresas interessadas em alugar máquinas de café
- Clientes interessados em comprar cafés especiais
- Administradores do site (gestão de conteúdo)

---

## Estrutura de Arquivos

```
cafeshowms-main/
│
├── index.php                    # Redireciona para public/index.php
├── README.md                    # Documentação básica
├── PROJECT_HANDOFF.md           # Este arquivo
│
├── admin/
│   └── index.php                # Painel administrativo (CRUD de produtos)
│
├── assets/
│   ├── styles.css               # Estilos compilados
│   ├── styles.scss              # Estilos fonte (SCSS)
│   ├── logo-clean.png           # Logo da empresa
│   ├── slogan.png               # Imagem do slogan
│   └── produtos/                # Imagens dos produtos
│       ├── anima_pannarello_perfil-1-300x300.jpg
│       ├── brasilia_espresso_perfil-1-300x300.jpg
│       └── ...                  # 28+ imagens de máquinas
│
├── data/
│   └── site_data.json           # Banco de dados JSON (produtos, config)
│
├── public/
│   ├── bootstrap.php            # Funções auxiliares e carregamento de dados
│   ├── index.php                # Homepage (apenas produtos em destaque)
│   └── maquinas.php             # Catálogo completo de máquinas
│
└── scripts/
    └── import_maquinas.py       # Script Python para importação em lote
```

---

## Como Executar o Projeto

### Pré-requisitos:
- **PHP 8.0+** instalado
- Navegador web moderno

### Passos para Iniciar:

1. **Navegue até a pasta do projeto:**
   ```bash
   cd c:\Users\user\Desktop\cafeshowms-main
   ```

2. **Inicie o servidor PHP embutido:**
   ```bash
   php -S 0.0.0.0:8000 -t .
   ```

3. **Acesse no navegador:**
   - Homepage: `http://localhost:8000/public/index.php`
   - Catálogo de Máquinas: `http://localhost:8000/public/maquinas.php`
   - Painel Admin: `http://localhost:8000/admin/index.php`

### Credenciais do Painel Administrativo:
- **Usuário:** `admin`
- **Senha:** `cafeshow123`

---

## Arquitetura e Tecnologias

### Stack Tecnológico:
- **Backend:** PHP 8+ (sem frameworks)
- **Frontend:** HTML5, CSS3, JavaScript Vanilla
- **Pré-processador CSS:** SCSS (compilado manualmente para CSS)
- **Armazenamento:** JSON (`data/site_data.json`)
- **Importação:** Python 3 (script auxiliar)

### Padrões de Código:
- `declare(strict_types=1);` em todos os arquivos PHP
- Funções tipadas estritamente
- Escape de HTML com função `esc()`
- Separação de lógica (bootstrap.php) e apresentação (templates)

### Segurança:
- Escape de todas as saídas HTML via `htmlspecialchars()`
- Validação de senha via `password_verify()` no admin
- Proteção contra XSS nos formulários

---

## Modelo de Dados

### Estrutura do `site_data.json`:

```json
{
  "site": {
    "name": "Café Show",
    "headline": "Soluções completas em café para sua empresa",
    "description": "Descrição do site...",
    "address": {
      "street": "Rua Exemplo, 123",
      "district": "Centro",
      "city": "São Paulo",
      "state": "SP",
      "zip": "01234-567"
    },
    "contact": {
      "phone": "(11) 99999-0000",
      "email": "contato@cafeshow.com.br",
      "whatsapp": "5511999990000"
    }
  },
  "products": [
    {
      "id": 1,
      "name": "Gaggia Anima Panarello",
      "category": "Aluguel de Máquina",
      "description": "Máquina automática com...",
      "image": "assets/produtos/anima_pannarello_perfil-1-300x300.jpg",
      "whatsapp_message": "Olá! Gostaria de saber mais sobre a Gaggia Anima Panarello.",
      "highlight": true
    }
  ]
}
```

### Campos dos Produtos:

| Campo | Tipo | Obrigatório | Descrição |
|-------|------|-------------|-----------|
| `id` | int | Sim | Identificador único (auto-incrementado) |
| `name` | string | Sim | Nome do produto |
| `category` | string | Sim | "Aluguel de Máquina" ou "Venda de Café" |
| `description` | string | Não | Descrição detalhada |
| `image` | string | Não | Caminho relativo da imagem |
| `whatsapp_message` | string | Não | Mensagem pré-preenchida para WhatsApp |
| `highlight` | bool | Não | Se `true`, exibe na homepage |

---

## Funcionalidades Implementadas

### 1. Homepage (`public/index.php`)
- **Hero Section:** Apresentação do negócio com CTAs
- **Produtos em Destaque:** Apenas produtos com `highlight: true`
- **Seção de Contato:** Telefone, email, WhatsApp, endereço
- **Link para Admin:** No rodapé

### 2. Catálogo de Máquinas (`public/maquinas.php`)
- **Todos os Produtos:** Exibe catálogo completo
- **Filtro por Categoria:** Dropdown com JavaScript
- **Grid Responsivo:** Layout adaptável
- **Botões WhatsApp:** Mensagens personalizadas por produto

### 3. Painel Administrativo (`admin/index.php`)
- **Autenticação:** Login com senha hasheada
- **CRUD de Produtos:**
  - Criar novo produto
  - Editar produto existente
  - Deletar produto
  - Marcar como destaque
- **Edição de Informações do Site:**
  - Nome, headline, descrição
  - Endereço completo
  - Contato (telefone, email, WhatsApp)

### 4. Sistema de Filtros (JavaScript)
- **Filtro por Categoria:** Mostra/oculta cards dinamicamente
- **Atributos HTML:** `data-category` nos cards
- **Event Listener:** Dropdown `change` event

### 5. Integração WhatsApp
- **Função `whatsappLink($phone)`:** Gera link básico
- **Função `whatsappLinkWithMessage($phone, $message)`:** Link com texto pré-preenchido
- **Formato:** `https://wa.me/5511999990000?text=Mensagem+codificada`

---

## Painel Administrativo

### Acesso:
- **URL:** `http://localhost:8000/admin/index.php`
- **Credenciais:** `admin` / `cafeshow123`

### Funcionalidades:

#### Gerenciar Produtos:
1. **Adicionar Produto:**
   - Preencher formulário no topo
   - Campos: Nome, Categoria, Descrição, Imagem, Mensagem WhatsApp
   - Checkbox "Destacar na home"
   - Botão "Adicionar Produto"

2. **Editar Produto:**
   - Clicar em "Editar" na lista de produtos
   - Formulário preenchido com dados existentes
   - Alterar campos desejados
   - Salvar alterações

3. **Deletar Produto:**
   - Clicar em "Deletar" (confirmação via JavaScript)
   - Produto removido permanentemente do JSON

#### Editar Informações do Site:
- Formulário separado para dados institucionais
- Campos: Nome, Headline, Descrição, Endereço, Contatos
- Salvar alterações no JSON

### Observações:
- **Não há upload de imagens:** Caminho da imagem inserido manualmente
- **Padrão de caminho:** `assets/produtos/nome-da-imagem.jpg`
- **Mensagens WhatsApp:** Customizáveis por produto

---

## Sistema de Importação

### Script Python: `scripts/import_maquinas.py`

**Propósito:** Importar produtos em lote de um JSON externo.

### Como Usar:

1. **Estrutura esperada:**
   ```
   saecoshop_maquinas/
   ├── maquinas.json
   └── imagens/
       ├── maquina1.jpg
       └── maquina2.jpg
   ```

2. **Executar script:**
   ```bash
   python scripts/import_maquinas.py
   ```

3. **O script:**
   - Lê `saecoshop_maquinas/maquinas.json`
   - Copia imagens para `assets/produtos/`
   - Gera mensagens WhatsApp automáticas
   - Adiciona produtos ao `site_data.json`

### Formato JSON de Entrada:
```json
[
  {
    "name": "Gaggia Anima",
    "category": "Aluguel de Máquina",
    "description": "Máquina automática...",
    "image": "imagens/gaggia-anima.jpg"
  }
]
```

### Resultado:
- Produtos adicionados com IDs sequenciais
- Imagens copiadas e caminhos ajustados
- Mensagens WhatsApp geradas automaticamente

---

## Estilização (SCSS/CSS)

### Arquivo Fonte: `assets/styles.scss`
### Compilado: `assets/styles.css`

### Paleta de Cores:

```scss
$color-coffee: #6b4a36;      // Marrom café
$color-accent: #b54f3f;      // Vermelho terroso
$color-bg: #fffaf3;          // Bege claro
$color-text: #2e2119;        // Marrom escuro
$color-gray: #a09283;        // Cinza amadeirado
```

### Componentes Principais:

#### Cards de Produto:
```css
.card {
  display: flex;
  flex-direction: column;  /* Mantém botões alinhados na base */
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 1rem;
}

.card__media img {
  mix-blend-mode: multiply;  /* Efeito de blend nas imagens */
}

.card p {
  flex-grow: 1;  /* Empurra botão para o final */
}
```

#### Filtro de Categoria:
```css
.filter-controls {
  margin: 2rem 0;
  text-align: center;
}

.category-dropdown {
  padding: 0.5rem 1rem;
  font-size: 1rem;
  border: 2px solid $color-coffee;
  border-radius: 4px;
}
```

#### Grid Responsivo:
```css
.grid--cards {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
}
```

### Compilação SCSS:
```bash
# Instalar compilador (se necessário)
npm install -g sass

# Compilar arquivo
sass assets/styles.scss assets/styles.css

# Watch mode (recompila ao salvar)
sass --watch assets/styles.scss:assets/styles.css
```

---

## Integração WhatsApp

### Função 1: `whatsappLink(string $phone): string`

**Descrição:** Gera link básico para WhatsApp sem mensagem pré-preenchida.

**Uso:**
```php
$link = whatsappLink('5511999990000');
// Retorna: https://wa.me/5511999990000
```

### Função 2: `whatsappLinkWithMessage(string $phone, string $message): string`

**Descrição:** Gera link com mensagem pré-preenchida usando `urlencode()`.

**Uso:**
```php
$msg = "Olá! Gostaria de saber mais sobre a Gaggia Anima.";
$link = whatsappLinkWithMessage('5511999990000', $msg);
// Retorna: https://wa.me/5511999990000?text=Ol%C3%A1%21+Gostaria...
```

### Implementação no Template:
```php
<?php if (!empty($product['whatsapp_message'])): ?>
  <a href="<?= esc(whatsappLinkWithMessage($contact['whatsapp'], $product['whatsapp_message'])); ?>" 
     target="_blank" 
     rel="noopener" 
     class="btn btn--primary btn--small">
    Consultar
  </a>
<?php endif; ?>
```

### Formato do Número:
- **Padrão Internacional:** `5511999990000`
- **Estrutura:** `[Código País][DDD][Número]`
- **Exemplo:** `55` (Brasil) + `11` (São Paulo) + `999990000`

---

## Sistema de Filtros

### Implementação JavaScript:

```javascript
document.getElementById('category-filter').addEventListener('change', function() {
  const selectedCategory = this.value;
  const cards = document.querySelectorAll('#products-container .card');
  
  cards.forEach(card => {
    if (selectedCategory === 'all' || card.dataset.category === selectedCategory) {
      card.style.display = '';  // Mostra card
    } else {
      card.style.display = 'none';  // Oculta card
    }
  });
});
```

### Estrutura HTML:

```html
<!-- Dropdown de Filtro -->
<select id="category-filter" class="category-dropdown">
  <option value="all">Todos os produtos</option>
  <option value="aluguel-de-maquina">Aluguel de Máquina</option>
  <option value="venda-de-cafe">Venda de Café</option>
</select>

<!-- Cards com data-category -->
<article class="card" data-category="aluguel-de-maquina">
  <!-- Conteúdo do card -->
</article>
```

### Normalização de Categorias:

**Função PHP:**
```php
strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category))
```

**Exemplos:**
- `"Aluguel de Máquina"` → `"aluguel-de-maquina"`
- `"Venda de Café"` → `"venda-de-cafe"`

---

## Tratamento de Imagens

### Caminhos Relativos:
- **No JSON:** `assets/produtos/imagem.jpg`
- **No HTML (public/):** `../assets/produtos/imagem.jpg` (adiciona `../`)

### Motivo do `../`:
Os arquivos em `public/` estão um nível abaixo da raiz, então precisam voltar um diretório para acessar `assets/`.

### Placeholder para Imagens Ausentes:
```php
<?php if (!empty($product['image'])): ?>
  <img src="../<?= esc($product['image']); ?>" alt="<?= esc($product['name']); ?>">
<?php else: ?>
  <span class="card__placeholder">Sem imagem</span>
<?php endif; ?>
```

### Efeito de Blend nas Imagens:
```css
.card__media {
  position: relative;
  background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 70%);
}

.card__media img {
  mix-blend-mode: multiply;  /* Suaviza fundos brancos */
  max-width: 100%;
  height: auto;
}
```

### Dimensões Recomendadas:
- **Largura:** 300-500px
- **Altura:** 300-500px (preferencialmente quadradas)
- **Formato:** JPG ou PNG
- **Tamanho:** Máximo 200KB por imagem

---

## Melhorias Futuras

### Curto Prazo:
1. **Upload de Imagens no Admin:**
   - Implementar `move_uploaded_file()`
   - Validar tipo e tamanho de arquivo
   - Gerar nomes únicos (ex: `produto-{id}-{timestamp}.jpg`)

2. **Paginação:**
   - Limitar produtos por página (ex: 12 por página)
   - Botões "Próxima" / "Anterior"
   - Query string: `?page=2`

3. **Busca de Produtos:**
   - Campo de input tipo search
   - Filtrar por nome ou descrição
   - Combinar com filtro de categoria

4. **Otimização de Imagens:**
   - Redimensionar automaticamente ao fazer upload
   - Gerar thumbnails (150x150px para listagem)
   - Usar WebP para melhor compressão

### Médio Prazo:
5. **Migração para Banco de Dados:**
   - MySQL ou PostgreSQL
   - Tabelas: `products`, `site_settings`, `categories`
   - Relacionamentos e índices

6. **Sistema de Categorias Dinâmico:**
   - CRUD de categorias no admin
   - Relação muitos-para-muitos (produto ↔ categorias)
   - Ícones personalizados por categoria

7. **Carrinho de Compras (opcional):**
   - Adicionar produtos ao carrinho
   - Checkout via WhatsApp (enviar lista de produtos)
   - Sessões PHP para persistir carrinho

8. **Analytics:**
   - Google Analytics ou Plausible
   - Rastreamento de cliques nos botões WhatsApp
   - Dashboard de produtos mais visualizados

### Longo Prazo:
9. **Sistema de Usuários:**
   - Múltiplos administradores
   - Permissões granulares (editor, admin, super-admin)
   - Log de alterações

10. **API REST:**
    - Endpoints JSON para produtos
    - Integração com outros sistemas
    - Documentação Swagger/OpenAPI

11. **PWA (Progressive Web App):**
    - Funcionar offline
    - Service Workers
    - Instalável em dispositivos móveis

12. **Testes Automatizados:**
    - PHPUnit para funções backend
    - Playwright/Cypress para testes E2E
    - CI/CD com GitHub Actions

---

## Troubleshooting

### Problema: Imagens não aparecem

**Solução:**
1. Verificar se o caminho no JSON está correto: `assets/produtos/nome.jpg`
2. Confirmar que a imagem existe fisicamente na pasta
3. Checar se o HTML usa `../` antes do caminho (em `public/`)

### Problema: Produtos não salvam no admin

**Solução:**
1. Verificar permissões de escrita da pasta `data/`
   ```bash
   chmod 775 data/
   chmod 664 data/site_data.json
   ```
2. Checar se o JSON está válido (sem vírgulas extras)
3. Ver logs de erro do PHP

### Problema: Filtro de categoria não funciona

**Solução:**
1. Abrir DevTools (F12) → Console para ver erros JavaScript
2. Verificar se IDs batem: `category-filter` e `products-container`
3. Confirmar que cards têm atributo `data-category`

### Problema: WhatsApp abre mas mensagem não preenche

**Solução:**
1. Verificar se número está no formato internacional: `5511999990000`
2. Testar função `urlencode()` manualmente
3. Checar se campo `whatsapp_message` não está vazio no JSON

---

## Contatos e Suporte

### Informações do Projeto:
- **Nome:** Café Show MS
- **Versão:** 1.0
- **Última Atualização:** 2025

### Desenvolvedores Originais:
Este projeto foi desenvolvido como um sistema de gestão de conteúdo simplificado para pequenas empresas.

### Documentação Adicional:
- README.md (instruções básicas)
- Comentários inline no código
- Este arquivo (PROJECT_HANDOFF.md)

---

## Checklist para Próximo Desenvolvedor

Ao assumir este projeto, recomenda-se:

- [ ] Ler esta documentação completamente
- [ ] Executar o projeto localmente e testar todas as páginas
- [ ] Fazer login no admin e criar/editar um produto de teste
- [ ] Explorar o arquivo `site_data.json` para entender a estrutura
- [ ] Revisar as funções em `public/bootstrap.php`
- [ ] Compilar SCSS para CSS (se fizer alterações de estilo)
- [ ] Testar integração WhatsApp em um dispositivo real
- [ ] Verificar responsividade em diferentes tamanhos de tela
- [ ] Fazer backup do `site_data.json` antes de modificações
- [ ] Commitar código no Git com mensagens descritivas

---

**Boa sorte! Este projeto está pronto para ser expandido e melhorado. 🚀**
