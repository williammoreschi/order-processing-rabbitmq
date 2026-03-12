# Order Worker System

Sistema de processamento de pedidos baseado em **arquitetura orientada a eventos (Event-Driven Architecture)** utilizando mensageria.

O projeto demonstra como desacoplar uma API de negócio do processamento pesado utilizando filas e workers.

---

## 📌 Objetivo

Simular um fluxo real de processamento de pedidos onde:

1. Uma API recebe pedidos.
2. O pedido é salvo no banco de dados.
3. Uma mensagem é enviada para uma fila.
4. Um worker consome a mensagem e processa o pedido de forma assíncrona.

Esse modelo é utilizado em sistemas reais para lidar com tarefas demoradas como:

- Processamento de pagamento
- Envio de e-mails
- Geração de relatórios
- Processamento de arquivos

---

## 🧱 Stack

- **PHP (CodeIgniter)** — API REST (Producer)
- **RabbitMQ** — Broker de mensagens
- **Node.js** — Worker (Consumer)
- **MySQL** — Banco de dados
- **Docker Compose** — Orquestração de containers

---

## 🧠 Conceitos demonstrados

Este projeto demonstra diversos conceitos importantes de arquitetura backend:

- Processamento assíncrono
- Event-Driven Architecture
- Producer / Consumer pattern
- Retry controlado
- Dead Letter Queue (DLQ)
- Controle de concorrência com `prefetch`
- Separação de responsabilidades
- Containerização com Docker
- Comunicação entre serviços via network Docker

---

## 📊 Arquitetura

```text
[ Cliente ]
     │
     ▼
[ PHP API (CodeIgniter) ] ──(salva pedido)──► [ MySQL ]
     │
     ▼
[ RabbitMQ ] (fila: order.created)
     │
     ▼
[ Node Worker ] ──(atualiza status)──► [ MySQL ]
```

## Fluxo resumido:

```text
Cliente → API → Banco → RabbitMQ → Worker → Banco
```

🔄 Fluxo de processamento detalhado

1. Cliente envia requisição para a API.

2. API cria o pedido no banco.

3. API publica mensagem na fila order.created.

4. Worker Node consome a mensagem.

5. Worker tenta processar o pedido.

6. Se sucesso → status finished.

7. Se falha após retry → status failed.

## ⚙️ Controle de concorrência

O worker utiliza:

```js
channel.prefetch(5);
```

Isso faz com que o RabbitMQ envie no máximo 5 mensagens por vez para cada worker. Quando um worker termina de processar uma mensagem, ele recebe outra automaticamente.

## ♻️ Retry

O processamento possui retry interno:

```text
1ª tentativa ➔ falha ➔ retry ➔ falha novamente ➔ status = failed
```

Esse padrão evita falhas causadas por problemas temporários.

## 📦 Requisitos

- Docker
- Docker Compose
- Git

## 🐳 Executando o projeto

```bash
git clone <repo>
cd order-worker-system

# Dar permissão ao script
chmod +x setup.sh

# Rodar projeto
./setup.sh #inicia o ambiente padrão
```

Este script realiza o build das imagens Docker e sobe o ambiente padrão da aplicação.

## Testando o projeto com múltiplos workers

```bash
# Dar permissão ao script
chmod +x test.sh

# Rodar projeto
./test.sh # escala o worker e envia 20 requisições
```

Este script escala o serviço node-worker para 3 containers no ambiente já em execução e envia 20 requisições para a API, permitindo observar o processamento distribuído das mensagens entre os workers.

## Serviços disponíveis:

| Serviço            | URL                                              |
| ------------------ | ------------------------------------------------ |
| API                | [http://localhost:8080](http://localhost:8080)   |
| RabbitMQ Dashboard | [http://localhost:15672](http://localhost:15672) |
| MySQL              | localhost:3306                                   |

## Credenciais RabbitMQ:

- User: guest
- Password: guest

## 🧪 Testando a API

### Criar pedido

```bash
curl -X POST http://localhost:8080/orders \
-H "Content-Type: application/json" \
-d '{"value":200}'
```

Resposta:

```js
{
  "message": "Order created",
  "order": {
    "id": "69b1881eb76c9",
    "value": 200,
    "status": "pending"
  }
}
```

O worker irá consumir automaticamente a mensagem logo em seguida.

### Listar pedidos

```bash
curl -X GET http://localhost:8080/orders
```

Resposta:

```js
[
  {
    id: "69b1881eb76c9",
    value: 200,
    status: "finished",
  },
  {
    id: "69b18904b43c7",
    value: 150,
    status: "failed",
  },
];
```

### Buscar pedido

```bash
curl http://localhost:8080/orders/{id}
```

Exemplo:

```bash
curl http://localhost:8080/orders/69b1881eb76c9
```

Resposta:

```js
{
  "id": "69b1881eb76c9",
  "value": 200,
  "status": "pending"
}
```

## 📡 Endpoints

| Método | Endpoint       | Descrição              |
| ------ | -------------- | ---------------------- |
| POST   | `/orders`      | Cria um novo pedido    |
| GET    | `/orders`      | Lista todos os pedidos |
| GET    | `/orders/{id}` | Busca pedido por ID    |

## 🧩 Analogia simples

Imagine o fluxo de um restaurante:

Cliente faz pedido ➔ Atendente (API) ➔ Pedido vai para o varal ➔ Cozinha pega pedido

| Restaurante      | Sistema     |
| ---------------- | ----------- |
| Cliente          | Usuário     |
| Atendente        | API PHP     |
| Varal de pedidos | RabbitMQ    |
| Cozinha          | Worker Node |

Assim, o cliente não precisa esperar o prato ficar pronto para que o atendente possa atender a próxima pessoa.

## 📁 Estrutura do projeto

```text
order-worker-system/
├── php-api/
│   ├── Controllers/
│   ├── Services/
│   ├── Models/
│   └── Libraries/
├── order-worker/
│   ├── consumers/
│   ├── services/
│   ├── repositories/
│   └── infra/
├── mysql_data/
│   ├── .gitkeep
└── docker-compose.yml
```

## 🚀 Possíveis evoluções

- Retry com delay (Backoff)
- Observabilidade (logs estruturados)
- Métricas de fila
- Processamento distribuído
- Workers escaláveis

## 📚 Finalidade

Este projeto foi desenvolvido para estudo e demonstração de arquitetura baseada em mensageria, servindo como exemplo prático de integração entre serviços utilizando RabbitMQ.
