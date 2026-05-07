<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class HcSliderModel extends ObjectModel
{
    public $id_lang;
    public $id_shop;
    public $title;
    public $description;
    public $btn_label;
    public $btn_url;
    public $btn2_label;
    public $btn2_url;
    public $image;
    public $position;
    public $active;
    public $date_add;
    public $date_upd;

    public static $definition = [
        'table'   => 'hc_slider',
        'primary' => 'id_slide',
        'fields'  => [
            'id_lang'     => ['type' => self::TYPE_INT,    'validate' => 'isUnsignedInt'],
            'id_shop'     => ['type' => self::TYPE_INT,    'validate' => 'isUnsignedInt'],
            'title'       => ['type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'size' => 255],
            'description' => ['type' => self::TYPE_HTML,   'validate' => 'isCleanHtml'],
            'btn_label'   => ['type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'size' => 100],
            'btn_url'     => ['type' => self::TYPE_STRING, 'validate' => 'isUrl',         'size' => 500],
            'btn2_label'  => ['type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'size' => 100],
            'btn2_url'    => ['type' => self::TYPE_STRING, 'validate' => 'isUrl',         'size' => 500],
            'image'       => ['type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'size' => 255],
            'position'    => ['type' => self::TYPE_INT,    'validate' => 'isUnsignedInt'],
            'active'      => ['type' => self::TYPE_BOOL,   'validate' => 'isBool'],
            'date_add'    => ['type' => self::TYPE_DATE,   'validate' => 'isDate'],
            'date_upd'    => ['type' => self::TYPE_DATE,   'validate' => 'isDate'],
        ],
    ];

    /**
     * Récupère les slides actives pour une langue et une boutique données.
     *
     * Stratégie de fallback :
     *  1. On tente d'abord de récupérer les slides dans la langue demandée ($id_lang).
     *  2. Si aucun résultat n'est trouvé, on retombe sur la langue par défaut de PrestaShop
     *     (Configuration::get('PS_LANG_DEFAULT')).
     *  3. Si toujours rien, on retourne toutes les slides actives de la boutique,
     *     quelle que soit la langue (dernier recours).
     */
    public static function getSlides(int $id_lang = 1, int $id_shop = 1): array
    {
        // 1. Slides dans la langue courante
        $rows = self::fetchSlidesByLang($id_lang, $id_shop);

        if (!empty($rows)) {
            return $rows;
        }

        // 2. Fallback : langue par défaut de la boutique
        $defaultLang = (int) Configuration::get('PS_LANG_DEFAULT');
        if ($defaultLang && $defaultLang !== $id_lang) {
            $rows = self::fetchSlidesByLang($defaultLang, $id_shop);
        }

        if (!empty($rows)) {
            return $rows;
        }

        // 3. Dernier recours : toutes les slides actives de la boutique
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('hc_slider');
        $sql->where('active = 1');
        $sql->where('id_shop = ' . (int) $id_shop);
        $sql->orderBy('position ASC, id_slide ASC');

        $rows = Db::getInstance()->executeS($sql);
        return $rows ?: [];
    }

    /**
     * Requête interne : slides actives pour une langue et une boutique précises.
     */
    private static function fetchSlidesByLang(int $id_lang, int $id_shop): array
    {
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('hc_slider');
        $sql->where('active = 1');
        $sql->where('id_lang = ' . (int) $id_lang);
        $sql->where('id_shop = ' . (int) $id_shop);
        $sql->orderBy('position ASC, id_slide ASC');

        $rows = Db::getInstance()->executeS($sql);
        return $rows ?: [];
    }

    /**
     * Retourne toutes les slides (pour le back office).
     */
    public static function getAllSlides(): array
    {
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('hc_slider');
        $sql->orderBy('position ASC, id_slide ASC');

        $rows = Db::getInstance()->executeS($sql);
        return $rows ?: [];
    }

    /**
     * Met à jour uniquement le champ actif (toggle).
     */
    public static function toggleActive(int $id_slide): bool
    {
        return Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'hc_slider`
             SET active = IF(active=1,0,1), date_upd = NOW()
             WHERE id_slide = ' . (int) $id_slide
        );
    }

    /**
     * Met à jour la position d'une slide.
     */
    public static function updatePosition(int $id_slide, int $position): bool
    {
        return Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'hc_slider`
             SET position = ' . (int) $position . ', date_upd = NOW()
             WHERE id_slide = ' . (int) $id_slide
        );
    }

    /**
     * Chemin du dossier d'upload des images.
     */
    public static function getSlideImgDir(): string
    {
        return _PS_MODULE_DIR_ . 'hcslider/views/img/';
    }

    /**
     * Supprime le fichier image associé à une slide.
     */
    public static function deleteSlideImage(string $filename): void
    {
        $path = self::getSlideImgDir() . $filename;
        if ($filename && file_exists($path)) {
            unlink($path);
        }
    }
}