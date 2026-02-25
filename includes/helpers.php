<?php
function dlm_aei_insert_download($row, $cat_padre_id = 0)
{
    $nombre = trim($row[1]);
    $url = trim($row[2]);

    // 1. Crear el post dlm_download
    $post_id = wp_insert_post([
        'post_title' => $nombre,
        'post_type' => 'dlm_download',
        'post_status' => 'publish'
    ]);

    if (is_wp_error($post_id) || !$post_id)
        return;

    // Marcar como "Redirigir al archivo" para que DLM no intente servir un archivo local
    update_post_meta($post_id, '_redirect_only', 'yes');

    // 2. Crear el post dlm_download_version (hijo del download)
    $version_id = wp_insert_post([
        'post_title' => 'Download #' . $post_id . ' File Version',
        'post_type' => 'dlm_download_version',
        'post_status' => 'publish',
        'post_parent' => $post_id,
    ]);

    if (!is_wp_error($version_id) && $version_id) {
        // Meta _files: URL codificada en JSON como array (formato DLM)
        update_post_meta($version_id, '_files', json_encode([$url], JSON_UNESCAPED_UNICODE));
        update_post_meta($version_id, '_version', '1.0');
        update_post_meta($version_id, '_filesize', '-1');
        update_post_meta($version_id, '_md5', '');
        update_post_meta($version_id, '_sha1', '');
        update_post_meta($version_id, '_sha256', '');
        update_post_meta($version_id, '_crc32', '');
    }

    // 3. Asignar categorías (Dropdown → Col3 → Col4)
    $abuelo = intval($cat_padre_id);
    $padre = dlm_aei_get_term(trim($row[3]), $abuelo);
    $hijo = dlm_aei_get_term(trim($row[4]), $padre);

    wp_set_object_terms($post_id, [$hijo], 'dlm_download_category');
}

function dlm_aei_get_term($name, $parent = 0)
{
    $name = trim($name);
    if (!$name)
        return 0;

    // Buscar término existente por nombre y parent (más robusto que term_exists)
    $terms = get_terms([
        'taxonomy' => 'dlm_download_category',
        'name' => $name,
        'parent' => $parent,
        'hide_empty' => false,
        'number' => 1,
    ]);

    if (!empty($terms) && !is_wp_error($terms)) {
        return $terms[0]->term_id;
    }

    $new = wp_insert_term($name, 'dlm_download_category', ['parent' => $parent]);
    return is_wp_error($new) ? 0 : $new['term_id'];
}