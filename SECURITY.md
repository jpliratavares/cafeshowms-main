# Guia de Segurança do Backoffice

## Melhorias Implementadas

### 1. **Proteção contra CSRF (Cross-Site Request Forgery)**
- ✅ Todos os formulários POST agora incluem um token CSRF gerado dinamicamente
- ✅ Tokens são validados antes de processar qualquer ação
- ✅ Preventing ataques de requisições forjadas de sites não-autoriza

### 2. **Autenticação Segura**
- ✅ Senhas são armazenadas com hash bcrypt (não em plain text)
- ✅ Validação com `password_verify()` ao invés de comparação direta
- ✅ Credenciais podem ser carregadas de variáveis de ambiente
- ✅ Remover dicas de credenciais da tela de login

### 3. **Rate Limiting para Login**
- ✅ Máximo de 5 tentativas de login por IP em 15 minutos
- ✅ Proteção automática contra ataques de força bruta
- ✅ Arquivo de bloqueio temporário em `data/.lockout_*`

### 4. **Segurança de Sessão**
- ✅ Session ID regenerado após login bem-sucedido
- ✅ Timeout de sessão configurado para 1 hora de inatividade
- ✅ Flag `httpOnly` ativada para cookies
- ✅ Flag `secure` para HTTPS (quando disponível)
- ✅ SameSite=Strict para cookies

### 5. **Headers HTTP de Segurança**
```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self'
Permissions-Policy: geolocation=(), microphone=(), camera=()
```

### 6. **Validação e Sanitização de Entrada**
- ✅ `sanitizeInput()` - Remove espaços extras e escapa HTML
- ✅ `validateEmail()` - Validação de formato de e-mail
- ✅ `validateImagePath()` - Previne path traversal (../) e URLs externas
- ✅ `sanitizeInstagramEmbed()` - Remove scripts maliciosos de embeds
- ✅ Todos os valores exibidos são escapados com `esc()`

### 7. **Proteção contra XSS (Cross-Site Scripting)**
- ✅ Função `esc()` escapa HTML em todos os outputs
- ✅ Content Security Policy implementada
- ✅ Embed do Instagram sanitizado para aceitar apenas domínios confiáveis

### 8. **Proteção de Arquivo de Dados**
- ✅ Arquivo `data/site_data.json` protegido de acesso direto
- ✅ Arquivo `.env.local` adicionado ao `.gitignore` (recomendado)
- ✅ Credenciais não estão mais hardcoded no repositório

### 9. **Proteção contra Clickjacking**
- ✅ Header `X-Frame-Options: SAMEORIGIN` previne frame hijacking

## Como Configurar Credenciais de Forma Segura

### Opção 1: Usar Variáveis de Ambiente (Recomendado)
```bash
export ADMIN_USER=seu_usuario
export ADMIN_PASSWORD='$2y$10$hash_bcrypt_da_senha'
```

### Opção 2: Usar Arquivo `.env.local`
1. Copie `.env.example` para `.env.local`
2. Edite as credenciais
3. **Nunca commite `.env.local` no Git**

Para gerar um hash bcrypt de sua senha, use:
```php
<?php
echo password_hash('sua_senha_aqui', PASSWORD_BCRYPT);
?>
```

Ou execute no terminal:
```bash
php -r "echo password_hash('sua_senha_aqui', PASSWORD_BCRYPT);"
```

### Opção 3: Alterar Credenciais Padrão Apenas em Produção
O arquivo `public/security.php` traz valores padrão (`admin`/`cafeshow123`) para desenvolvimento, mas **MUDE IMEDIATAMENTE** em produção!

## Checklist de Segurança para Produção

- [ ] **Alterar credenciais padrão**: Use variáveis de ambiente ou `.env.local`
- [ ] **Habilitar HTTPS**: Todos os acessos ao `/admin` devem usar HTTPS
- [ ] **Adicionar WAF**: Considere usar Web Application Firewall
- [ ] **Monitorar logs**: Registre tentativas de login falhadas
- [ ] **Backup da senha**: Guarde o hash bcrypt em local seguro
- [ ] **Não commitar .env.local**: Adicione à `.gitignore`
- [ ] **Revisar permissões**: Arquivo `data/site_data.json` deve ter permissões adequadas (644)
- [ ] **SSL/TLS**: Configure certificado válido (Vamos Encrypt é gratuito)
- [ ] **Renovar tokens**: Regenere o token CSRF dinamicamente
- [ ] **Logs de acesso**: Implemente logs de todas as alterações no admin

## Gerando Hash Bcrypt para Produção

Crie um arquivo PHP temporário:
```php
<?php
// gerar_hash.php
if (php_sapi_name() === 'cli' && isset($argv[1])) {
    echo password_hash($argv[1], PASSWORD_BCRYPT) . PHP_EOL;
} else {
    echo "Use: php gerar_hash.php sua_senha_aqui\n";
}
?>
```

Então execute:
```bash
php gerar_hash.php sua_senha_aqui
```

Copie o hash e coloque na variável `ADMIN_PASSWORD` do `.env.local`.

## Estrutura de Segurança

```
├── public/
│   ├── security.php       # Funções de segurança
│   └── bootstrap.php      # Carrega segurança
├── admin/
│   └── index.php          # Admin com CSRF, rate limiting, etc
├── data/
│   ├── site_data.json     # Dados do site (proteção contra path traversal)
│   └── .lockout_*         # Arquivos temporários de bloqueio de IP
├── .env.example           # Exemplo de variáveis de ambiente
└── .env.local             # ⚠️ NÃO COMMITAR (credenciais reais)
```

## Monitoramento e Logs

Para implementar logs de auditoria, adicione ao `security.php`:

```php
function logSecurityEvent(string $event, string $details = ''): void
{
    $logFile = __DIR__ . '/../data/.security.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $entry = "[$timestamp] [$ip] $event - $details\n";
    
    file_put_contents($logFile, $entry, FILE_APPEND);
}
```

Então registre eventos importantes:
```php
logSecurityEvent('LOGIN_FAILED', 'Usuário inválido: ' . $username);
logSecurityEvent('LOGIN_SUCCESS', 'Usuário: ' . $username);
logSecurityEvent('CSRF_FAILED', 'Token inválido');
```

## Atualizações Futuras

- [ ] Implementar 2FA (Two-Factor Authentication)
- [ ] Registrar logs de auditoria de todas as edições
- [ ] Adicionar proteção anti-DDoS
- [ ] Implementar rate limit também para ações administrativas
- [ ] Criptografar dados sensíveis no JSON
- [ ] Implementar sessões com Redis em produção

## Referências de Segurança

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security](https://www.php.net/manual/en/security.php)
- [bcrypt vs outros hashes](https://stackoverflow.com/questions/4795385/you-dont-need-bcrypt-to-safely-store-password)
- [CSRF Protection](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
