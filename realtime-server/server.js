const amqp = require("amqplib");
const { Server } = require("socket.io");

const io = new Server(3001, {
  cors: { origin: "*" },
});

console.log("🚀 Realtime server started");

io.on("connection", (socket) => {
  console.log("Client connected", socket.id);
});

async function start() {
  const conn = await amqp.connect("amqp://rabbitmq");
  const channel = await conn.createChannel();

  await channel.assertExchange("order.events", "fanout", { durable: true });

  const q = await channel.assertQueue("", { exclusive: true });

  await channel.bindQueue(q.queue, "order.events", "");

  channel.consume(q.queue, (msg) => {
    const event = JSON.parse(msg.content.toString());

    console.log("📡 Event received:", event);

    io.emit(event.type, event);

    channel.ack(msg);
  });
}

start();
