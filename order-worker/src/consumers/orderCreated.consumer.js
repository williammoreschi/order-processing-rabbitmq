const { processOrder } = require("../services/processOrder.service");

async function consumeOrder(channel) {
  const metrics = {
    processed: 0,
    failed: 0,
  };

  setInterval(() => {
    console.log(
      `📊 Metrics: processed=${metrics.processed} failed=${metrics.failed}`,
    );
  }, 30000);

  // dead letter exchange
  await channel.assertExchange("order.dlx", "fanout", { durable: true });

  // fila de falhas
  await channel.assertQueue("order.failed", { durable: true });

  // bind da fila de falha
  await channel.bindQueue("order.failed", "order.dlx", "");

  // fila principal
  await channel.assertQueue("order.created", {
    durable: true,
    arguments: {
      "x-dead-letter-exchange": "order.dlx",
      "x-dead-letter-routing-key": "order.failed",
    },
  });

  // limite de processamento simultâneo
  channel.prefetch(5);

  channel.consume(
    "order.created",
    async (msg) => {
      if (!msg) return;

      const order = JSON.parse(msg.content.toString());
      const start = Date.now();

      try {
        await processOrder(order);

        metrics.processed++;

        // publica evento
        channel.publish(
          "order.events",
          "",
          Buffer.from(
            JSON.stringify({
              type: "order_processed",
              orderId: order.id,
            }),
          ),
        );

        channel.ack(msg);

        console.log(
          JSON.stringify({
            event: "order_processed",
            orderId: order.id,
            duration: Date.now() - start,
            processed: metrics.processed,
          }),
        );
      } catch (error) {
        metrics.failed++;

        console.log(
          JSON.stringify({
            event: "order_failed",
            orderId: order.id,
            error: error.message,
            failed: metrics.failed,
          }),
        );

        channel.nack(msg, false, false);
      }
    },
    { noAck: false },
  );
}

module.exports = { consumeOrder };
