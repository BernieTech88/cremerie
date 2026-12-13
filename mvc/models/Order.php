<?php

namespace App\Models;

/**
 * Modèle représentant
 * les commandes.
 */
class Order extends CRUD
{
    /**
     * Nom de la table.
     */
    protected $table = 'orders';

    /**
     * Clé primaire.
     */
    protected $primaryKey = 'id';

    /**
     * Champs autorisés.
     */
    protected $fillable = [
        'user_id',
        'order_number',
        'status'
    ];



/**
 * Retourne les commandes
 * d'un utilisateur.
 */

public function getByUser(int $userId): array
{
    $sql = "
        SELECT *
        FROM orders
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ";

    $stmt = $this->prepare($sql);

    $stmt->execute([
        'user_id' => $userId
    ]);

    return $stmt->fetchAll();
}

/**
 * Retourne toutes les commandes.
 */
public function getAllOrders(): array
{
    $sql = "
        SELECT *
        FROM orders
        ORDER BY created_at DESC
    ";

    $stmt = $this->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

    /**
     * Retourne une commande par son ID
     * en vérifiant qu'elle appartient à l'utilisateur.
     * Retourne null si introuvable ou non autorisée .
     */
    public function findByIdAndUser(int $orderId, int $userId): ?array
    {
        $sql = "
            SELECT *
            FROM orders
            WHERE id = :order_id
              AND user_id = :user_id
            LIMIT 1
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'order_id' => $orderId,
            'user_id'  => $userId
        ]);

        $order = $stmt->fetch();

        return $order ?: null;
    }

       /**
     * Retourne les articles d'une commande,
     * avec le nom du produit récupéré via JOIN.
     */
    public function getItems(int $orderId): array
    {
        $sql = "
            SELECT
                order_items.order_id,
                order_items.product_id,
                order_items.quantity,
                order_items.unit_price,
                order_items.subtotal,
                products.name AS product_name
            FROM order_items
            INNER JOIN products
                ON products.id = order_items.product_id
            WHERE order_items.order_id = :order_id
            ORDER BY order_items.product_id ASC
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'order_id' => $orderId
        ]);

        return $stmt->fetchAll();
    }
        /**
     * Commandes contenant uniquement les produits du propriétaire.
     */
    public function getByOwner(int $ownerId): array
    {
        $sql = "
            SELECT o.*
            FROM orders o
            WHERE EXISTS (
                SELECT 1
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                JOIN shops s ON s.id = p.shop_id
                WHERE oi.order_id = o.id
                  AND s.owner_id = :owner_id
            )
            AND NOT EXISTS (
                SELECT 1
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                JOIN shops s ON s.id = p.shop_id
                WHERE oi.order_id = o.id
                  AND s.owner_id <> :other_owner_id
            )
            ORDER BY o.created_at DESC, o.id DESC
        ";

        $statement = $this->prepare($sql);
        $statement->execute([
            'owner_id' => $ownerId,
            'other_owner_id' => $ownerId,
        ]);

        return $statement->fetchAll();
    }
        /**
     * Enregistre une commande et son article dans une transaction.
     */
    public function createForProduct(
        int $userId,
        int $productId,
        int $quantity
    ): int {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantité invalide.');
        }

        $this->beginTransaction();

        try {
            $statement = $this->prepare(
                'SELECT id FROM products WHERE id = :id FOR UPDATE'
            );
            $statement->execute(['id' => $productId]);

            if (!$statement->fetch()) {
                throw new \InvalidArgumentException('Produit introuvable.');
            }

            $orderId = $this->insert([
                'user_id' => $userId,
                'order_number' => 'CMD-' . bin2hex(random_bytes(12)),
                'status' => 'pending',
            ]);

            if ($orderId === false) {
                throw new \RuntimeException(
                    'Impossible de créer la commande.'
                );
            }

            $statement = $this->prepare(
                'INSERT INTO order_items (
                    order_id, product_id, quantity, unit_price, subtotal
                )
                SELECT
                    :order_id, id, :quantity, price, price * :subtotal_quantity
                FROM products
                WHERE id = :product_id'
            );

            $statement->execute([
                'order_id' => $orderId,
                'quantity' => $quantity,
                'subtotal_quantity' => $quantity,
                'product_id' => $productId,
            ]);

            if ($statement->rowCount() !== 1) {
                throw new \RuntimeException(
                    'Impossible de créer la ligne de commande.'
                );
            }

            $this->commit();

            return (int) $orderId;
        } catch (\Throwable $exception) {
            if ($this->inTransaction()) {
                $this->rollBack();
            }

            throw $exception;
        }
    }
}
