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


/**
 * Berechnet den Warenkorb mit aktuellen Preisen aus der Datenbank.
 * Wird von der Warenkorb-Seite und vom Check-out genutzt.
 */
function cart_summary(): array
{
    $cart = $_SESSION['cart'] ?? [];
    $positionen = [];
    $summe = 0;

    $varianten = variants_by_ids(array_keys($cart));

    foreach ($varianten as $v) {
        $menge = $cart[$v['id']];
        $gesamt = $menge * $v['price_cents'];
        $positionen[] = [
            'id'     => $v['id'],
            'stock'  => $v['stock'],
            'name'   => $v['name'],
            'slug'   => $v['slug'],
            'size'   => $v['size'],
            'price'  => $v['price_cents'],
            'alt'    => $v['old_price_cents'],
            'bild'   => $v['image_path'],
            'menge'  => $menge,
            'gesamt' => $gesamt,
        ];
        $summe += $gesamt;
    }

    if ($summe === 0 || $summe >= config('free_shipping_from_cents')) {
        $versand = 0;
    } else {
        $versand = config('shipping_cents');
    }

    // Wie viel fehlt noch bis zum kostenlosen Versand? (für den Fortschrittsbalken)
    $grenze = config('free_shipping_from_cents');
    $fehlt = $summe > 0 ? max(0, $grenze - $summe) : $grenze;

    return ['positionen' => $positionen, 'summe' => $summe, 'versand' => $versand,
            'fehlt' => $fehlt, 'grenze' => $grenze];
}

function cart_show(array $query, array $post): string
{
    return render('cart', cart_summary());
}


function cart_update(array $query, array $post): array
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }

    $variantId = (int) ($post['variant_id'] ?? 0);
    $menge = max(0, (int) ($post['menge'] ?? 0));
    $cart = $_SESSION['cart'] ?? [];

    $variant = variant_by_id($variantId);

    if ($menge === 0 || $variant === null) {
        unset($cart[$variantId]);
    } else {
        $cart[$variantId] = min($menge, $variant['stock']);
    }

    $_SESSION['cart'] = $cart;
    return [303, ['Location' => '/warenkorb'], ''];
}