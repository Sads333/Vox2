# VOX — Democracia Escolar

**DUPLA: LUIZ EMANOEL Nº29 / LUIZ GUSTAVO Nº30**

**Sua voz transforma a escola.**

O VOX é uma plataforma de participação estudantil. A comunidade pode propor melhorias para a escola, debater ideias, votar e acompanhar as decisões da administração. Uma sugestão como criar uma horta comunitária ganha uma página própria com justificativa, benefícios, discussão, votos e histórico de mudanças.

[Conhecer as páginas](#mapa-do-site) · [Ver permissões](#perfis-e-permissões) · [Instalar](#instalação-local) · [Testar o fluxo](#roteiro-de-demonstração)

## Mapa do site

| Página | Endereço | O que você encontra |
| --- | --- | --- |
| Início | `/` | Apresentação do VOX, exemplo de proposta, etapas da participação, benefícios, temas claro e escuro e acesso ao cadastro e login. |
| Cadastro e entrada | `/register`, `/login` | Criação de conta, autenticação e acesso à recuperação de senha. |
| Recuperação de senha | `/forgot-password` | Solicitação de um link para definir uma nova senha. |
| Visão geral | `/dashboard` | Indicadores de participação, categorias e até cinco propostas recentes. |
| Propostas | `/proposals` | Busca por título ou descrição, filtros por categoria e situação, ordenação por data ou quantidade de votos e páginas com até 12 propostas. |
| Nova proposta | `/proposals/create` | Formulário para apresentar uma ideia, com imagem opcional e opção de anonimato. |
| Detalhes | `/proposals/{id}` | Conteúdo, votação, comentários, respostas, acompanhamento e histórico da proposta. |
| Edição | `/proposals/{id}/edit` | Alteração dos dados da proposta conforme as permissões da conta. |
| Propostas acompanhadas | `/proposals/following` | Lista pessoal das ideias que o usuário decidiu seguir. |
| Enquetes | `/polls`, `/polls/{id}` | Consultas da comunidade, alternativas, participação e resultados. |
| Nova enquete | `/polls/create` | Criação de uma consulta com alternativas e período de votação. |
| Orçamento participativo | `/budget` | Projetos ativos, custos estimados, votos recebidos e escolhas do usuário. |
| Conquistas | `/achievements` | Experiência acumulada, barra de progresso e conquistas desbloqueadas. |
| Notificações | `/notifications` | Avisos internos com opção de marcar um aviso ou todos como lidos. |
| Perfil | `/profile` | Atualização de nome e e-mail, troca de senha e exclusão da conta. |
| Administração | `/admin` | Visão geral da moderação e análise de denúncias. |
| Gestão de propostas | `/admin/proposals` | Situação, datas de votação e observações administrativas. |
| Gestão de usuários | `/admin/users` | Consulta de contas e alteração de papéis. |
| Gestão de categorias | `/admin/categories` | Listagem e cadastro de categorias com nome e descrição. |

Substitua `{id}` pelo número do registro. As áreas de participação exigem login. A conta também permite encerrar a sessão. O projeto possui rotas de confirmação de senha e verificação de e-mail.

A página inicial usa exemplos para apresentar a plataforma. A visão geral consulta o banco para contar participantes, propostas, votações abertas por situação e propostas concluídas. O indicador de aprovadas inclui as que já estão em execução ou foram concluídas.

## Perfis e permissões

| Ação | Estudante | Moderador | Administrador |
| --- | --- | --- | --- |
| Publicar, seguir, votar, comentar e denunciar | Sim | Sim | Sim |
| Editar ou excluir propostas | Próprias, enquanto aguardam moderação | Todas | Todas |
| Editar ou excluir comentários | Próprios | Todos | Todos |
| Ocultar comentários | Não | Sim | Sim |
| Votar em enquetes e projetos do orçamento | Sim | Sim | Sim |
| Criar enquetes | Não | Sim | Sim |
| Definir situação e período de votação de propostas | Não | Não | Sim |
| Resolver denúncias, alterar papéis e cadastrar categorias | Não | Não | Sim |

As permissões são verificadas no servidor. A [política de propostas](app/Policies/ProposalPolicy.php) controla a autoria e a situação exigidas para edição e exclusão. O [controlador administrativo](app/Http/Controllers/AdminController.php) restringe as rotas administrativas ao papel `admin`.

## Como uma proposta funciona

### 1. Publicação

Escolha uma categoria e explique o problema, a solução e os benefícios esperados para a comunidade.

| Campo | Regra |
| --- | --- |
| Título | De 5 a 120 caracteres |
| Descrição | De 20 a 5.000 caracteres |
| Justificativa | De 20 a 3.000 caracteres |
| Benefícios esperados | De 20 a 3.000 caracteres |
| Categoria | Obrigatória, selecionada entre as categorias disponíveis |
| Imagem | Opcional, em JPG, JPEG, PNG ou WebP, com até 2 MB |
| Anonimato | Opcional. O sistema mantém o vínculo com a conta autora no banco. |

A instalação de demonstração inclui Infraestrutura, Educação, Tecnologia, Esportes, Cultura, Alimentação, Sustentabilidade, Eventos, Convivência escolar e Outros.

### 2. Moderação e acompanhamento

Toda proposta começa aguardando moderação. A administração pode registrar uma observação, definir o período de votação e alterar a situação. O histórico permite acompanhar essas decisões.

| Situação | Significado |
| --- | --- |
| Aguardando moderação | A ideia foi enviada e aguarda avaliação inicial. |
| Em votação | A comunidade pode votar dentro do período definido. |
| Em análise | A proposta está sendo avaliada pela administração. |
| Aprovada | A escola aceitou a ideia. |
| Em execução | A implementação começou. |
| Concluída | A mudança foi realizada. |
| Rejeitada | A proposta foi recusada. |

A mudança de situação é manual. A quantidade de votos não aprova a proposta automaticamente. Ao seguir uma ideia, o usuário passa a receber avisos internos quando outra pessoa altera sua situação. É possível deixar de seguir a qualquer momento.

### 3. Votos e debate

- Cada conta registra um voto favorável ou contrário por proposta. Durante a votação, é possível mudar de opinião ou retirar o voto.
- Para receber votos, a proposta precisa estar **em votação**, com início e término definidos e dentro do prazo.
- Comentários e respostas aceitam de 2 a 2.000 caracteres. Cada resposta pertence à discussão da mesma proposta.
- Um participante pode denunciar conteúdo inadequado. O sistema evita denúncias pendentes repetidas da mesma pessoa sobre o mesmo comentário.
- A moderação pode ocultar comentários. A administração pode marcar denúncias como resolvidas ou rejeitadas.

## Outras formas de participação

### Enquetes

Moderadores e administradores definem título, descrição opcional, início, término e pelo menos duas alternativas, uma por linha. Em uma enquete ativa dentro do prazo, cada usuário escolhe uma alternativa. Se votar novamente, a escolha anterior é atualizada.

### Orçamento participativo

O VOX simula um orçamento de **R$ 15.000**. Cada pessoa pode apoiar vários projetos, uma vez por projeto. A votação registra preferências e não movimenta dinheiro.

| Projeto de demonstração | Custo estimado | 
| --- | ---: |
| Espaço de convivência | R$ 1.500 |
| Biblioteca | R$ 2.000 |
| Equipamentos de informática | R$ 3.000 |
| Reforma da quadra | R$ 5.000 |

### Experiência e conquistas

A primeira proposta rende **25 XP** e desbloqueia **Primeira Proposta** quando a conquista está cadastrada. Cada novo projeto apoiado no orçamento rende **5 XP**. Repetir o voto no mesmo projeto não gera pontos extras.

A barra de progresso usa ciclos de 100 XP. O banco de demonstração também cadastra Voz Ativa, Cidadão Consciente, Agente de Mudança e Colaborador da Comunidade. Entre essas conquistas, o fluxo automático de desbloqueio identificado no código é o da primeira proposta.

## Instalação local

O projeto usa Laravel 13, PHP, Blade, Tailwind CSS, Alpine.js, JavaScript e Vite. A configuração de demonstração usa SQLite.

### Requisitos

- PHP 8.3 ou superior da série 8, conforme o Composer. Recomenda-se PHP 8.5 para reproduzir o ambiente local.
- Extensões PHP para SQLite, incluindo `pdo_sqlite` e `sqlite3`, além de `mbstring`, `openssl`, `xml`, `curl` e `fileinfo`.
- Composer 2, Node.js 22.12 ou superior compatível com Vite 8 e npm.

### Primeira execução

Na pasta que contém o arquivo `artisan`, execute os comandos abaixo em um terminal Bash. Use este procedimento em uma instalação nova. Se a aplicação já estiver configurada, preserve o arquivo `.env`, a chave e o banco existentes.

```bash
composer install
npm ci
cp -n .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Confira os valores no arquivo `.env` antes de criar as tabelas.

```dotenv
APP_URL=http://127.0.0.1:8000
APP_LOCALE=pt_BR
APP_FAKER_LOCALE=pt_BR
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

Sem um caminho personalizado em `DB_DATABASE`, o projeto usa `database/database.sqlite`. Os comandos abaixo criam as tabelas, carregam os dados de demonstração e iniciam o site.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Abra [o VOX no navegador](http://127.0.0.1:8000). Nas próximas execuções, basta iniciar o servidor se o banco e os arquivos compilados já estiverem prontos. Para editar o CSS e o JavaScript com atualização automática, mantenha `npm run dev` em um segundo terminal.

### Contas de demonstração

| Perfil | E-mail | Senha local |
| --- | --- | --- |
| Estudante | `estudante@vox.local` | `password` |
| Moderador | `professor@vox.local` | `password` |
| Administrador | `admin@vox.local` | `password` |

Use essas contas somente em ambiente local. Executar novamente o [DatabaseSeeder](database/seeders/DatabaseSeeder.php) redefine os papéis e as senhas dessas contas. O carregamento inicial cria usuários, categorias, conquistas e projetos de orçamento. Propostas e enquetes devem ser criadas pelo site.

## Roteiro de demonstração

1. Entre como estudante e publique uma proposta de horta comunitária na categoria Sustentabilidade. Abra a proposta, siga a ideia e confira a página de conquistas.
2. Em outra janela ou perfil do navegador, entre como administrador. Em **Administração → Propostas**, selecione **Em votação**, defina um início no passado e um término no futuro e salve uma observação.
3. Volte à conta de estudante. Confira a notificação, vote, altere o voto e escreva um comentário.
4. Entre como moderador e crie uma enquete com duas alternativas. Use a conta de estudante para votar e conferir o resultado.
5. Na seção de orçamento, apoie um projeto. Confira o acréscimo de 5 XP em **Conquistas**.
6. Como administrador, registre a decisão sobre a proposta e confira a mudança no histórico.

## Manutenção e testes

| Comando | Finalidade |
| --- | --- |
| `php artisan test --compact` | Executar os testes automatizados com SQLite em memória, conforme o arquivo phpunit.xml. |
| `php artisan route:list --except-vendor` | Conferir os endereços, métodos HTTP e controladores do projeto. |
| `php artisan migrate:status` | Verificar quais migrações já foram executadas. |
| `npm run build` | Gerar os arquivos de produção do front-end. |
| `php artisan config:clear` | Descartar a configuração em cache após alterações no ambiente. |

### Problemas comuns

- **Imagem enviada não aparece.** Use `ls -l public/storage` e confira se o destino é a pasta `storage/app/public` da instalação atual. Se a pasta do projeto foi copiada e o link ainda aponta para a instalação antiga, confirme que ele é um link simbólico antes de recriá-lo com `php artisan storage:link --force`.
- **Página sem estilos ou erro de manifesto do Vite.** Execute `npm ci` e `npm run build` na raiz do projeto.
- **A recuperação de senha não chega por e-mail.** Com `MAIL_MAILER=log`, consulte o log local em `storage/logs`. Para enviar mensagens reais, configure um serviço de e-mail.
- **A votação está indisponível.** Confira a situação e as datas da proposta ou o período ativo da enquete.
- **Erro 403 na administração.** Entre com uma conta de administrador. O perfil de moderador tem permissões específicas nas páginas de propostas e enquetes.

### Onde encontrar o código

| Caminho | Conteúdo |
| --- | --- |
| [routes/web.php](routes/web.php) e [routes/auth.php](routes/auth.php) | Rotas da aplicação e autenticação |
| [resources/views/landing.blade.php](resources/views/landing.blade.php) | Página inicial exibida em `/` |
| [resources/views](resources/views) | Páginas, componentes, menus e layouts Blade |
| [resources/css](resources/css) e [resources/js](resources/js) | Estilos e comportamento da interface |
| [app/Http/Controllers](app/Http/Controllers) | Operações das páginas e regras de participação |
| [app/Http/Requests](app/Http/Requests) e [app/Policies](app/Policies) | Validação e autorização |
| [app/Models](app/Models) e [app/Notifications](app/Notifications) | Entidades, relações e avisos |
| [database/migrations](database/migrations) e [database/seeders](database/seeders) | Estrutura e dados iniciais do banco |
| [tests/Feature](tests/Feature) | Testes de autenticação, perfil, propostas, votos, acompanhamento, comentários e enquetes |

### Segurança e publicação

O projeto usa autenticação por sessão, proteção CSRF, hash de senhas, validação no servidor e controles de acesso por papel. Antes de publicar, configure o servidor para expor somente `public/`, desative `APP_DEBUG`, proteja o arquivo `.env` e remova as contas de demonstração. Imagens de propostas ficam em armazenamento público. Evite incluir dados pessoais nas imagens e nos textos.
