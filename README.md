# Útil'Tec — Vercel + TiDB Cloud

A aplicação PHP/MVC é executada com FrankenPHP no Container Runtime da Vercel.

## Configuração necessária na Vercel

Em **Settings → Environment Variables**, configure:

- `DB_HOST`: host público da instância TiDB.
- `DB_PORT`: `4000`.
- `DB_NAME`: `utiltec`.
- `DB_USER`: usuário exibido em Connect no TiDB.
- `DB_PASSWORD`: senha do TiDB.
- `ADMIN_USERNAME`: usuário inicial do painel administrativo.
- `ADMIN_PASSWORD`: senha forte inicial do painel administrativo.

Opcionais: `WHATSAPP`, `STORE_NAME`, `STORE_ADDRESS`, `MAPS_EMBED`, `DB_SSL_CA` (padrão `/app/certs/ca.pem`).

O certificado público CA do TiDB está em `certs/ca.pem`. O banco `utiltec` deve conter as tabelas de `database.sql`.

Na primeira conexão, a aplicação altera `products.image` para `LONGTEXT` e cria o usuário administrador somente se a tabela `users` estiver vazia. Dados persistentes devem ficar no TiDB, não no disco do container.

**Nunca publique senhas ou tokens no GitHub.**
