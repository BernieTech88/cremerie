<?php

namespace App\Controllers;

use App\Models\Order;
use App\Providers\View;

/**
 * Contrôleur responsable
 * de la gestion du compte client.
 */
class AccountController
{
    public function index()
    {
        return View::render(
            'account/index'
        );
    }

    public function edit()
    {
        return View::render(
            'account/edit'
        );
    }

    public function update(array $data = [])
    {
        return View::redirect(
            'account'
        );
    }

    public function orders()
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $order = new Order();

        $orders = $order->getByUser(
            $_SESSION['user_id']
        );

        return View::render(
            'account/orders',
            [
                'orders' => $orders
            ]
        );
    }

    public function orderShow(array $data = [])
    {
        return View::render(
            'account/order-show'
        );
    }
}