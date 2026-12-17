<?php
/** Warenkorb (UC06): liegt in der Session als [variant_id => menge]. */

function cart_add(array $query, array $post): array
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }

    $variantId = (int) ($post['variant_id'] ?? 0);
    $menge = max(1, (int) ($post['menge'] ?? 1));

    $variant = variant_by_id($variantId) ?? throw new NotFound();

    $cart = $_SESSION['cart'] ?? [];
    if ($variant['stock'] === 0) {
        unset($cart[$variantId]);
    } else {
        $cart[$variantId] = min(($cart[$variantId] ?? 0) + $menge, $variant['stock']);
    }
    $_SESSION['cart'] = $cart;

    $ziel = '/produkt/' . $variant['slug'] . '?groesse=' . rawurlencode($variant['size']);
    return [303, ['Location' => $ziel], ''];
}