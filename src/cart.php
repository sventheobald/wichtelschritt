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

    // Aus den Empfehlungen im Warenkorb geht es zurück in den Warenkorb, sonst zur Produktseite.
    // Nur dieser eine feste Wert ist erlaubt, damit niemand auf fremde Seiten umleiten kann.
    if (($post['zurueck'] ?? '') === 'warenkorb') {
        return [303, ['Location' => '/warenkorb'], ''];
    }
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
            'product_id' => $v['product_id'],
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
    $warenkorb = cart_summary();
    $imKorb = array_unique(array_column($warenkorb['positionen'], 'product_id'));

    // Empfehlungen: echte Kaufdaten, wenn es sie gibt. Sonst ehrlich „Passt dazu“ statt
    // „Kunden kauften auch“, denn ohne Bestellungen wäre die zweite Überschrift falsch.
    if (!$imKorb) {
        $titel = 'Aktuelle Angebote';
        $empfehlungen = offers(4);
    } elseif ($empfehlungen = also_bought($imKorb, 4)) {
        $titel = 'Kunden kauften auch';
    } else {
        $titel = 'Passt dazu';
        $empfehlungen = accessories($imKorb, 4);
    }
    return render('cart', $warenkorb + ['empfehlungen' => $empfehlungen, 'empfehlungen_titel' => $titel]);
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