# OuvidoriaWeb

Sistema de ouvidoria para gerenciar e responder opiniões dos usuários.

## Requisitos

- Docker
- Docker Compose

## Instalação com Docker

1. Clone o repositório:
   ```
   git clone https://github.com/GuiSteinn/OuvidoriaWeb.git
   cd OuvidoriaWeb
   ```

2. Copie o arquivo .env.example para .env:
   ```
   cp .env.example .env
   ```

3. Configure o arquivo .env para utilizar o MySQL com Docker:
   ```
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=ouvidoriaweb
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

4. Inicie os containers Docker:
   ```
   # No Windows (PowerShell)
   .\docker-helper.ps1 start
   
   # No Windows (CMD)
   docker-helper.bat start
   
   # No Linux/macOS
   ./docker-helper.sh start
   ```

5. Instale as dependências do Composer e gere a chave da aplicação:
   ```
   # No Windows (PowerShell)
   .\docker-helper.ps1 composer install
   .\docker-helper.ps1 artisan key:generate
   
   # No Windows (CMD)
   docker-helper.bat composer install
   docker-helper.bat artisan key:generate
   
   # No Linux/macOS
   ./docker-helper.sh composer install
   ./docker-helper.sh artisan key:generate
   ```

6. Execute as migrações do banco de dados:
   ```
   # No Windows (PowerShell)
   .\docker-helper.ps1 artisan migrate
   
   # No Windows (CMD)
   docker-helper.bat artisan migrate
   
   # No Linux/macOS
   ./docker-helper.sh artisan migrate
   ```

7. Instale e compile os assets:
   ```
   # No Windows (PowerShell)
   .\docker-helper.ps1 npm install
   .\docker-helper.ps1 npm run dev
   
   # No Windows (CMD)
   docker-helper.bat npm install
   docker-helper.bat npm run dev
   
   # No Linux/macOS
   ./docker-helper.sh npm install
   ./docker-helper.sh npm run dev
   ```

8. Acesse a aplicação em [http://localhost](http://localhost)

## Comandos Úteis (Docker Helper)

O script `docker-helper` facilita a execução de comandos nos containers:

- `start` - Inicia os containers
- `stop` - Para os containers
- `composer [comando]` - Executa comandos Composer
- `npm [comando]` - Executa comandos NPM
- `artisan [comando]` - Executa comandos Laravel Artisan
- `bash` - Abre um terminal no container da aplicação
- `mysql` - Conecta ao CLI do MySQL
- `status` - Mostra o status dos containers
- `logs` - Visualiza logs dos containers

Exemplo:
```bash
# No Windows (PowerShell)
.\docker-helper.ps1 artisan migrate:fresh --seed

# No Windows (CMD)
docker-helper.bat artisan migrate:fresh --seed

# No Linux/macOS
./docker-helper.sh artisan migrate:fresh --seed
```

## Estrutura do Projeto

- `/app` - Código principal da aplicação Laravel
- `/resources` - Views, CSS e JavaScript
- `/routes` - Rotas da aplicação
- `/docker` - Configurações do ambiente Docker

## Ambientes Docker

Este projeto utiliza Docker para simplificar o ambiente de desenvolvimento:

### Containers

- **app** - PHP-FPM com as dependências necessárias e o Composer
- **webserver** - Nginx para servir a aplicação
- **db** - MySQL para o banco de dados
- **node** - Node.js para compilação dos assets frontend

### Configurações Docker

As configurações do Docker estão no diretório `/docker`:

- `/docker/nginx/conf.d/` - Configurações do Nginx
- `/docker/php/local.ini` - Configurações PHP
- `/docker/mysql/my.cnf` - Configurações MySQL

## Sobre OuvidoriaWeb

Este sistema permite:

- Envio de opiniões por usuários anônimos ou autenticados
- Visualização e gerenciamento de opiniões
- Respostas às opiniões enviadas
- Controle de status das opiniões (pendente, visualizado, respondido)
