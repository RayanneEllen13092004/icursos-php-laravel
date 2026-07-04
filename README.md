# Sistema de Gestão iCursos

Este é um sistema desenvolvido em PHP utilizando o framework Laravel. Ele foi criado para gerenciar alunos, cursos e matrículas de forma simples e eficiente.

## O que você vai precisar (Pré-requisitos)

Antes de baixar o projeto, certifique-se de ter os seguintes programas instalados no seu computador:
* **PHP** (versão 8.0 ou superior)
* **Composer** (Gerenciador de pacotes do PHP)
* **Git** (Para clonar o repositório)
* **Servidor de Banco de Dados** (MySQL ou PostgreSQL) e um gerenciador como DBeaver ou phpMyAdmin.

---

## Passo a Passo para Configurar o Projeto

Como o Laravel é um framework seguro, ele não envia arquivos pesados e senhas para o GitHub. Por isso, você precisará realizar os passos abaixo na primeira vez que for rodar o projeto no seu computador.

### 1. Baixar o código (Clone)
Abra o terminal na pasta onde deseja salvar o projeto e digite o comando abaixo para baixar o código:
`git clone https://github.com/RayanneEllen13092004/icursos-php-laravel.git`

Após clonar, entre na pasta do projeto recém-criada:
`cd icursos-php-laravel`

### 2. Instalar as dependências do Laravel
O código baixado do GitHub não contém a pasta "vendor" (que possui os arquivos centrais do Laravel). Para baixá-la, rode o comando:
`composer install`

### 3. Configurar o arquivo de ambiente e banco de dados
O arquivo de configuração com as senhas do banco de dados não vai para o GitHub. Você precisa criar o seu próprio arquivo local.

* Na raiz do projeto, procure por um arquivo chamado `.env.example`.
* Faça uma cópia desse arquivo e renomeie a cópia para `.env`.
* Abra o arquivo `.env` no seu editor de código (como o VS Code) e procure pela seção de banco de dados. Preencha com os dados do seu banco local, parecido com isto:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_seu_banco_de_dados
DB_USERNAME=seu_usuario_local
DB_PASSWORD=sua_senha_local

### 4. Gerar a chave de segurança
O Laravel precisa de uma chave criptográfica única para proteger as sessões e dados do sistema. Gere a sua rodando o comando:
`php artisan key:generate`

### 5. Iniciar o servidor local
Com tudo configurado, agora é só rodar o projeto! Digite o comando abaixo:
`php artisan serve`

O terminal exibirá um link (geralmente http://127.0.0.1:8000). Segure a tecla "Ctrl" e clique no link, ou copie e cole no seu navegador para ver o sistema funcionando.

---

## Dúvidas comuns no dia a dia

* **Preciso fazer todo esse passo a passo de novo amanhã?**
Não! Os passos 1 a 4 são feitos apenas na primeira vez. No dia a dia, você só precisará abrir a pasta do projeto no VS Code, abrir o terminal e rodar o `php artisan serve` (Passo 5).

* **Como baixar as atualizações que foram feitas no GitHub?**
Quando houver código novo na nuvem, abra o terminal na pasta do projeto e rode:
`git pull`