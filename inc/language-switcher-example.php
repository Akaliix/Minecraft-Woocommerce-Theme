<?php
/**
 * Language Switcher Example
 * Add this code to your theme if you want a simple language switcher
 * 
 * Note: This is basic functionality. For production sites, use
 * proper multilingual plugins like WPML or Polylang
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Simple Language Switcher Widget
 * Shows available languages based on .po files in /languages directory
 */
function minecraft_theme_language_switcher() {
    $current_locale = get_locale();
    $languages_dir = get_template_directory() . '/languages';
    
    // Get available language files
    $available_languages = array();
    if (is_dir($languages_dir)) {
        $files = glob($languages_dir . '/*.po');
        foreach ($files as $file) {
            $locale = basename($file, '.po');
            if ($locale !== 'minecraft-theme') { // Skip .pot file
                $available_languages[] = $locale;
            }
        }
    }
    
    // Always include English
    if (!in_array('en_US', $available_languages)) {
        $available_languages[] = 'en_US';
    }
    
    if (count($available_languages) > 1) {
        echo '<div class="language-switcher">';
        echo '<label>' . esc_html__('Language:', 'minecraft-theme') . '</label>';
        echo '<select onchange="minecraft_change_language(this.value)">';
        
        foreach ($available_languages as $locale) {
            $language_name = minecraft_theme_get_language_name($locale);
            $selected = ($locale === $current_locale) ? 'selected' : '';
            echo '<option value="' . esc_attr($locale) . '" ' . $selected . '>';
            echo esc_html($language_name);
            echo '</option>';
        }
        
        echo '</select>';
        echo '</div>';
        
        // Add JavaScript for language switching
        ?>
        <script>
        function minecraft_change_language(locale) {
            // Simple approach: reload page with locale parameter
            // Note: This requires additional backend handling
            var url = new URL(window.location);
            url.searchParams.set('lang', locale);
            window.location = url.toString();
        }
        </script>
        <style>
        .language-switcher {
            margin: 10px 0;
            padding: 10px;
            background: rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        .language-switcher label {
            margin-right: 10px;
            font-weight: bold;
        }
        .language-switcher select {
            padding: 5px;
            border-radius: 3px;
            border: 1px solid #ccc;
        }
        </style>
        <?php
    }
}

/**
 * Get human-readable language name from locale code
 */
function minecraft_theme_get_language_name($locale) {
    $language_names = array(
        'en_US' => 'English',
        'tr_TR' => 'Türkçe',
        'es_ES' => 'Español',
        'de_DE' => 'Deutsch',
        'pl_PL' => 'Polski',
        'fr_FR' => 'Français',
        'it_IT' => 'Italiano',
        'pt_BR' => 'Português (Brasil)',
        'ru_RU' => 'Русский',
        'ja' => '日本語',
        'ko_KR' => '한국어',
        'zh_CN' => '中文 (简体)',
        'ar' => 'العربية'
    );
    
    return isset($language_names[$locale]) ? $language_names[$locale] : $locale;
}

/**
 * Handle simple language switching via URL parameter
 * Note: This is a basic implementation. Use proper multilingual plugins for production.
 */
function minecraft_theme_handle_language_switch() {
    if (isset($_GET['lang']) && !is_admin()) {
        $requested_locale = sanitize_text_field($_GET['lang']);
        
        // Validate locale format
        if (preg_match('/^[a-z]{2}(_[A-Z]{2})?$/', $requested_locale)) {
            // Check if translation file exists
            $po_file = get_template_directory() . '/languages/' . $requested_locale . '.po';
            
            if (file_exists($po_file) || $requested_locale === 'en_US') {
                // Store preference in session/cookie
                setcookie('minecraft_theme_locale', $requested_locale, time() + (86400 * 30), '/');
                
                // Force locale for this request
                add_filter('locale', function($locale) use ($requested_locale) {
                    return $requested_locale;
                });
                
                // Redirect to clean URL
                $clean_url = remove_query_arg('lang');
                wp_redirect($clean_url);
                exit;
            }
        }
    }
}

/**
 * Apply stored language preference
 */
function minecraft_theme_apply_language_preference() {
    if (!is_admin() && isset($_COOKIE['minecraft_theme_locale'])) {
        $stored_locale = sanitize_text_field($_COOKIE['minecraft_theme_locale']);
        
        // Validate and apply stored locale
        if (preg_match('/^[a-z]{2}(_[A-Z]{2})?$/', $stored_locale)) {
            add_filter('locale', function($locale) use ($stored_locale) {
                return $stored_locale;
            });
        }
    }
}

// Hook the functions
add_action('init', 'minecraft_theme_handle_language_switch');
add_action('init', 'minecraft_theme_apply_language_preference');

/**
 * Add language switcher to theme
 * You can call this function in your header.php or wherever you want the switcher
 * 
 * Usage: minecraft_theme_language_switcher();
 */
