<?php
/**
 * In dieser Datei werden Navigationen und Menüs registriert.
 * Um eine Navigation im Backend erstellen zu können, muss diese
 * hier registriert werden.
 *
 * Dokumentation: https://developer.wordpress.org/reference/functions/register_nav_menus/
 */

add_filter('init', function () {
    register_nav_menus([
        'main' => 'Hauptnavigation',
        'legals' => 'Rechtliches',
        // TODO: Menüs hier registrieren.
    ]);
});
