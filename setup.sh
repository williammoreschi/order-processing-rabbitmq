#!/bin/bash

echo "Configurando ambiente..."

cp .env.example .env
cp php-api/.env.example php-api/.env
cp order-worker/.env.example order-worker/.env

echo "Subindo containers..."

docker compose up --build -d

echo "Projeto iniciado!"