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
        if (!isset($_SESSION['user_id'])) {
        return View::redirect('login');
    }

    if (($_SESSION['role'] ?? '') !== 'client') {
        http_response_code(403);
        echo 'Veuillez vous connecter avec un compte client.';
        return;
    }

    if (empty($_SESSION['checkout_csrf_token'])) {
        $_SESSION['checkout_csrf_token'] =
            bin2hex(random_bytes(32));
    }
        $productId = filter_var(
        $data['product_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($productId === false || $productId === null) {
        return View::redirect('shops');
    }

    $productModel = new Product();
    $product = $productModel->selectId($productId);

    if (!$product) {
        http_response_code(404);
        echo 'Produit introuvable.';
        return;
    }

    return View::render('orders/checkout', [
        'product' => $product,
    ]);
}



    /**
     * Enregistre une commande.
     */
       public function store(array $data = [])
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        if (($_SESSION['role'] ?? '') !== 'client') {
            http_response_code(403);
            echo 'Veuillez vous connecter avec un compte client.';
            return;
        }
        $token = $data['csrf_token'] ?? null;
        $sessionToken = $_SESSION['checkout_csrf_token'] ?? null;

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
        $productId = filter_var(
            $data['product_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $quantity = filter_var(
            $data['quantity'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (
            $productId === false
            || $productId === null
            || $quantity === false
            || $quantity === null
        ) {
            http_response_code(422);
            echo 'Veuillez choisir un produit et une quantité entière positive.';
            return;
        }

        try {
            $orderModel = new Order();

            $orderModel->createForProduct(
                (int) $_SESSION['user_id'],
                $productId,
                $quantity
            );
        } catch (\InvalidArgumentException $exception) {
            http_response_code(404);
            echo 'Produit introuvable.';
            return;
        } catch (\Throwable $exception) {
            error_log((string) $exception);

            http_response_code(500);
            echo 'La commande n’a pas pu être enregistrée. Veuillez réessayer.';
            return;
        }

        return View::redirect('order/success');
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