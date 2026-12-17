# VOX - Plano do Projeto

## Etapas

- [x] **Etapa 1 - Ambiente e Laravel:** conferir versões, validar extensões necessárias, instalar a versão estável compatível do Laravel e documentar os requisitos do ambiente. PHP 8.5.4, Composer 2.10.3, Node.js 22.22.1 e NPM 9.2.0 disponíveis. Laravel 13.46.0 instalado. SQLite habilitado pelos módulos `/usr/lib/php/20250925/pdo_sqlite.so` e `sqlite3.so`; `php artisan migrate --force` executado com sucesso.
- [x] **Etapa 2 - Dados:** SQLite, migrations, relações, unicidade de votos, categorias, comentários, denúncias e enquetes implementados.
- [x] **Etapa 3 - Autenticação:** cadastro, login, logout, perfil, alteração de senha, papéis e autorização do servidor implementados.
- [x] **Etapa 4 - Experiência principal:** landing page, dashboard, tema claro/escuro e layout responsivo implementados.
- [x] **Etapa 5 - Propostas e votos:** CRUD, filtros, anonimato, estados, histórico e voto alterável/único implementados.
- [x] **Etapa 6 - Discussão e enquetes:** comentários, respostas, denúncias, moderação e enquetes com resultado implementados.
- [x] **Etapa 7 - Participação:** notificações internas, acompanhamento de propostas, XP sem spam, conquistas e orçamento participativo fictício implementados.
- [x] **Etapa 8 - Administração:** dashboard, moderação de propostas, denúncias, usuários e categorias implementados.
- [x] **Etapa 9 - Qualidade e segurança:** 33 testes, 90 assertions, build Vite e validação de migrations executados.
- [ ] **Etapa 10 - Entrega:** README em finalização; Git não inicializado neste workspace e publicação não realizada.

## Critérios de conclusão

Cada etapa será marcada como concluída somente após implementação e verificação correspondente. A instalação e os comandos reais executados serão anotados aqui durante o desenvolvimento.
