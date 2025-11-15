# LibraryHub - Sistema simples de biblioteca (PHP + MySQL)

## Requisitos

- XAMPP ou WampServer (PHP + MySQL) instalado
- Navegador web
- Opcional: VS Code

## Passos para rodar

1. Copie a pasta `public` deste projeto para dentro da pasta `htdocs` do XAMPP (por exemplo: `C:\xampp\htdocs\libraryhub`).

2. Inicie o **Apache** e o **MySQL** pelo painel do XAMPP.

3. Acesse `http://localhost/phpmyadmin`, clique em **Importar** e selecione o arquivo:
   `db/library_hub_db.sql` (que está dentro deste zip). Isso irá criar o banco `library_hub_db`
   com as tabelas `users`, `books`, `readers` e `loans` e um usuário administrador.

4. No navegador, acesse:
   `http://localhost/libraryhub/index.php` (ajuste o nome da pasta se tiver renomeado).

5. Faça login com:
   - E-mail: `admin@biblioteca.com`
   - Senha: `12345678`

Pronto! Você poderá:
- Cadastrar / editar / excluir **livros**
- Cadastrar / editar / excluir **leitores**
- Registrar **empréstimos** e **devoluções**
- Gerenciar **usuários** do sistema.

Nenhuma configuração adicional de código é necessária, apenas importar o SQL e garantir que o MySQL esteja rodando.
