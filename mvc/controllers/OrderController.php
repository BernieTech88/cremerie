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
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $role = $_SESSION['role'] ?? '';

        if (!in_array($role, ['owner', 'admin'], true)) {
            http_response_code(403);
            echo 'Accès réservé aux propriétaires et administrateurs.';
            return;
        }

        if (empty($_SESSION['order_status_csrf_token'])) {
            $_SESSION['order_status_csrf_token'] =
                bin2hex(random_bytes(32));
        }

        $orderModel = new Order();

        $orders = $role === 'admin'
            ? $orderModel->getAllOrders()
            : $orderModel->getByOwner((int) $_SESSION['user_id']);

        return View::render('orders/owner-orders', [
            'orders' => $orders,
        ]);
    }

/**
 * Met à jour le statut
 * d'une commande.
 */
    public function updateStatus(array $data = [])
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $role = $_SESSION['role'] ?? '';

        if (!in_array($role, ['owner', 'admin'], true)) {
            http_response_code(403);
            echo 'Accès réservé aux propriétaires et administrateurs.';
            return;
        }

        $token = $data['csrf_token'] ?? null;
        $sessionToken = $_SESSION['order_status_csrf_token'] ?? null;

        if (
            !is_string($token)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $token)
        ) {
            http_response_code(403);
            echo 'Session du formulaire invalide. Rechargez la page.';
            return;
        }

        $id = filter_var(
            $data['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $status = $data['status'] ?? null;
        $allowedStatuses = [
            'confirmed',
            'preparing',
            'completed',
            'cancelled',
        ];

        if (
            $id === false
            || $id === null
            || !is_string($status)
            || !in_array($status, $allowedStatuses, true)
        ) {
            http_response_code(422);
            echo 'Identifiant ou statut invalide.';
            return;
        }

        $orderModel = new Order();

        if ($role === 'admin') {
            $authorized = (bool) $orderModel->selectId($id);
        } else {
            $orders = $orderModel->getByOwner(
                (int) $_SESSION['user_id']
            );

            $authorized = false;

            foreach ($orders as $order) {
                if ((int) $order['id'] === $id) {
                    $authorized = true;
                    break;
                }
            }
        }

        if (!$authorized) {
            http_response_code(403);
            echo 'Commande inaccessible.';
            return;
        }

        $orderModel->update(['status' => $status], $id);

        return View::redirect('owner/orders');
    }

}