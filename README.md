# Útil’Tec — Loja virtual em PHP

## Sobre o projeto

O Útil’Tec é um sistema de loja virtual desenvolvido em PHP, com banco de dados MySQL e organização MVC. O sistema permite visualizar produtos e gerenciar categorias, subcategorias e produtos por meio de um painel administrativo.

## Tecnologias

- PHP
- MySQL
- HTML, CSS e JavaScript
- Apache (XAMPP ou Laragon)

## Como executar localmente

1. Instale e abra o XAMPP (ou Laragon).
2. Coloque a pasta `utiltec` dentro de `htdocs` (no XAMPP).
3. Inicie Apache e MySQL.
4. Acesse `http://localhost/phpmyadmin` e importe `database.sql`.
5. Na pasta `config`, copie `config.example.php` e renomeie a cópia para `config.php`.
6. Edite `config/config.php` com os dados do seu MySQL local. O arquivo `config.php` é local e não deve ser enviado ao GitHub.
7. Acesse `http://localhost/utiltec/`.

## Criar o usuário administrador

O arquivo `database.sql` cria as tabelas, mas não cadastra o usuário administrador. Depois de importar o banco, abra a aba SQL do phpMyAdmin, selecione o banco `utiltec` e execute:

```sql
INSERT INTO users (username, password_hash)
VALUES (
  'admin',
  '$2y$12$cJ.piHhZ11Qb0nJtOM45JeAwwNyzGoJSY9qGDs7u5c7oQWRlQn23u'
);
```

O hash acima foi verificado com `password_verify()` para a senha de demonstração `admin123`.

### Acesso ao painel administrativo

- **Endereço:** `http://localhost/utiltec/index.php?r=admin`
- **Usuário:** `admin`
- **Senha:** `admin123`

Estas são credenciais de demonstração e ficam visíveis publicamente neste repositório. Não reutilize essa senha em outros sistemas nem use esta conta em um ambiente real. Altere-a antes de qualquer implantação pública.

## Banco de dados

- `users`: usuários do sistema.
- `categories`: categorias e subcategorias, relacionadas por `parent_id`.
- `products`: produtos, preços, estoque, imagens e indicadores de destaque/atividade.

## Estrutura principal

- `index.php`: entrada e roteamento da aplicação.
- `app/controllers/`: controladores.
- `app/core/`: classes centrais e conexão com o banco.
- `app/models/`: modelos de acesso aos dados.
- `app/views/`: telas.
- `config/`: exemplo de configuração; a configuração local `config.php` não é versionada.
- `public/`: arquivos públicos, CSS, JavaScript, imagens e uploads.
- `database.sql`: criação do banco e das tabelas.

## Segurança

- O arquivo `config/config.php` é ignorado pelo Git e não deve ser publicado.
- Use `config/config.example.php` como modelo para criar sua configuração local.
- Não coloque senhas reais, tokens ou dados pessoais no repositório.
- Não envie arquivos privados para `public/uploads/`.
