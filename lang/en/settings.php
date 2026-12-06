<?php

return [
    'title'              => 'Settings',
    'profiles'           => 'Profiles',
    'profiles_desc'      => 'Manage profiles, colors and treatment periods.',
    'import'             => 'Import',
    'import_desc'        => 'Restore data from an encrypted .alys file.',
    'key_transfer'       => 'Key transfer',
    'key_transfer_desc'  => 'Transfer keys to a new device via QR code.',
    'notifications'      => 'Notifications',
    'notifications_desc' => 'Enable permissions and reschedule all treatment reminders.',
    'diag_notifications' => 'Notifications diagnostics',

    // Language selector
    'language'    => 'Language',
    'language_fr' => 'Français',
    'language_en' => 'English',

    // Haptic feedback
    'haptics'         => 'Vibrations',
    'haptics_desc'    => 'Light haptic feedback on key interactions. Requires "Haptic feedback" enabled in Android settings.',
    'haptics_on'      => 'On',
    'haptics_off'     => 'Off',
    'haptics_test'    => 'Test vibration',

    // Toasts (moved from Settings.php)
    'toast_already_granted' => 'Permission already granted — reminders rescheduled.',
    'toast_granted'         => 'Permission granted — reminders enabled.',
    'toast_denied'          => 'Status: :status. Enable notifications in the Android Settings.',

    // Attributions (icons)
    'attributions'         => 'Credits',
    'attributions_medical' => 'Medical icons',
    'attributions_emoji'   => 'Emoji icons',
    'attributions_emoji_owner' => 'Twitter, Inc. and other contributors',
    'vendor_help_title' => 'Get reminders on time',
    'vendor_help_intro' => 'On this phone, the system blocks reminders while Alys is closed: they only show up when you open the app. Two settings to change once:',
    'vendor_help_autostart' => 'Turn on “Autostart” for Alys.',
    'vendor_help_battery' => 'In Alys’s battery saver, choose “No restrictions”.',
    'vendor_help_open' => 'Open setting',
    'vendor_help_done' => 'Done',
];
