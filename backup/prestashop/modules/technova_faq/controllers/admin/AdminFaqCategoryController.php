<?php
if (!defined('_PS_VERSION_')) exit;

class AdminFaqCategoryController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table       = 'faq_category';
        $this->className   = 'TechnovaFaqCategory';
        $this->lang        = true;
        $this->addRowAction('edit');
        $this->addRowAction('delete');
        $this->bootstrap   = true;

        parent::__construct();

        $this->fields_list = [
            'id_faq_category' => ['title' => 'ID',       'align' => 'center', 'class' => 'fixed-width-xs'],
            'icon'            => ['title' => 'Icône',     'align' => 'center'],
            'icon_file'       => ['title' => 'Image',    'align' => 'center', 'callback' => 'displayIconFile'],
            'name'            => ['title' => 'Nom',       'filter_key' => 'b!name'],
            'position'        => ['title' => 'Position',  'align' => 'center'],
            'active'          => ['title' => 'Actif',     'align' => 'center', 'active' => 'status', 'type' => 'bool'],
        ];

        $this->fields_form = [
            'legend' => ['title' => 'Catégorie FAQ'],
            'input'  => [
                [
                    'type'     => 'text',
                    'label'    => 'Nom de la catégorie',
                    'name'     => 'name',
                    'lang'     => true,
                    'required' => true,
                ],
                [
                    'type'  => 'text',
                    'label' => 'Icône (emoji)',
                    'name'  => 'icon',
                    'desc'  => 'Ex : 📦 🚚 💳 🛡️ 👤 📱',
                ],
                [
                    'type'  => 'file',
                    'label' => 'Icône (fichier)',
                    'name'  => 'icon_file',
                    'desc'  => 'Formats acceptés : SVG, ICO, PNG, JPG (max 1Mo)',
                ],
                [
                    'type'  => 'hidden',
                    'name'  => 'delete_icon_file',
                ],
                [
                    'type'  => 'text',
                    'label' => 'Position',
                    'name'  => 'position',
                ],
                [
                    'type'  => 'switch',
                    'label' => 'Actif',
                    'name'  => 'active',
                    'values' => [
                        ['id' => 'active_on',  'value' => 1, 'label' => 'Oui'],
                        ['id' => 'active_off', 'value' => 0, 'label' => 'Non'],
                    ],
                ],
            ],
            'submit' => ['title' => 'Enregistrer'],
            'buttons' => [
                'delete_image' => [
                    'title' => $this->l('Supprimer l\'image'),
                    'icon' => 'icon-picture',
                    'href' => '#',
                    'js' => 'if(confirm(\'Supprimer cette image ?\')) document.getElementById(\'delete_icon_file\').value = 1;',
                ],
            ],
        ];
    }

    /**
     * Affichage de l'icône dans la liste
     */
    public function displayIconFile($echo, $row)
    {
        if (!empty($row['icon_file'])) {
            $imgUrl = _MODULE_DIR_ . 'technova_faq/img/' . $row['icon_file'];
            return '<img src="' . $imgUrl . '" style="max-width:32px;max-height:32px;">';
        }
        return '-';
    }

    /**
     * Traitement avant sauvegarde
     */
    protected function beforeUpdate($object)
    {
        return $this->processUpload();
    }

    protected function beforeAdd($object)
    {
        return $this->processUpload();
    }

    /**
     * Gestion de l'upload
     */
    protected function processUpload()
    {
        // Suppression de l'image si demandée
        if (Tools::getValue('delete_icon_file') && isset($this->object->icon_file) && $this->object->icon_file) {
            $this->deleteIconFile($this->object->icon_file);
            $this->object->icon_file = '';
        }

        // Upload nouveau fichier
        if (isset($_FILES['icon_file']) && $_FILES['icon_file']['error'] === 0) {
            $allowed = ['svg', 'ico', 'png', 'jpg', 'jpeg'];
            $ext = strtolower(pathinfo($_FILES['icon_file']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                $this->errors[] = 'Format de fichier non autorisé. Utilisez : SVG, ICO, PNG, JPG.';
                return false;
            }

            if ($_FILES['icon_file']['size'] > 1024 * 1024) {
                $this->errors[] = 'Le fichier est trop volumineux (max 1Mo).';
                return false;
            }

            // Supprimer l'ancienne image
            if (isset($this->object->icon_file) && $this->object->icon_file) {
                $this->deleteIconFile($this->object->icon_file);
            }

            // Générer nom unique
            $filename = uniqid('faq_icon_') . '.' . $ext;
            $destDir = _PS_MODULE_DIR_ . 'technova_faq/img/';
            
            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }

            if (move_uploaded_file($_FILES['icon_file']['tmp_name'], $destDir . $filename)) {
                $this->object->icon_file = $filename;
            } else {
                $this->errors[] = 'Erreur lors de l\'upload du fichier.';
                return false;
            }
        }

        return true;
    }

    /**
     * Suppression du fichier image
     */
    protected function deleteIconFile($filename)
    {
        $filePath = _PS_MODULE_DIR_ . 'technova_faq/img/' . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}