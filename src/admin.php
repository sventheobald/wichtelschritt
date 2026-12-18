<?php
/** Admin-Bereich (UC11, UC12): Bestellungen und Bestand verwalten. */

function admin_orders(array $query, array $post): array|string
{
    $kein_zugriff = require_admin();
    if ($kein_zugriff !== null) {
        return $kein_zugriff;
    }
    return render('admin_orders', ['orders' => all_orders()]);
}

function admin_ship(array $query, array $post, string $id): array
{
    $kein_zugriff = require_admin();
    if ($kein_zugriff !== null) {
        return $kein_zugriff;
    }
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    mark_order_shipped((int) $id);
    return [303, ['Location' => '/admin'], ''];
}

function admin_paid(array $query, array $post, string $id): array
{
    $kein_zugriff = require_admin();
    if ($kein_zugriff !== null) {
        return $kein_zugriff;
    }
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    mark_payment_received((int) $id);
    return [303, ['Location' => '/admin'], ''];
}

function admin_stock(array $query, array $post): array|string
{
    $kein_zugriff = require_admin();
    if ($kein_zugriff !== null) {
        return $kein_zugriff;
    }
    return render('admin_stock', ['variants' => all_variants()]);
}

function admin_stock_update(array $query, array $post): array
{
    $kein_zugriff = require_admin();
    if ($kein_zugriff !== null) {
        return $kein_zugriff;
    }
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $variantId = (int) ($post['variant_id'] ?? 0);
    $stock = (int) ($post['stock'] ?? 0);
    if ($stock < 0 || $stock > 999) {
        return [400, [], 'Bestand muss zwischen 0 und 999 liegen'];
    }
    set_stock($variantId, $stock);
    return [303, ['Location' => '/admin/bestand'], ''];
}