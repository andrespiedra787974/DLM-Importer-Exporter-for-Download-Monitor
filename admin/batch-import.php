<?php
add_action('wp_ajax_dlm_aei_import_batch', 'dlm_aei_import_batch');

function dlm_aei_import_batch()
{
    $offset = intval($_POST['offset']);
    $limit = 200;

    $rows = get_transient('dlm_aei_rows');
    $cat_padre_id = get_transient('dlm_aei_cat_padre');
    $total = count($rows);
    $batch = array_slice($rows, $offset, $limit);

    foreach ($batch as $row) {
        dlm_aei_insert_download($row, $cat_padre_id);
    }

    $imported = min($offset + $limit, $total);

    wp_send_json([
        'next' => $offset + $limit,
        'done' => $offset + $limit >= $total,
        'total' => $total,
        'imported' => $imported
    ]);
}