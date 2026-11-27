# Cuidar+ — Versão PHP modular

Requisitos: Apache ou Nginx com PHP 7.4+ (sem banco de dados, sem extensões extras).

## Estrutura
- `includes/header.php` — DOCTYPE, meta tags, Tailwind CDN, Nunito Sans, Material Symbols e tema Cuidar+ (#006a6a / #fff8f4). Cada página define `$pageTitle`, `$bodyAttrs` e `$pageHead` (config Tailwind e estilos originais da tela, que sobrescrevem o tema base).
- `includes/footer.php` — fecha `body`/`html`.
- `includes/nav_desktop.php` — sidebar desktop (Painel, Crianças, Rotina Diária, Agenda, Relatórios).
- `includes/nav_mobile.php` — barra inferior mobile (Início, Crianças, Rotina, Agenda).
- `index.php` — redireciona para `lista-criancas-mobile.php`.

As telas mantêm a marcação original das navegações, para preservar a fidelidade visual. Use os includes de navegação nas telas novas.

## Telas
| Arquivo | Origem |
|---|---|
| comprovante-dose.php | code (1) |
| prescricao-conduta.php | code (2) |
| afericao-temperatura.php | code (3) |
| comprovante-vacinacao.php | code (4) |
| registro-vacina.php | code (5) |
| registrar-dose-desktop.php | code (6) |
| carteirinha-mobile.php | code (7) |
| novo-compromisso-desktop.php | code (8) |
| perfil-crianca.php | code (9) |
| agenda-semanal-mobile.php | code (10) |
| rotina-diaria-mobile.php | code (11) |
| agenda-semanal-desktop.php | code (12) |
| cadastro-crianca-desktop.php | code (13) |
| rotina-tempo-real-mobile.php | code (14) |
| perfil-crianca-detalhe.php | code (15) |
| lista-criancas-mobile.php | code (16) |
| checklist-cuidadora.php | code (17) |
| painel-inicio-mobile.php | code (18) |

## Hospedagem
1. Envie a pasta inteira (via FTP ou Git) para a raiz pública (`public_html`, `/var/www/html`).
2. Apache: funciona direto. Nginx: use `index index.php;` e encaminhe `\.php$` para o PHP-FPM.
3. Para testar localmente: `php -S localhost:8000` dentro da pasta.
