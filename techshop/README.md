# TechShop — Mini E-commerce em PHP

Projeto prático do Módulo 2 da UC7 — Codificar Back-end de Aplicações Web.

## Instalação (2 passos)

1. Copie a pasta `techshop/` inteira para dentro de `C:\xampp\htdocs\`
2. Inicie Apache no XAMPP Control Panel
3. Acesse: http://localhost/techshop/

## Estrutura de arquivos

```
techshop/
├── index.php              ← Página inicial
├── config/
│   └── dados.php          ← Produtos, usuários, cupons e funções globais
├── includes/
│   ├── header.php         ← Cabeçalho reutilizável (menu + sessão)
│   └── footer.php         ← Rodapé reutilizável
├── pages/
│   ├── vitrine.php        ← Lista de produtos com filtro e ordenação
│   ├── produto.php        ← Detalhe do produto + parcelamento
│   ├── carrinho.php       ← Carrinho com cupons e totais
│   ├── login.php          ← Login com password_verify
│   ├── cadastro.php       ← Cadastro com validações + força de senha
│   ├── pedido.php         ← Confirmação de pedido
│   ├── contato.php        ← Formulário de contato com log em arquivo
│   ├── admin.php          ← Painel admin (restrito)
│   └── logout.php         ← Destrói sessão
└── assets/
    └── css/
        └── style.css      ← Estilos globais
```

## Credenciais de teste

| Perfil  | E-mail                  | Senha       |
|---------|-------------------------|-------------|
| Admin   | admin@techshop.com      | Admin@2026  |
| Cliente | joao@email.com          | User@2026   |

## Cupons disponíveis

| Código       | Desconto          |
|--------------|-------------------|
| BEMVINDO10   | 10% de desconto   |
| TECHSHOP20   | 20% de desconto   |
| FRETE50      | R$ 50 de desconto |
| BLACKFRIDAY  | 30% de desconto   |

## O que cada página pratica

| Página        | Conceitos do Módulo 2                                         |
|---------------|---------------------------------------------------------------|
| vitrine.php   | array_filter, usort, foreach, $_GET, urlencode               |
| produto.php   | getProduto(), calcularParcela(), for, str_repeat              |
| carrinho.php  | $_SESSION, switch/case, calcularCarrinho(), aplicarCupom()   |
| login.php     | password_verify, validarEmail, foreach, $_POST               |
| cadastro.php  | mb_strlen, preg_match, password_hash, ucwords                 |
| contato.php   | filter_var, file_put_contents, mb_strlen, $_SERVER            |
| admin.php     | array_count_values, usort, array_filter, str_pad, badge()    |
| config/dados.php | define, array, funções, match, number_format             |
