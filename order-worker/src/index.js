require("dotenv").config();
const { connectRabbit } = require("./config/rabbitmq");
const { consumeOrder } = require("./consumers/orderCreated.consumer");

async function start() {
  while (true) {
    try {
      const { channel } = await connectRabbit();

      console.log("✅ Worker conectado ao RabbitMQ");

      await consumeOrder(channel);

      break;
    } catch (error) {
      console.error(
        "❌ RabbitMQ ainda não disponível. Tentando novamente em 5s...",
      );
      console.error(error.message);

      await new Promise((resolve) => setTimeout(resolve, 5000));
    }
  }
}

start();
