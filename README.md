# Minhas Tarefas

Sistema acadêmico de tarefas feito em PHP puro, MySQL, MVC e Apache.

## Evidências da aplicação

### Tela de login

![Tela de login e cadastro](images/login.png)

### Dashboard

![Dashboard com a lista de tarefas](images/dashboard.png)

### Tela de edição de tarefa

![Formulário de edição de tarefa](images/editar.png)

## Executar com Docker

```bash
docker compose up --build
```

Acesse `http://localhost:8080`, crie uma conta e cadastre suas tarefas. Para apagar o banco e reiniciar: `docker compose down -v`.

## Executar no XAMPP

1. Copie a pasta para `htdocs`.
2. Crie o banco `task_manager` e importe `database/schema.sql` no phpMyAdmin.
3. Ajuste, se necessário, as credenciais padrão em `app/Core/Database.php` ou defina `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`.
4. Ative `mod_rewrite` e `AllowOverride All` no Apache.
5. Acesse `http://localhost/nome-da-pasta`.

## Organização e padrões

- **MVC:** controllers recebem requisições, models representam os dados e views PHP renderizam HTML.
- **DAO:** `UserDAO` e `TaskDAO` isolam todo SQL e trabalham com os models.
- **Singleton:** `Database` mantém uma única conexão PDO por requisição.
- **Factory:** `DAOFactory` centraliza a criação dos DAOs e suas dependências.
- **Front Controller:** `public/index.php` concentra a entrada e registra as rotas.

As senhas usam bcrypt via `password_hash`. Consultas usam prepared statements, formulários possuem token CSRF e cada operação de tarefa limita os dados ao usuário autenticado.

## Conclusão sugerida para a entrega

O projeto Minhas Tarefas foi desenvolvido em PHP puro com MySQL e arquitetura MVC. A aplicação permite cadastro e login com senha protegida por bcrypt, além do CRUD completo de tarefas pertencentes ao usuário autenticado. A persistência foi isolada em classes DAO que utilizam os models User e Task. Também foram aplicados os padrões Singleton para compartilhar a conexão PDO e Factory para criar os DAOs. O sistema possui roteamento próprio com Front Controller e `.htaccess`, mantendo controllers, regras de persistência e telas separados. O ambiente Docker reproduz Apache, PHP e MySQL para desenvolvimento no Linux e o código também pode ser executado no XAMPP.
