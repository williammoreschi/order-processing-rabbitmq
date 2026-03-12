<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Services\OrderService;
use App\Models\OrdersModel;

class Orders extends ResourceController
{
    public function create()
    {

        $data = $this->request->getJSON(true);
        $service = new OrderService();

        $order = $service->createOrder($data);

        return $this->respond([
            'message' => 'Order created',
            'order' => $order
        ]);
    }

    public function list()
    {
        $model = new OrdersModel();

        $orders = $model->findAll();

        return $this->respond($orders);
    }

    public function get($id)
    {
        $model = new OrdersModel();

        $orders = $model->find($id);

        return $this->respond($orders);
    }
}