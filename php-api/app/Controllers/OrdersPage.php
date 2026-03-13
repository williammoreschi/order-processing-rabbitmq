<?php

namespace App\Controllers;

use App\Models\OrdersModel;

class OrdersPage extends BaseController
{
    public function index()
    {
        return view('orders');
    }

    public function list()
    {
        $model = new OrdersModel();

        $orders = $model
            ->orderBy('created_at', 'DESC')
            ->findAll(50);

        return $this->response->setJSON($orders);
    }
}