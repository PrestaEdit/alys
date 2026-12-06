<?php

return [
    'title'              => 'Paramètres',
    'profiles'           => 'Profils',
    'profiles_desc'      => 'Gérer les profils, les couleurs et les périodes de traitement.',
    'import'             => 'Importer',
    'import_desc'        => 'Restaurer les données depuis un fichier .alys chiffré.',
    'key_transfer'       => 'Transfert de clés',
    'key_transfer_desc'  => 'Transférer les clés vers un nouvel appareil via QR code.',
    'notifications'      => 'Notifications',
    'notifications_desc' => 'Activer les autorisations et replanifier tous les rappels de traitements.',
    'diag_notifications' => 'Diagnostic notifications',

    // Sélecteur de langue
    'language'    => 'Langue',
    'language_fr' => 'Français',
    'language_en' => 'English',

    // Retour haptique
    'haptics'         => 'Vibrations',
    'haptics_desc'    => 'Léger retour tactile lors des interactions clés. Nécessite « Retour haptique » activé dans les paramètres Android.',
    'haptics_on'      => 'Activé',
    'haptics_off'     => 'Désactivé',
    'haptics_test'    => 'Tester la vibration',

    // Toasts (déplacés depuis Settings.php)
    'toast_already_granted' => 'Autorisation déjà accordée — rappels replanifiés.',
    'toast_granted'         => 'Autorisation accordée — rappels activés.',
    'toast_denied'          => 'Statut : :status. Autorisez les notifications dans les Paramètres Android.',

    // Attributions (icônes)
    'attributions'         => 'Crédits',
    'attributions_medical' => 'Icônes médicales',
    'attributions_emoji'   => 'Icônes emoji',
    'attributions_emoji_owner' => 'Twitter, Inc. et autres contributeurs',
    'vendor_help_title' => 'Pour recevoir les rappels à l\'heure',
    'vendor_help_intro' => 'Sur ce téléphone, le système bloque les rappels quand Alys est fermée : ils n\'arrivent qu\'à l\'ouverture de l\'app. Deux réglages à faire une seule fois :',
    'vendor_help_autostart' => 'Activer « Démarrage automatique » pour Alys.',
    'vendor_help_battery' => 'Dans l\'économiseur de batterie d\'Alys, choisir « Pas de restriction ».',
    'vendor_help_open' => 'Ouvrir le réglage',
    'vendor_help_done' => 'C\'est fait',
];
