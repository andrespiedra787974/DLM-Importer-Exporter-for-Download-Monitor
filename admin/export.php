<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Procesar la exportación ANTES de que WordPress envíe HTML
add_action('admin_init', 'dlm_aei_handle_export');

function dlm_aei_handle_export()
{
    // Solo ejecutar si estamos en la página de exportación y se envió el form
    if (
        !isset($_GET['page']) || $_GET['page'] !== 'dlm-alfresco-export'
        || empty($_POST['categoria'])
    ) {
        return;
    }

    $term_id = intval($_POST['categoria']);
    $downloads = get_posts([
        'post_type' => 'dlm_download',
        'numberposts' => -1,
        'tax_query' => [
            [
                'taxonomy' => 'dlm_download_category',
                'terms' => $term_id
            ]
        ]
    ]);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->fromArray([
        ['Nombre', 'URL', 'Categoria', 'Shortcode']
    ], null, 'A1');

    $row = 2;
    foreach ($downloads as $d) {
        // Obtener la URL desde el dlm_download_version hijo
        $url = '';
        $versions = get_posts([
            'post_type' => 'dlm_download_version',
            'post_parent' => $d->ID,
            'numberposts' => 1,
            'post_status' => 'publish',
        ]);
        if (!empty($versions)) {
            $files_json = get_post_meta($versions[0]->ID, '_files', true);
            if ($files_json) {
                $files = json_decode($files_json, true);
                $url = is_array($files) ? ($files[0] ?? '') : '';
            }
        }

        $terms = wp_get_post_terms($d->ID, 'dlm_download_category');
        $cat = $terms ? $terms[0]->name : '';

        $sheet->fromArray([
            $d->post_title,
            $url,
            $cat,
            '[download id="' . $d->ID . '"]'
        ], null, "A{$row}");

        $row++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="descargas.xlsx"');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

function dlm_aei_export_page()
{
    $url = DLM_AEI_URL . 'assets/images/LOGOS';
    $terms = get_terms([
        'taxonomy' => 'dlm_download_category',
        'hide_empty' => false
    ]);
    ?>
    <div class="wrap">
        <h1 class="logo-container">
            <img class="dlm-aei-logo" src="<?php echo esc_url($url . '/DESCARGA/COLOR.svg'); ?>" alt="DLM" style="width: 95px; height: 95px;"/>
            <span>Exportar datos de descargas a Excel</span>
        </h1>
        <form method="post">
            <select name="categoria" required>
                <?php foreach ($terms as $term): ?>
                    <option value="<?= $term->term_id ?>">
                        <?= esc_html($term->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="button button-primary">Exportar documento Excel</button>
        </form>
    </div>
    <?php
}