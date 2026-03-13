const {
  updateOrderStatus,
  getOrderById,
} = require("../repositories/orders.repository");

async function sendEmail(order) {
  console.log("📧 EMAIL: Pedido falhou definitivamente:", order.id);
}

async function processOrder(order) {
  let attempts = order.attempts || 0;

  while (attempts <= 1) {
    try {
      const existingOrder = await getOrderById(order.id);

      if (!existingOrder) {
        throw new Error("Pedido não encontrado");
      }

      // idempotência
      if (existingOrder.status === "finished") {
        console.log("Pedido já processado:", order.id);
        return;
      }

      console.log(
        JSON.stringify({
          event: "order_processing",
          orderId: order.id,
          timestamp: new Date().toISOString(),
        }),
      );

      await new Promise((r) => setTimeout(r, 2000));

      //if (Math.random() < 0.1) {
      //  throw new Error("Falha no pagamento");
      //}

      await updateOrderStatus(order.id, "finished");

      console.log("Pedido aprovado:", order.id);

      return;
    } catch (err) {
      attempts++;

      if (attempts > 1) {
        await updateOrderStatus(order.id, "failed");
        await sendEmail(order);
        throw err;
      }

      console.log("Retrying...");
    }
  }
}

module.exports = { processOrder };
