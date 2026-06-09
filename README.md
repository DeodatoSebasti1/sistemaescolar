# Sistema de Gestao Escolar

Plataforma web em Laravel para apoiar a gestao academica e administrativa de uma escola, com autenticacao, dashboards por perfil e uma base organizada para evoluir por modulos.

## Estado atual

Esta primeira versao funcional inclui:

- autenticacao com Laravel Breeze
- login apenas para contas criadas internamente pela escola
- dashboard adaptado por perfil
- perfis de `admin`, `secretary`, `teacher`, `student` e `guardian`
- gestao de anos letivos
- gestao de alunos
- gestao de professores
- gestao de turmas
- gestao de disciplinas
- gestao de matriculas
- gestao de pagamentos
- comunicados no dashboard

Ainda ficaram fora desta fase:

- notas
- presencas
- documentos
- relatorios detalhados
- mensagens internas

## Arquitetura inicial

O projeto foi montado com foco em simplicidade e facilidade de evolucao:

- `app/Models`: entidades principais do dominio escolar
- `app/Http/Controllers/Admin`: CRUDs administrativos
- `app/Http/Middleware/EnsureUserHasRole.php`: controlo simples de acesso por papel
- `resources/views/admin`: interfaces administrativas por modulo
- `resources/views/dashboard.blade.php`: painel principal por perfil
- `database/seeders/DatabaseSeeder.php`: dados iniciais e contas de demonstracao

## Perfis e permissões

- `admin`: acesso total aos modulos base e configuracao
- `secretary`: acesso ao dashboard, matriculas e pagamentos
- `teacher`: acesso ao dashboard do professor
- `student`: acesso ao dashboard do aluno
- `guardian`: acesso ao dashboard do encarregado com base no email do encarregado associado ao aluno

## Politica de acesso

Nao existe registo publico.

- alunos, professores e encarregados nao criam conta pela landing page
- a secretaria valida documentos e emolumentos antes de formalizar a matricula
- a secretaria ou a administracao cria ou ativa a conta no sistema
- o utilizador entra apenas pela pagina de login com credenciais fornecidas pela escola

## Contas de demonstração

Depois de correr o seeder:

- `admin@escola.test`
- `professor@escola.test`
- `aluno@escola.test`
- `encarregado@escola.test`
- password: `password`

## Base de dados

O ficheiro `.env.example` ja esta preparado para MySQL com defaults comuns do XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistemaescolar
DB_USERNAME=root
DB_PASSWORD=
```

Nota:
O `.env` atual ficou em `sqlite` para permitir bootstrap e validacao imediata sem depender da criacao manual da base MySQL. Se quiseres passar para MySQL agora, basta:

1. criar a base `sistemaescolar`
2. copiar os valores do `.env.example` para o `.env`
3. correr as migracoes novamente

## Instalação

```bash
/Applications/XAMPP/xamppfiles/bin/php ./composer install
npm install
cp .env.example .env
/Applications/XAMPP/xamppfiles/bin/php artisan key:generate
/Applications/XAMPP/xamppfiles/bin/php artisan migrate --seed
npm run build
```

Para desenvolvimento:

```bash
/Applications/XAMPP/xamppfiles/bin/php artisan serve
npm run dev
```

## Próximos passos sugeridos

1. ligar alunos e professores a contas de utilizador criadas pela administração
2. implementar notas por disciplina e periodo
3. implementar presencas com justificacao
4. criar relatorios exportaveis
5. reforcar auditoria de acoes e logs administrativos
