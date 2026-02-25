<?php
use PhpOffice\PhpSpreadsheet\IOFactory;

function dlm_aei_validate_and_preview($file, $cat_padre_id)
{

    $sheet = IOFactory::load($file)->getActiveSheet();
    $rows = $sheet->toArray();

    $valid = [];

    // Obtener el nombre de la categoría padre seleccionada
    $parent_term = get_term($cat_padre_id, 'dlm_download_category');
    $cat_padre_nombre = ($parent_term && !is_wp_error($parent_term)) ? $parent_term->name : 'Desconocida';

    echo '<h2>Vista previa del Excel</h2>';
    echo '<p><strong>Categoría raíz seleccionada:</strong> ' . esc_html($cat_padre_nombre) . '</p>';
    echo '<table class="widefat striped">
        <thead>
            <tr>
                <th>Fila Excel</th>
                <th>Nombre</th>
                <th>URL</th>
                <th>Subcategoría (Col 3)</th>
                <th>Sub-subcategoría (Col 4)</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($rows as $i => $row) {

        // Saltar cabecera
        if ($i === 0) {
            continue;
        }

        $fila_excel = $i + 1;

        $nombre = trim($row[1] ?? '');
        $url = trim($row[2] ?? '');
        $cat_medio = trim($row[3] ?? '');
        $cat_hijo = trim($row[4] ?? '');

        $errors = [];
        $estado = [];

        // Validaciones básicas
        if ($nombre === '') {
            $errors[] = 'Nombre vacío';
        }

        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            $errors[] = 'URL inválida';
        }

        if ($cat_medio === '') {
            $errors[] = 'Subcategoría vacía (Col 3)';
        }

        if ($cat_hijo === '') {
            $errors[] = 'Sub-subcategoría vacía (Col 4)';
        }

        // Validación de existencia de categorías (solo si no hay errores)
        if (!$errors) {
            $medio_term = term_exists($cat_medio, 'dlm_download_category', $cat_padre_id);
            $medio_id = is_array($medio_term) ? $medio_term['term_id'] : 0;

            if (!$medio_term) {
                $estado[] = 'Se creará subcategoría "' . $cat_medio . '"';
            }

            if (!term_exists($cat_hijo, 'dlm_download_category', $medio_id)) {
                $estado[] = 'Se creará sub-subcategoría "' . $cat_hijo . '"';
            }
        }

        // Fila con errores
        if ($errors) {

            echo "<tr style='background:#fdd'>
                <td>{$fila_excel}</td>
                <td>{$nombre}</td>
                <td>{$url}</td>
                <td>{$cat_padre_nombre} &raquo; {$cat_medio}</td>
                <td>{$cat_medio} &raquo; {$cat_hijo}</td>
                <td>" . implode(' | ', $errors) . "</td>
            </tr>";

            dlm_aei_log("Fila {$fila_excel}: " . implode(' | ', $errors));

            continue;
        }

        // Fila válida
        echo "<tr style='background:#dfd'>
            <td>{$fila_excel}</td>
            <td>{$nombre}</td>
            <td>{$url}</td>
            <td>{$cat_padre_nombre} &raquo; {$cat_medio}</td>
            <td>{$cat_medio} &raquo; {$cat_hijo}</td>
            <td>" . (empty($estado) ? 'OK' : implode(' / ', $estado)) . "</td>
        </tr>";

        $valid[] = $row;
    }

    echo '</tbody></table>';

    // Guardar filas válidas y la categoría padre para importación por lotes
    set_transient('dlm_aei_rows', $valid, HOUR_IN_SECONDS);
    set_transient('dlm_aei_cat_padre', $cat_padre_id, HOUR_IN_SECONDS);

    if (!empty($valid)) {
        $total = count($valid);
        echo '<p><strong>Total filas válidas:</strong> ' . $total . '</p>';
        echo '<button class="button button-primary" id="dlm-start-import" data-total="' . $total . '">
                Importar filas válidas
              </button>';
        echo '<div id="dlm-import-progress" style="display:none; margin-top:15px;">
                <div style="background:#e0e0e0; border-radius:4px; overflow:hidden; height:24px; width:100%; max-width:500px;">
                    <div id="dlm-progress-bar" style="background:#0073aa; height:100%; width:0%; transition:width 0.3s; border-radius:4px;"></div>
                </div>
                <p id="dlm-progress-text" style="margin-top:8px;"><strong>0</strong> de <strong>' . $total . '</strong> registros importados (0%)</p>
              </div>';
    } else {
        echo '<p><strong>No hay filas válidas para importar.</strong></p>';
    }
}