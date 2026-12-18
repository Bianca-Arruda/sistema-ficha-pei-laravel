

# Sistema de Ficha PEI

Sistema desenvolvido em Laravel 11 para o preenchimento e gerenciamento de Fichas PEI (Plano Educacional Individualizado). O projeto foi desenvolvido durante um estágio obrigatório de 36 dias, a partir de uma necessidade apresentada por uma instituição de ensino que já utilizava o sistema da empresa.

A proposta é facilitar o envio das informações pelos responsáveis dos alunos e permitir que a equipe autorizada consulte e imprima as fichas preenchidas.

## Funcionalidades

- Geração de um link individual para preenchimento da Ficha PEI de um aluno cadastrado.
- Disponibilização de formulário público para os responsáveis, acessado por meio do link.
- Preenchimento da ficha dividido em 13 seções, abrangendo identificação, responsáveis, gestação e nascimento, saúde, aspectos sensoriais, comportamento, comunicação, aprendizagem, interação social, autonomia, experiência escolar, acompanhamentos e potencialidades.
- Envio e finalização da ficha após o preenchimento.
- Compartilhamento do link por WhatsApp ou e-mail, quando há dados de contato disponíveis.
- Listagem das fichas, com informações do aluno, responsável, turma, turno, data e situação.
- Visualização dos dados preenchidos pelos responsáveis, permitindo que os funcionários autorizados consultem as respostas sem modificá-las, inclusive para auxiliar em caso de dúvidas durante o preenchimento.
- Versão formatada para impressão.
- Controle de acesso às funcionalidades administrativas por autenticação e permissões.

## Tecnologias utilizadas

- PHP
- Laravel 11
- Blade
- Bootstrap 5
- JavaScript
- MySQL ou outro banco de dados compatível configurado no ambiente Laravel

## Estrutura do projeto

O projeto está organizado na estrutura padrão do Laravel. Alguns diretórios importantes:

| Diretório ou arquivo | Descrição |
|---|---|
| `app/Http/Controllers` | Controladores responsáveis pelas funcionalidades do sistema. |
| `app/Models` | Models utilizados para representar os dados da aplicação. |
| `app/Http/Middleware` | Middlewares da aplicação. |
| `resources/views` | Telas e componentes Blade. |
| `routes/web.php` | Rotas públicas e administrativas. |
| `database` | Migrations, seeders e demais arquivos relacionados ao banco de dados. |
| `public` | Arquivos públicos da aplicação. |
| `config` | Arquivos de configuração do Laravel. |

## Telas do sistema

As imagens abaixo apresentam algumas partes das telas desenvolvidas. Como o formulário e a ficha possuem bastante conteúdo, algumas capturas mostram somente um trecho da interface com dados fictícios.

### Geração de link

Tela utilizada pela equipe administrativa para selecionar um aluno e gerar o link individual da Ficha PEI.

![Tela de geração de link](docs/images/gerar-link.png)

### Link para preenchimento

Após a geração, o sistema apresenta o link da ficha e disponibiliza opções para copiá-lo ou compartilhá-lo por WhatsApp e e-mail.

![Tela do link público](docs/images/link-publico.png)

### Listagem das fichas

Tela administrativa com as fichas cadastradas, informações dos alunos e responsáveis, turma, turno, data, situação e ações disponíveis conforme as permissões do usuário.

![Listagem das fichas](docs/images/lista-fichas.png)

### Formulário de preenchimento

O formulário é disponibilizado ao responsável por meio de um link individual. Alguns dados já são preenchidos automaticamente pelo sistema, como nome do aluno, nome do responsável, turma, data de nascimento, turno e sexo. Os demais campos devem ser preenchidos pelo responsável, de acordo com as informações solicitadas em cada seção.

A imagem apresenta apenas uma parte do formulário. A ficha completa possui outras seções e campos que não aparecem nesta captura.

![Formulário de preenchimento](docs/images/formulario-preenchimento.png)

### Visualização da ficha

Depois do envio, a equipe autorizada pode consultar as informações registradas na Ficha PEI.

A captura mostra somente um trecho da tela de visualização, pois a ficha completa contém diversas seções.

![Visualização da ficha](docs/images/visualizacao-ficha.png)

### Impressão da ficha

O sistema também disponibiliza uma versão organizada para impressão, com formatação de documento A4 e espaços destinados às assinaturas.

A imagem apresenta apenas uma parte do documento. A ficha completa pode ocupar mais de uma página.

![Impressão da ficha](docs/images/impressao-ficha.png)

## Como executar o projeto

### Requisitos

Antes de iniciar, verifique se o ambiente possui:

- PHP 8.2 ou superior.
- Composer.
- Node.js e npm.
- Um banco de dados compatível com a configuração do Laravel.

### 1. Clonar o repositório

```bash
git clone https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
```

Entre na pasta do projeto:

```bash
cd sistema-ficha-pei-laravel
```

### 2. Instalar as dependências do PHP

```bash
composer install
```

### 3. Configurar o arquivo de ambiente

Crie uma cópia do arquivo de exemplo:

No Windows:

```bash
copy .env.example .env
```

No Linux ou macOS:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure os dados de conexão com o banco de dados utilizado no ambiente.

### 4. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 5. Criar as tabelas do banco de dados

Depois de configurar a conexão, execute:

```bash
php artisan migrate
```

### 6. Instalar as dependências do frontend

```bash
npm install
```

Para gerar os arquivos do frontend:

```bash
npm run build
```

### 7. Iniciar o servidor

```bash
php artisan serve
```

A aplicação poderá ser acessada pelo endereço:

```text
http://127.0.0.1:8000
```
