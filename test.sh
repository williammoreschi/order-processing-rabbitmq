#!/bin/bash

echo "🚀 Subindo ambiente com 3 workers..."

docker compose up -d --scale node-worker=3

echo "⏳ Aguardando serviços iniciarem..."
until curl -s http://localhost:8080 > /dev/null; do
  echo "Esperando API..."
  sleep 2
done

echo "📦 Enviando pedidos..."

for i in {1..20}; do
  curl -s -X POST http://localhost:8080/orders \
  -H "Content-Type: application/json" \
  -d '{}' > /dev/null

  echo "Pedido $i enviado"

  sleep 0.2
done

echo "✅ Teste finalizado"