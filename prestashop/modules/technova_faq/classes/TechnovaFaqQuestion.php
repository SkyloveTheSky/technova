<?php
if (!defined('_PS_VERSION_')) exit;

class TechnovaFaqQuestion extends ObjectModel
{
    public $id_faq_question;
    public $id_faq_category;
    public $position;
    public $active;

    /** @var string Question */
    public $question;

    /** @var string Answer */
    public $answer;

    /** @var string Keywords */
    public $keywords;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = [
        'table' => 'faq_question',
        'primary' => 'id_faq_question',
        'multilang' => true,
        'fields' => [
            'id_faq_category' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true],
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool'],
            // Lang fields
            'question' => ['type' => self::TYPE_STRING, 'lang' => true, 'validate' => 'isCleanHtml', 'required' => true, 'size' => 500],
            'answer' => ['type' => self::TYPE_HTML, 'lang' => true, 'validate' => 'isCleanHtml', 'required' => true],
            'keywords' => ['type' => self::TYPE_STRING, 'lang' => true, 'validate' => 'isCleanHtml', 'size' => 500],
        ],
    ];
}