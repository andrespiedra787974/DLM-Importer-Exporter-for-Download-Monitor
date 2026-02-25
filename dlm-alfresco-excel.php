<?php
/**
 * Plugin Name:       DLM Importer/Exporter for Download Monitor
 * Plugin URI:        https://github.com/andrespiedra787974/dlm-alfresco-excel
 * Description:       Importación masiva de enlaces desde archivos Excel y exportación de descargas para Download Monitor.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Andres Piedra
 * Author URI:        https://github.com/andrespiedra787974
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dlm-alfresco-excel
 */

if (!defined('ABSPATH'))
    exit;

define('DLM_AEI_VERSION', '1.1.0');
define('DLM_AEI_PATH', plugin_dir_path(__FILE__));
define('DLM_AEI_URL', plugin_dir_url(__FILE__));

require_once DLM_AEI_PATH . 'vendor/autoload.php';

require_once DLM_AEI_PATH . 'includes/helpers.php';
require_once DLM_AEI_PATH . 'includes/logger.php';

require_once DLM_AEI_PATH . 'admin/main-page.php';
require_once DLM_AEI_PATH . 'admin/import-page.php';
require_once DLM_AEI_PATH . 'admin/validate.php';
require_once DLM_AEI_PATH . 'admin/batch-import.php';
require_once DLM_AEI_PATH . 'admin/export.php';

require_once DLM_AEI_PATH . 'includes/dlm-compat.php';

add_action('admin_menu', function () {
    $url = DLM_AEI_URL . 'assets/images/LOGOS';
    
    add_menu_page(
        'DLM Importar/Exportar',
        'DLM Importar/Exportar',
        'manage_options',
        'dlm-alfresco-excel',
        'dlm_aei_main_page',
        esc_url($url . '/GENERAL/BLANCO.svg')
    );

    add_submenu_page(
        'dlm-alfresco-excel',
        'DLM Importar/Exportar',
        '<img src="' . esc_url($url . '/GENERAL/BLANCO.svg') . '" style="height:16px;margin-right:8px;vertical-align:middle;"> DLM Importar/Exportar',
        'manage_options',
        'dlm-alfresco-excel',
        'dlm_aei_main_page'
    );

    add_submenu_page(
        'dlm-alfresco-excel',
        'Importar',
        '<img src="' . esc_url($url . '/CARGA/BLANCO.svg') . '" style="height:16px;margin-right:8px;vertical-align:middle;"> Importar',
        'manage_options',
        'dlm-alfresco-import',
        'dlm_aei_import_page'
    );

    add_submenu_page(
        'dlm-alfresco-excel',
        'Exportar',
        '<img src="' . esc_url($url . '/DESCARGA/BLANCO.svg') . '" style="height:16px;margin-right:8px;vertical-align:middle;"> Exportar',
        'manage_options',
        'dlm-alfresco-export',
        'dlm_aei_export_page'
    );
});

add_action('admin_enqueue_scripts', function ($hook) {
    // Solo cargar en las páginas del plugin
    if (strpos($hook, 'dlm-alfresco') === false)
        return;

    wp_enqueue_style(
        'dlm-aei-admin-style',
        DLM_AEI_URL . 'assets/admin.css',
        [],
        DLM_AEI_VERSION
    );

    wp_enqueue_script(
        'dlm-aei-admin',
        DLM_AEI_URL . 'assets/admin.js',
        ['jquery'],
        DLM_AEI_VERSION,
        true
    );
});