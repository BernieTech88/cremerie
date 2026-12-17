<?php

namespace App\Controllers;

use App\Models\Review;
use App\Models\Favorite;
use App\Models\Shop;
use App\Providers\Coordinates;
use App\Models\City;
use App\Providers\View;
use App\Providers\Validator;
use App\Models\User;

/**
 * Contrôleur responsable des requêtes API
 * (AJAX, Favoris, Avis et Recherche).
 */
class ApiController
{

        /**
     * Vérifie la disponibilité d’un courriel à l’inscription.
     */
    public function checkEmail(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $email = is_string($data['email'] ?? null)
            ? trim($data['email'])
            : '';

        if (
            $email === ''
            || strlen($email) > 255
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            http_response_code(422);

            echo json_encode([
                'error' => 'Veuillez saisir un courriel valide.'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $user = new User();
        $available = !$user->unique('email', $email);

        echo json_encode([
            'available' => $available,
            'message' => $available
                ? 'Ce courriel est disponible.'
                : 'Ce courriel est déjà utilisé.'
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
    /**
     * Recherche des crèmeries (AJAX).
     * Version du collègue (sprint-2-tests).
     */
    public function searchShops(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $search = is_string($data['search'] ?? null)
            ? trim($data['search'])
            : '';

        $provinceId = filter_var(
            $data['province_id'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        ) ?: 0;

        $cityId = filter_var(
            $data['city_id'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        ) ?: 0;

        $sortInput = $data['sort'] ?? 'asc';
        $sort = in_array($sortInput, ['asc', 'desc', 'proximity'], true)
            ? $sortInput : 'asc';
        $position = Coordinates::fromRequest($data);
        if ($sort === 'proximity' && $position === null) {
            http_response_code(422);
            echo json_encode(['error' => 'Veuillez autoriser une position valide pour le tri par proximité.'], JSON_UNESCAPED_UNICODE);
            return;
        }
        header('Cache-Control: no-store');

        $shop = new Shop();
        $shops = $shop->search($search, $provinceId, $cityId, $sort, $position[0] ?? null, $position[1] ?? null);

        echo json_encode(
            ['shops' => $shops],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }

    /**
     * Récupère les villes d'une province (AJAX).
     * Version du collègue (sprint-2-tests).
     */
    public function citiesByProvince(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $provinceId = filter_var(
            $data['province_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($provinceId === false || $provinceId === null) {
            http_response_code(400);

            echo json_encode([
                'error' => 'Veuillez sélectionner une province valide.'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $city = new City();

        echo json_encode(
            ['cities' => $city->getByProvince($provinceId)],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }

    /**
     * Ajoute un avis pour une crèmerie.
     * Version de ta branche (feature/client).
     */
        public function addReview(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (
            !isset($_SESSION['user_id'])
            || ($_SESSION['role'] ?? null) !== 'client'
        ) {
            http_response_code(403);
            echo json_encode([
                'error' => 'Veuillez vous connecter avec un compte client.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $shopId = filter_var(
            $data['shop_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $rating = filter_var(
            $data['rating'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 5]]
        );

        $comment = is_string($data['comment'] ?? null)
            ? trim($data['comment'])
            : '';

        if (!$shopId || !(new Shop())->selectId($shopId)) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Crèmerie introuvable.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        if (!$rating) {
            http_response_code(422);
            echo json_encode([
                'error' => 'Veuillez choisir une note entre 1 et 5.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $review = new Review();
        $userId = (int) $_SESSION['user_id'];

        if ($review->hasByUser($userId, $shopId)) {
            http_response_code(409);
            echo json_encode([
                'error' => 'Vous avez déjà publié un avis pour cette crèmerie.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $review->insert([
                'user_id' => $userId,
                'shop_id' => $shopId,
                'rating' => $rating,
                'comment' => $comment
            ]);
        } catch (\PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            echo json_encode([
                'error' => 'Vous avez déjà publié un avis pour cette crèmerie.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $reviews = $review->getByShop($shopId);
        $total = array_sum(array_column($reviews, 'rating'));

        echo json_encode([
            'message' => 'Votre avis a été ajouté.',
            'reviews' => $reviews,
            'averageRating' => $total / count($reviews)
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Ajoute une crèmerie aux favoris du client connecté.
     * Version de ta branche (feature/client).
     */
    public function ajoutFavoris(array $data)
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $shopId = filter_var(
            $data['shop_id'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1
                ]
            ]
        );

        if ($shopId === false) {
            return View::redirect('shops');
        }

        $favorite = new Favorite();

        // Vérifie si le favori existe déjà.
        if (
            $favorite->isFavorite(
                $_SESSION['user_id'],
                $shopId
            )
        ) {
            return View::redirect(
                'shops/show?id=' . $shopId
            );
        }

        // Ajoute la crèmerie aux favoris.
        $favorite->insert([
            'user_id' => $_SESSION['user_id'],
            'shop_id' => $shopId
        ]);

        return View::redirect(
            'shops/show?id=' . $shopId
        );
    }

    /**
     * Supprime une crèmerie des favoris du client connecté.
     * Version de ta branche (feature/client).
     */
    public function supprimerFavoris(array $data)
    {
        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $shopId = filter_var(
            $data['shop_id'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1
                ]
            ]
        );

        if ($shopId === false) {
            return View::redirect('shops');
        }

        $favorite = new Favorite();

        $favorite->remove(
            $_SESSION['user_id'],
            $shopId
        );

        return View::redirect(
            'shops/show?id=' . $shopId
        );
    }
        public function toggleFavorite(array $data = []): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'error' => 'Veuillez vous connecter.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $shopId = filter_var(
            $data['shop_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$shopId || !(new Shop())->selectId($shopId)) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Crèmerie introuvable.'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $favorite = new Favorite();
        $isFavorite = $favorite->isFavorite($userId, $shopId);

        if ($isFavorite) {
            $favorite->remove($userId, $shopId);
        } else {
            $favorite->insert([
                'user_id' => $userId,
                'shop_id' => $shopId
            ]);
        }

        echo json_encode([
            'isFavorite' => !$isFavorite,
            'message' => $isFavorite
                ? 'Crèmerie retirée des favoris.'
                : 'Crèmerie ajoutée aux favoris.'
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}
