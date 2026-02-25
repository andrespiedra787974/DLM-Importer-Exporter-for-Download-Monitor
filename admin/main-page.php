<?php
if (!defined('ABSPATH')) exit;

function dlm_aei_main_page()
{
    $url = DLM_AEI_URL . 'assets/images/LOGOS';
    $import_page = admin_url('admin.php?page=dlm-alfresco-import');
    $export_page = admin_url('admin.php?page=dlm-alfresco-export');
    ?>
    <div class="wrap dlm-aei-dashboard" >
        <h1 class="logo-container">
            <img class="dlm-aei-logo" src="<?php echo esc_url($url . '/GENERAL/COLOR.svg'); ?>" alt="DLM" style="width: 95px; height: 95px;"/>
            <span>DLM Importar / Exportar</span>
        </h1>

        <div class="dlm-aei-cards">
            <a class="dlm-aei-card" href="<?php echo esc_url($import_page); ?>">
                <div class="dlm-aei-card-img">
                    <img src="<?php echo esc_url($url . '/CARGA/COLOR.svg'); ?>" alt="Importar"  style="width:100%; height:100%;"/>
                </div>
                <div class="dlm-aei-card-body">
                    <h2>Importar</h2>
                    <p>Sube un archivo Excel para importar enlaces masivos a Download Monitor.</p>
                </div>
            </a>

            <a class="dlm-aei-card" href="<?php echo esc_url($export_page); ?>">
                <div class="dlm-aei-card-img">
                    <img src="<?php echo esc_url($url . '/DESCARGA/COLOR.svg'); ?>" alt="Exportar" style="width:100%; height:100%;" />
                </div>
                <div class="dlm-aei-card-body">
                    <h2>Exportar</h2>
                    <p>Exporta descargas y metadatos desde Download Monitor a Excel.</p>
                </div>
            </a>
        </div>
    </div>
    <?php
}
