const amqp = require("amqplib");

async function connectRabbit() {
  const connection = await amqp.connect("amqp://guest:guest@rabbitmq:5672");

  const channel = await connection.createChannel();

  return { connection, channel };
}

module.exports = { connectRabbit };
