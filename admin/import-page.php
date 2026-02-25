<?php
function dlm_aei_import_page()
{
     $url = DLM_AEI_URL . 'assets/images/LOGOS';
    $parent_terms = get_terms([
        'taxonomy' => 'dlm_download_category',
        'parent' => 0,
        'hide_empty' => false,
    ]);
    ?>
    <div class="wrap">
        <h1 class="logo-container">
            <img class="dlm-aei-logo" src="<?php echo esc_url($url . '/CARGA/COLOR.svg'); ?>" alt="DLM" style="width: 95px; height: 95px;"/>
            <span>Importar descargas desde Excel </span>
        </h1>

        <form method="post" enctype="multipart/form-data">
            <table class="form-table">
                <tr>
                    <th><label for="cat_padre">Categoría padre</label></th>
                    <td>
                        <select name="cat_padre" id="cat_padre" required>
                            <option value="">— Seleccionar categoría padre —</option>
                            <?php foreach ($parent_terms as $term): ?>
                                <option value="<?= $term->term_id ?>" <?= (isset($_POST['cat_padre']) && $_POST['cat_padre'] == $term->term_id) ? 'selected' : '' ?>>
                                    <?= esc_html($term->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="excel">Archivo Excel</label></th>
                    <td><input type="file" name="excel" id="excel" required></td>
                </tr>
            </table>
            <button class="button button-primary">Validar Excel</button>
        </form>

        <?php
        if (!empty($_FILES['excel']) && !empty($_POST['cat_padre'])) {
            $cat_padre_id = intval($_POST['cat_padre']);
            dlm_aei_validate_and_preview($_FILES['excel']['tmp_name'], $cat_padre_id);
        }
        ?>
    </div>
    <?php
}