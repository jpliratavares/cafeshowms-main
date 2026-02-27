# Guia: Como Adicionar Feed do Instagram na Homepage

## Visão Geral
A homepage agora suporta exibição de um carrossel/feed dos últimos posts do Instagram através de código de embedding.

## Como Configurar

### 1. Acesse o Painel Administrativo
- URL: `http://localhost:8000/admin/index.php`
- Credenciais: `admin` / `cafeshow123`

### 2. Vá para "Configurações Gerais do Site"
- Clique na aba **"⚙️ Informações do Site"**
- Role até encontrar o campo **"📷 Instagram Feed (Código Embed)"**

### 3. Gere o Código de Embedding

Existem várias opções de serviços para criar um feed do Instagram:

#### Opção 1: Elfsight (Recomendado)
1. Acesse: https://elfsight.com/instagram-feed-instashow/
2. Crie uma conta gratuita
3. Configure seu feed (escolha layout, quantidade de posts, etc.)
4. Copie o código HTML fornecido
5. Cole no campo "Instagram Feed" no admin

**Exemplo de código Elfsight:**
```html
<script src="https://apps.elfsight.com/p/platform.js" defer></script>
<div class="elfsight-app-xxxxx-xxxxx-xxxxx"></div>
```

#### Opção 2: SnapWidget
1. Acesse: https://snapwidget.com/
2. Escolha "Instagram Grid Widget"
3. Configure o widget
4. Copie o código de embedding
5. Cole no painel admin

**Exemplo de código SnapWidget:**
```html
<iframe src="https://snapwidget.com/embed/xxxxx" class="snapwidget-widget" allowtransparency="true" frameborder="0" scrolling="no" style="border:none; overflow:hidden; width:100%;"></iframe>
```

#### Opção 3: Juicer
1. Acesse: https://www.juicer.io/
2. Crie seu feed social
3. Copie o código de embedding
4. Cole no painel admin

**Exemplo de código Juicer:**
```html
<script src="https://assets.juicer.io/embed.js" type="text/javascript"></script>
<ul class="juicer-feed" data-feed-id="your-feed-id"></ul>
```

#### Opção 4: Instagram Official Embed (Posts Individuais)
1. Acesse o post no Instagram web
2. Clique nos três pontos (•••)
3. Selecione "Embed"
4. Copie o código
5. Cole no painel admin

**Exemplo de código Instagram oficial:**
```html
<blockquote class="instagram-media" data-instgrm-permalink="..." data-instgrm-version="14">
  ...
</blockquote>
<script async src="//www.instagram.com/embed.js"></script>
```

### 4. Salvar Configurações
1. Cole o código completo no campo "Instagram Feed"
2. Clique em **"💾 Salvar Configurações"**
3. Acesse a homepage para verificar o feed

## Remover o Feed do Instagram

Para remover o feed da homepage:
1. Acesse o painel admin
2. Vá em "Informações do Site"
3. Limpe o campo "Instagram Feed (Código Embed)"
4. Salve as configurações

O feed será automaticamente removido da homepage.

## Dicas e Melhores Práticas

### Performance
- Evite códigos muito pesados com muitas imagens
- Configure o feed para carregar 6-12 posts no máximo
- Use lazy loading quando disponível

### Design
- Escolha layouts que combinem com o design do site
- Configure cores neutras ou que combinem com a paleta café (#6b4a36)
- Prefira layouts em grid (3 ou 4 colunas)

### Segurança
- Use apenas códigos de serviços confiáveis
- Evite colar códigos de fontes desconhecidas
- Verifique se há scripts maliciosos antes de salvar

## Solução de Problemas

### O feed não aparece na homepage
- Verifique se o código foi salvo corretamente
- Confirme que o código está completo (com scripts e divs)
- Limpe o cache do navegador (Ctrl+F5)
- Verifique se há erros no console do navegador (F12)

### O feed aparece quebrado
- Confirme que copiou TODO o código de embedding
- Verifique se não há caracteres especiais quebrados
- Teste o código em um HTML simples primeiro
- Entre em contato com o suporte do serviço usado

### O feed está muito lento
- Reduza o número de posts exibidos
- Use um serviço premium com melhor performance
- Configure lazy loading no próprio serviço

## Serviços Recomendados (Resumo)

| Serviço | Plano Gratuito | Facilidade | Recursos |
|---------|----------------|------------|----------|
| **Elfsight** | ✅ Limitado | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ |
| **SnapWidget** | ✅ Sim | ⭐⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Juicer** | ✅ Limitado | ⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Instagram Oficial** | ✅ Sim | ⭐⭐⭐⭐⭐ | ⭐⭐ (apenas posts únicos) |

## Suporte Técnico

Se precisar de ajuda adicional:
1. Consulte a documentação do serviço escolhido
2. Verifique o arquivo `PROJECT_HANDOFF.md` para mais detalhes técnicos
3. Entre em contato com o desenvolvedor do site

---

**Última atualização:** 18 de Fevereiro de 2026
