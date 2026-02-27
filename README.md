# Café Show (PHP + HTML + SCSS)

Site institucional para a loja **Café Show**, com foco em:
- Aluguel de máquinas de café
- Venda de cafés
- Painel administrativo para configurar produtos, contato e endereço

## Rodar localmente

```bash
php -S 0.0.0.0:8000 -t .
```

Acesse:
- Site: `http://localhost:8000/` (redireciona para `public/index.php`)
- Admin: `http://localhost:8000/admin/index.php`

## Credenciais padrão do admin
- Usuário: `admin`
- Senha: `cafeshow123`

> Altere as credenciais em `public/bootstrap.php` para produção.

## Logo

Coloque o arquivo de logo em:

`assets/logo-cafeshow.svg`

O layout já está preparado para exibir automaticamente no topo.
