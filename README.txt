# LIVORA — Perfil do Leitor

## Requisitos
- Docker Desktop instalado e aberto.

## Iniciar
Abra o terminal dentro desta pasta e execute:

docker compose up -d --build

Depois acesse:
http://localhost:8080/perfil.html

## Parar
docker compose down

## Banco
MySQL roda no container livora_db.
O site HTML usa JavaScript (fetch) para chamar a API PHP.
A API PHP conecta ao MySQL.

## Estrutura
web/              HTML, CSS e JavaScript
api/              API PHP
db/               criação das tabelas
nginx/            configuração do servidor web
docker-compose.yml

## Observação
O navegador não acessa o MySQL diretamente. O fluxo correto é:
HTML -> JavaScript -> API PHP -> MySQL

Logo: web/logo-livora.png (logo enviada pelo usuário).
