const db = require("../infra/database/index.js");

async function getOrderById(id) {
  const [rows] = await db.query("SELECT id, status FROM orders WHERE id = ?", [
    id,
  ]);

  return rows[0];
}

async function updateOrderStatus(id, status) {
  await db.query(
    "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?",
    [status, id],
  );
}

module.exports = { updateOrderStatus, getOrderById };
