<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Providers\View;

/**
 * Contrôleur responsable
 * de la gestion des commandes.
 */
class OrderController
{
    /**
     * Affiche la page checkout.
     */
  public function checkout(array $data = [])
{
    $productId = $data['product_id'] ?? null;

    if (!$productId) {
        return View::redirect('shops');
    }

    $product = new Product();

    return View::render(
        'orders/checkout',
        [
            'product' => $product->selectId($productId)
        ]
    );
}



    /**
     * Enregistre une commande.
     */
    public function store(array $data = [])
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $productId = $data['product_id'] ?? null;
        $quantity = (int)($data['quantity'] ?? 1);

        $productModel = new Product();

        $product = $productModel->selectId($productId);

        if (!$product) {
            return View::redirect('shops');
        }

        $unitPrice = $product['price'];
        $subtotal = $unitPrice * $quantity;

        $orderModel = new Order();

        $orderId = $orderModel->insert([
            'user_id' => $_SESSION['user_id'],
            'order_number' => 'CMD-' . time(),
            'status' => 'pending'
        ]);

        $orderItemModel = new OrderItem();

        $orderItemModel->insert([
            'order_id' => $orderId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $subtotal
        ]);

        return View::redirect(
            'order/success'
        );
    }

    /**
     * Confirmation de commande.
     */
    public function success()
    {
        return View::render(
            'orders/success'
        );
    }

    /**
     * Détail d'une commande.
     */
    public function show(array $data = [])
    {
        return View::render(
            'orders/show'
        );
    }


    public function ownerOrders()
{
    $order = new Order();

    return View::render(
        'orders/owner-orders',
        [
            'orders' => $order->getAllOrders()
        ]
    );
}

/**
 * Met à jour le statut
 * d'une commande.
 */
public function updateStatus(array $data = [])
{
    $id = $data['id'] ?? null;
    $status = $data['status'] ?? null;

    if (!$id || !$status) {
        return View::redirect(
            'owner/orders'
        );
    }

    $order = new Order();

    $order->update(
        [
            'status' => $status
        ],
        $id
    );

    return View::redirect(
        'owner/orders'
    );
}


}