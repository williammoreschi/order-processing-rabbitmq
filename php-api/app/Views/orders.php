<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Order Processing Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>

</head>

<body class="bg-slate-100 min-h-screen">

<header class="bg-slate-800 text-white">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

    <h1 class="text-xl font-semibold">
      📦 Order Processing Dashboard
    </h1>

    <button
      onclick="createOrder()"
      class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded text-white font-medium shadow"
    >
      + Gerar Order
    </button>

  </div>
</header>

<div class="max-w-7xl mx-auto p-6">

  <!-- cards -->
  <div class="grid grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-lg shadow p-5">
      <p class="text-gray-500 text-sm">Total Orders</p>
      <p id="total" class="text-3xl font-bold">0</p>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
      <p class="text-gray-500 text-sm">Processed</p>
      <p id="processed" class="text-3xl font-bold text-green-600">0</p>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
      <p class="text-gray-500 text-sm">Failed</p>
      <p id="failed" class="text-3xl font-bold text-red-600">0</p>
    </div>

  </div>

  <!-- tabela -->
  <div class="bg-white rounded-lg shadow overflow-hidden">

    <table class="w-full text-sm">

      <thead class="bg-slate-700 text-white">
        <tr>
          <th class="text-left p-3">ID</th>
          <th class="text-center p-3">Status</th>
          <th class="text-right p-3">Created</th>
        </tr>
      </thead>

      <tbody id="orders" class="divide-y"></tbody>

    </table>

  </div>

</div>

<script>

async function createOrder() {

  await fetch("http://localhost:8080/orders", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({})
  });

}

async function loadOrders() {

  const res = await fetch('/orders/list');
  const orders = await res.json();

  const tbody = document.getElementById('orders');

  tbody.innerHTML = '';

  let processed = 0;
  let failed = 0;

  orders.forEach(order => {

    if(order.status === "finished") processed++;
    if(order.status === "failed") failed++;

    let statusColor = "bg-yellow-400";

    if(order.status === "finished") statusColor = "bg-green-500";
    if(order.status === "failed") statusColor = "bg-red-500";

    const tr = document.createElement('tr');

    tr.innerHTML = `
      <td class="p-3 font-mono text-xs">${order.id}</td>

      <td class="p-3 text-center">
        <span class="${statusColor} text-white px-2 py-1 rounded text-xs">
          ${order.status}
        </span>
      </td>

      <td class="p-3 text-right">${order.created_at}</td>
    `;

    tbody.appendChild(tr);

  });

  document.getElementById("total").innerText = orders.length;
  document.getElementById("processed").innerText = processed;
  document.getElementById("failed").innerText = failed;

}

const socket = io("http://localhost:3001");

socket.on("connect", () => {
  console.log("Connected to websocket");
});

socket.on("order_processed", () => {
  loadOrders();
});

loadOrders();

</script>

</body>
</html>