# Abutres Cuiabá — Gestão da Sede

Sistema web responsivo em PHP 8.2+ e MySQL 8+/MariaDB 10.6+, sem Docker e sem dependências externas. Projeto inicial (MVP).

## Instalação

1. Crie um banco MySQL e importe **schema.sql** (ajuste o nome do banco se necessário).
2. Copie **config.example.php** para **config.php** e configure DSN, usuário, senha, base_path (ex.: `/abutres`) e upload_dir.
3. Aponte o domínio ou subdiretório ao projeto, habilite PDO MySQL, fileinfo e sessões PHP; certifique-se de que `storage/uploads` seja gravável pelo servidor.
4. Acesse **setup.php** para registrar o primeiro administrador. Bloqueie/remova **setup.php** depois.
5. Acesse **index.php?page=login** e cadastre os demais integrantes na aba Integrantes.

## Permissões

A graduação (`prospero`, `meio_escudo`, `escudado`) é distinta dos cargos (presidente, vice_presidente, diretor, subdiretor, admin, sargento_armas, disciplina).

- Todos: visualizar mural/eventos e suas atividades; concluir **somente tarefas próprias** com foto; registrar problemas.
- Presidente/vice/diretor/subdiretor/admin: gerenciar escalas, tarefas, ocorrências, mensalidades, caixa e bar.
- Admin: cadastrar integrantes e atribuir graduação e cargos.
- Sargento de armas/disciplina: acompanham chamados; demais permissões deverão ser ajustadas conforme regimento aprovado.

## Segurança e limites do MVP

- Login com hash de senha, consultas parametrizadas, CSRF, autorização nas operações, fotos JPG/PNG/WebP até 5 MB, nomes aleatórios e auditoria.
- **Atenção:** como o repositório é público, **nunca** commite `config.php`, credenciais, comprovantes ou fotos.
- `storage` deve permanecer inacessível via HTTP (Apache .htaccess incluso); em Nginx, configure bloqueio equivalente. Fotos são entregues pela rota autenticada `?page=photo&file=...`.
- MVP sem notificações, recuperação de senha, comprovante financeiro anexado, pagamentos automáticos ou conciliação bancária. Para produção, implemente backups, 2FA para cargos financeiros, rate limiting, HTTPS e revisão de acesso.
- Os indicadores resumem operações registradas no sistema, não dados reais preexistentes.
