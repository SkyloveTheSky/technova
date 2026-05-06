<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

require_once _PS_MODULE_DIR_ . 'hcslider/classes/HcSliderModel.php';

class AdminHcSliderController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap     = true;
        $this->table         = 'hc_slider';
        $this->className     = 'HcSliderModel';
        $this->identifier    = 'id_slide';
        $this->lang          = false;
        $this->addRowAction('edit');
        $this->addRowAction('delete');

        parent::__construct();

        $this->meta_title = $this->l('Gestion du Slider');

        /* ---- Colonnes de la liste ---- */
        $this->fields_list = [
            'id_slide'    => ['title' => $this->l('ID'),       'align' => 'center', 'class' => 'fixed-width-xs'],
            'image'       => ['title' => $this->l('Image'),    'image' => 'hcslider', 'orderby' => false, 'filter' => false, 'callback' => 'renderThumb'],
            'title'       => ['title' => $this->l('Titre'),    'filter_key' => 'a!title'],
            'btn_label'   => ['title' => $this->l('Bouton 1'), 'filter_key' => 'a!btn_label'],
            'btn2_label'  => ['title' => $this->l('Bouton 2'), 'filter_key' => 'a!btn2_label'],
            'position'    => ['title' => $this->l('Ordre'),    'filter_key' => 'a!position', 'position' => 'position'],
            'active'      => ['title' => $this->l('Actif'),    'active' => 'status', 'filter_key' => 'a!active', 'type' => 'bool', 'align' => 'center', 'ajax' => true],
        ];

        /* ---- Formulaire ajout / édition ---- */
        $this->fields_form = [
            'legend' => ['title' => $this->l('Slide'), 'icon' => 'icon-picture'],
            'input'  => [
                [
                    'type'     => 'text',
                    'label'    => $this->l('Titre'),
                    'name'     => 'title',
                    'size'     => 80,
                    'hint'     => $this->l('Texte principal affiché sur le slider.'),
                ],
                [
                    'type'     => 'textarea',
                    'label'    => $this->l('Description'),
                    'name'     => 'description',
                    'autoload_rte' => false,
                    'rows'     => 3,
                    'cols'     => 80,
                    'hint'     => $this->l('Sous-titre ou description courte.'),
                ],
                [
                    'type'     => 'text',
                    'label'    => $this->l('Libellé bouton 1'),
                    'name'     => 'btn_label',
                    'size'     => 40,
                    'hint'     => $this->l('Ex : Découvrir les offres'),
                ],
                [
                    'type'     => 'text',
                    'label'    => $this->l('Lien bouton 1'),
                    'name'     => 'btn_url',
                    'size'     => 80,
                    'hint'     => $this->l('URL complète ou relative.'),
                ],
                [
                    'type'     => 'text',
                    'label'    => $this->l('Libellé bouton 2'),
                    'name'     => 'btn2_label',
                    'size'     => 40,
                    'hint'     => $this->l('Ex : Nos nouveautés (optionnel)'),
                ],
                [
                    'type'     => 'text',
                    'label'    => $this->l('Lien bouton 2'),
                    'name'     => 'btn2_url',
                    'size'     => 80,
                ],
                [
                    'type'     => 'file',
                    'label'    => $this->l('Image'),
                    'name'     => 'image_upload',
                    'display_image' => true,
                    'hint'     => $this->l('Formats : jpg, png, webp. Recommandé : 1920×800px minimum.'),
                ],
                [
                    'type'     => 'text',
                    'label'    => $this->l('Ordre d\'affichage'),
                    'name'     => 'position',
                    'class'    => 'fixed-width-sm',
                    'hint'     => $this->l('0 = premier. Les slides sont triées par ordre croissant.'),
                ],
                [
                    'type'     => 'select',
                    'label'    => $this->l('Langue'),
                    'name'     => 'id_lang',
                    'options'  => [
                        'query' => Language::getLanguages(false),
                        'id'    => 'id_lang',
                        'name'  => 'name',
                    ],
                ],
                [
                    'type'     => 'select',
                    'label'    => $this->l('Boutique'),
                    'name'     => 'id_shop',
                    'options'  => [
                        'query' => Shop::getShops(false),
                        'id'    => 'id_shop',
                        'name'  => 'name',
                    ],
                ],
                [
                    'type'  => 'switch',
                    'label' => $this->l('Actif'),
                    'name'  => 'active',
                    'is_bool' => true,
                    'values' => [
                        ['id' => 'active_on',  'value' => 1, 'label' => $this->l('Oui')],
                        ['id' => 'active_off', 'value' => 0, 'label' => $this->l('Non')],
                    ],
                ],
            ],
            'submit' => ['title' => $this->l('Enregistrer')],
        ];
    }

    /* =========================================================
       UPLOAD IMAGE
       ========================================================= */

    public function postProcess()
    {
        if (Tools::isSubmit('submitAddhc_slider') || Tools::isSubmit('submitUpdatehc_slider')) {
            $this->handleImageUpload();
        }
        parent::postProcess();
    }

    private function handleImageUpload(): void
    {
        if (!isset($_FILES['image_upload']) || empty($_FILES['image_upload']['name'])) {
            return;
        }

        $file     = $_FILES['image_upload'];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed)) {
            $this->errors[] = $this->l('Format d\'image non autorisé. Utilisez jpg, png, webp ou gif.');
            return;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            $this->errors[] = $this->l('L\'image ne doit pas dépasser 5 Mo.');
            return;
        }

        $filename = 'slide_' . time() . '_' . Tools::str2url(pathinfo($file['name'], PATHINFO_FILENAME)) . '.' . $ext;
        $dest     = HcSliderModel::getSlideImgDir() . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            $this->errors[] = $this->l('Impossible d\'uploader l\'image. Vérifiez les permissions du dossier views/img/.');
            return;
        }

        /* Supprimer l'ancienne image si édition */
        $id = (int) Tools::getValue('id_slide');
        if ($id) {
            $old = Db::getInstance()->getValue(
                'SELECT image FROM `' . _DB_PREFIX_ . 'hc_slider` WHERE id_slide = ' . $id
            );
            if ($old) {
                HcSliderModel::deleteSlideImage($old);
            }
        }

        $_POST['image'] = $filename;
    }

    /* =========================================================
       CALLBACKS
       ========================================================= */

    public function renderThumb($value, $row): string
    {
        if (!$value) {
            return '<span class="label label-default">—</span>';
        }
        $url = __PS_BASE_URI__ . 'modules/hcslider/views/img/' . htmlspecialchars($value);
        return '<img src="' . $url . '" style="max-height:60px;border-radius:4px;" alt="">';
    }

    /* =========================================================
       TOGGLE ACTIVE (AJAX)
       ========================================================= */

    public function ajaxProcessUpdatePositionInCategory(): void {}

    public function ajaxProcessPublishProduct(): void {}

    public function displayAjaxUpdateStatus(): void
    {
        $id     = (int) Tools::getValue('id');
        $status = (int) Tools::getValue('status');
        Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'hc_slider`
             SET active = ' . $status . ', date_upd = NOW()
             WHERE id_slide = ' . $id
        );
        die(json_encode(['success' => true]));
    }
}
