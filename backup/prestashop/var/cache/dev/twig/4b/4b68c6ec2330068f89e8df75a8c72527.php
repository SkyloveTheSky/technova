<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* __string_template__a6647abc4b2f12a2effab389ba8f5743 */
class __TwigTemplate_10dd6813ec765fa2067deae731f38d45 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'stylesheets' => [$this, 'block_stylesheets'],
            'extra_stylesheets' => [$this, 'block_extra_stylesheets'],
            'content_header' => [$this, 'block_content_header'],
            'content' => [$this, 'block_content'],
            'content_footer' => [$this, 'block_content_footer'],
            'sidebar_right' => [$this, 'block_sidebar_right'],
            'javascripts' => [$this, 'block_javascripts'],
            'extra_javascripts' => [$this, 'block_extra_javascripts'],
            'translate_javascripts' => [$this, 'block_translate_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "__string_template__a6647abc4b2f12a2effab389ba8f5743"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "__string_template__a6647abc4b2f12a2effab389ba8f5743"));

        // line 1
        echo "<!DOCTYPE html>
<html lang=\"fr\">
<head>
  <meta charset=\"utf-8\">
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
<meta name=\"apple-mobile-web-app-capable\" content=\"yes\">
<meta name=\"robots\" content=\"NOFOLLOW, NOINDEX\">

<link rel=\"icon\" type=\"image/x-icon\" href=\"/img/favicon.ico\" />
<link rel=\"apple-touch-icon\" href=\"/img/app_icon.png\" />

<title>Gestionnaire de modules • TechNova</title>

  <script type=\"text/javascript\">
    var help_class_name = 'AdminModulesManage';
    var iso_user = 'fr';
    var lang_is_rtl = '0';
    var full_language_code = 'fr';
    var full_cldr_language_code = 'fr-FR';
    var country_iso_code = 'FR';
    var _PS_VERSION_ = '8.2.2';
    var roundMode = 2;
    var youEditFieldFor = '';
        var new_order_msg = 'Une nouvelle commande a été passée sur votre boutique.';
    var order_number_msg = 'Numéro de commande : ';
    var total_msg = 'Total : ';
    var from_msg = 'Du ';
    var see_order_msg = 'Afficher cette commande';
    var new_customer_msg = 'Un nouveau client s\\'est inscrit sur votre boutique.';
    var customer_name_msg = 'Nom du client : ';
    var new_msg = 'Un nouveau message a été posté sur votre boutique.';
    var see_msg = 'Lire le message';
    var token = 'c7ae27e10ce577045cb5ab7b0a8c16d5';
    var currentIndex = 'index.php?controller=AdminModulesManage';
    var employee_token = 'd840ed0bd20793484220f904c05e2c2a';
    var choose_language_translate = 'Choisissez la langue :';
    var default_language = '1';
    var admin_modules_link = '/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g';
    var admin_notification_get_link = '/admin775xjv1augggrxcdzkl/index.php/common/notifications?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g';
    var admin_notification_push_link = adminNotificationPushLink = '/admin775xjv1augggrxcdzkl/index.php/common/notifications/ack?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g';
    var tab_mo";
        // line 41
        echo "dules_list = '';
    var update_success_msg = 'Mise à jour réussie';
    var search_product_msg = 'Rechercher un produit';
  </script>



<link
      rel=\"preload\"
      href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/2d8017489da689caedc1.preload..woff2\"
      as=\"font\"
      crossorigin
    >
      <link href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/create_product_default_theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"https://unpkg.com/@prestashopcorp/edition-reskin/dist/back.min.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/chosen/jquery.chosen.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/fancybox/jquery.fancybox.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/blockwishlist/public/backoffice.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin775xjv1augggrxcdzkl/themes/default/css/vendor/nv.d3.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/klaviyopsautomation/dist/css/klaviyops-admin-global.b13cfc23.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/module-catalog.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/connection-toolbar.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/cdc-error-templating.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/psxdesign/views/css/admin/dashboard-notification.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_facebook/views/css/admin/menu.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/psxmarketingwithgoogle/views/css/admin/menu.css\" rel=\"stylesheet\" type=\"text/css\"/>
  
  <script type=\"text/javascript\">
var baseAdminDir = \"\\/admin775xjv1augggrxcdzkl\\/\";
var baseDir = \"\\/\";
var changeFormLanguageUrl = \"\\/admin77";
        // line 72
        echo "5xjv1augggrxcdzkl\\/index.php\\/configure\\/advanced\\/employees\\/change-form-language?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\";
var currency = {\"iso_code\":\"EUR\",\"sign\":\"\\u20ac\",\"name\":\"Euro\",\"format\":null};
var currency_specifications = {\"symbol\":[\",\",\"\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"currencyCode\":\"EUR\",\"currencySymbol\":\"\\u20ac\",\"numberSymbols\":[\",\",\"\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.00\\u00a0\\u00a4\",\"negativePattern\":\"-#,##0.00\\u00a0\\u00a4\",\"maxFractionDigits\":2,\"minFractionDigits\":2,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var number_specifications = {\"symbol\":[\",\",\"\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"numberSymbols\":[\",\",\"\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\u00d7\",\"\\u2030\",\"\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.###\",\"negativePattern\":\"-#,##0.###\",\"maxFractionDigits\":3,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var prestashop = {\"debug\":true};
var ps_edition_basic_favicon = \"\\/modules\\/ps_edition_basic\\/views\\/favicon.png\";
var psxDesignUpdateNotification = \"\\n<div class=\\\"psxdesign-notification\\\">\\n  1\\n<\\/div>\\n\";
var show_new_customers = \"1\";
var show_new_messages = \"1\";
var show_new_orders = \"1\";
</script>
<script type=\"text/javascript\" src=\"/modules/ps_edition_basic/views/js/favicon.js\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/main.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/jquery.chosen.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/fancybox/jquery.fancybox.js\"></script>
<script type=\"text/javascript\" src=\"/js/admin.js?v=8.2.2\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/cldr.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/tools.js?v=8.2.2\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxc";
        // line 90
        echo "dzkl/themes/new-theme/public/create_product.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/modules/blockwishlist/public/vendors.js\"></script>
<script type=\"text/javascript\" src=\"/modules/gamification/views/js/gamification_bt.js\"></script>
<script type=\"text/javascript\" src=\"/js/vendor/d3.v3.min.js\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/default/js/vendor/nv.d3.min.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_emailalerts/js/admin/ps_emailalerts.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/growl/jquery.growl.js?v=4.13.2\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/connection-toolbar.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/cdc-error-templating.js\"></script>
<script type=\"text/javascript\" src=\"https://assets.prestashop3.com/dst/mbo/v1/mbo-cdc.umd.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/recommended-modules.js?v=4.13.2\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/favico.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/ps_faviconnotificationbo.js\"></script>

  <style>
i.mi-ce {
\tfont-size: 14px !important;
}
i.icon-AdminParentCEContent, i.mi-ce {
\tposition: relative;
\theight: 1em;
\twidth: 1.2857em;
\t-webkit-text-fill-color: transparent;
}
i.icon-AdminParentCEContent::before, i.mi-ce::before,
i.icon-AdminParentCEContent::after, i.mi-ce::after {
\tcontent: '';
\tposition: absolute;
\tmargin: 0;
\tleft: .2143em;
\ttop: 0;
\twidth: .9286em;
\theight: .6428em;
\tborder-width: .2143em 0;
\tborder-style: solid;
\tborder-color: currentColor;
\tbox-sizing: content-box;
}
i.icon-AdminParentCEContent::after, i.mi-ce::after {
\ttop: .4286em;
\twidth: .6428em;
\theight: 0;
\tborder-width: .2143em 0 0;
}
.ps-bo-rebrand i.icon-AdminParentCEContent,
.ps-bo-rebrand i.material-icons.mi-ce {
\twidth: 24px;
\tborder: solid transparent;
";
        // line 138
        echo "\tborder-width: 0 2px;
\tbox-sizing: border-box;
}
#maintab-AdminParentCreativeElements, #subtab-AdminParentCreativeElements {
\tdisplay: none;
}
</style>
<script type=\"module\" src=\"/modules/psxdesign/views/js/upgrade-notification.js\"></script>
<script>
            var admin_gamification_ajax_url = \"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php?controller=AdminGamification&token=ac0555c44db5a9cbaa65b1d9acd27661\";
            var current_id_tab = 40;
        </script>    <script>
        window.userLocale  = 'fr';
        window.userflow_id = 'ct_55jfryadgneorc45cjqxpbf6o4';
    </script>
    <script type=\"module\" src=\"https://unpkg.com/@prestashopcorp/smb-edition-homepage/dist/assets/index.js\"></script><script>
  if (undefined !== ps_faviconnotificationbo) {
    ps_faviconnotificationbo.initialize({
      backgroundColor: '#DF0067',
      textColor: '#FFFFFF',
      notificationGetUrl: '/admin775xjv1augggrxcdzkl/index.php/common/notifications?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g',
      CHECKBOX_ORDER: 1,
      CHECKBOX_CUSTOMER: 1,
      CHECKBOX_MESSAGE: 1,
      timer: 120000, // Refresh every 2 minutes
    });
  }
</script>


";
        // line 168
        $this->displayBlock('stylesheets', $context, $blocks);
        $this->displayBlock('extra_stylesheets', $context, $blocks);
        echo "</head>";
        echo "

<body
  class=\"lang-fr adminmodulesmanage developer-mode\"
  data-base-url=\"/admin775xjv1augggrxcdzkl/index.php\"  data-token=\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">

  <header id=\"header\" class=\"d-print-none\">

    <nav id=\"header_infos\" class=\"main-header\">
      <button class=\"btn btn-primary-reverse onclick btn-lg unbind ajax-spinner\"></button>

            <i class=\"material-icons js-mobile-menu\">menu</i>
      <a id=\"header_logo\" class=\"logo float-left\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></a>
      <span id=\"shop_version\">8.2.2</span>

      <div class=\"component\" id=\"quick-access-container\">
        <div class=\"dropdown quick-accesses\">
  <button class=\"btn btn-link btn-sm dropdown-toggle\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" id=\"quick_select\">
    Accès rapide
  </button>
  <div class=\"dropdown-menu\">
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/orders?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Commandes\"
      >Commandes</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=23476048023fefda87ce3ebccde686ff\"
                 data-item=\"Évaluation du catalogue\"
      >Évaluation du catalogue</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Modules installés\"
      >Modules installés</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\"
                 data-ite";
        // line 203
        echo "m=\"Nouveau bon de réduction\"
      >Nouveau bon de réduction</a>
          <a class=\"dropdown-item quick-row-link new-product-button\"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products-v2/create?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Nouveau produit\"
      >Nouveau produit</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories/new?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Nouvelle catégorie\"
      >Nouvelle catégorie</a>
        <div class=\"dropdown-divider\"></div>
          <a id=\"quick-add-link\"
        class=\"dropdown-item js-quick-link\"
        href=\"#\"
        data-rand=\"189\"
        data-icon=\"icon-AdminModulesSf\"
        data-method=\"add\"
        data-url=\"index.php/improve/modules/manage?-qrIoX0EUn5aioFQadY1LET6g\"
        data-post-link=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\"
        data-prompt-text=\"Veuillez nommer ce raccourci :\"
        data-link=\"Modules - Liste\"
      >
        <i class=\"material-icons\">add_circle</i>
        Ajouter la page actuelle à l'accès rapide
      </a>
        <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\">
      <i class=\"material-icons\">settings</i>
      Gérez vos accès rapides
    </a>
  </div>
</div>
      </div>
      <div class=\"component component-search\" id=\"header-search-container\">
        <div class=\"component-search-body\">
          <div class=\"component-search-top\">
            <form id=\"header_search\"
      class=\"bo_search_form dropdown-form js-dropdown-form collapsed\"
      method=\"post\"
      action=\"/admin775xjv1augggrxcdzkl/index.php?controller=AdminSearch&amp;token=7590517484c37d2d8b1a74976";
        // line 241
        echo "86f3aba\"
      role=\"search\">
  <input type=\"hidden\" name=\"bo_search_type\" id=\"bo_search_type\" class=\"js-search-type\" />
    <div class=\"input-group\">
    <input type=\"text\" class=\"form-control js-form-search\" id=\"bo_query\" name=\"bo_query\" value=\"\" placeholder=\"Rechercher (ex. : référence produit, nom du client, etc.)\" aria-label=\"Barre de recherche\">
    <div class=\"input-group-append\">
      <button type=\"button\" class=\"btn btn-outline-secondary dropdown-toggle js-dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
        Partout
      </button>
      <div class=\"dropdown-menu js-items-list\">
        <a class=\"dropdown-item\" data-item=\"Partout\" href=\"#\" data-value=\"0\" data-placeholder=\"Que souhaitez-vous trouver ?\" data-icon=\"icon-search\"><i class=\"material-icons\">search</i> Partout</a>
        <div class=\"dropdown-divider\"></div>
        <a class=\"dropdown-item\" data-item=\"Catalogue\" href=\"#\" data-value=\"1\" data-placeholder=\"Nom du produit, référence, etc.\" data-icon=\"icon-book\"><i class=\"material-icons\">store_mall_directory</i> Catalogue</a>
        <a class=\"dropdown-item\" data-item=\"Clients par nom\" href=\"#\" data-value=\"2\" data-placeholder=\"Nom\" data-icon=\"icon-group\"><i class=\"material-icons\">group</i> Clients par nom</a>
        <a class=\"dropdown-item\" data-item=\"Clients par adresse IP\" href=\"#\" data-value=\"6\" data-placeholder=\"123.45.67.89\" data-icon=\"icon-desktop\"><i class=\"material-icons\">desktop_mac</i> Clients par adresse IP</a>
        <a class=\"dropdown-item\" data-item=\"Commandes\" href=\"#\" data-value=\"3\" data-placeholder=\"ID commande\" data-icon=\"icon-credit-card\"><i class=\"material-icons\">shopping_basket</i> Commandes</a>
        <a class=\"dropdown-item\" data-item=\"Factures\" href=\"#\" data-value=\"4\" data-placeholder=\"Numéro de facture\" data-icon=\"icon-book\"><i class=\"material-icons\">book</i> Factures</a>
        <a class=\"dropdown-item\" data-item=\"Paniers\" href=\"#\" data-value=\"5\" data-placeholder=\"ID panier\" data-";
        // line 258
        echo "icon=\"icon-shopping-cart\"><i class=\"material-icons\">shopping_cart</i> Paniers</a>
        <a class=\"dropdown-item\" data-item=\"Modules\" href=\"#\" data-value=\"7\" data-placeholder=\"Nom du module\" data-icon=\"icon-puzzle-piece\"><i class=\"material-icons\">extension</i> Modules</a>
      </div>
      <button class=\"btn btn-primary\" type=\"submit\"><span class=\"d-none\">RECHERCHE</span><i class=\"material-icons\">search</i></button>
    </div>
  </div>
</form>

<script type=\"text/javascript\">
 \$(document).ready(function(){
    \$('#bo_query').one('click', function() {
    \$(this).closest('form').removeClass('collapsed');
  });
});
</script>
            <button class=\"component-search-cancel d-none\">Annuler</button>
          </div>

          <div class=\"component-search-quickaccess d-none\">
  <p class=\"component-search-title\">Accès rapide</p>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/orders?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Commandes\"
    >Commandes</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=23476048023fefda87ce3ebccde686ff\"
             data-item=\"Évaluation du catalogue\"
    >Évaluation du catalogue</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Modules installés\"
    >Modules installés</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\"
             data-item=\"Nouveau bon de réduction\"
    >Nouveau bon de réduction</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/i";
        // line 295
        echo "ndex.php/sell/catalog/products-v2/create?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Nouveau produit\"
    >Nouveau produit</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories/new?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Nouvelle catégorie\"
    >Nouvelle catégorie</a>
    <div class=\"dropdown-divider\"></div>
      <a id=\"quick-add-link\"
      class=\"dropdown-item js-quick-link\"
      href=\"#\"
      data-rand=\"117\"
      data-icon=\"icon-AdminModulesSf\"
      data-method=\"add\"
      data-url=\"index.php/improve/modules/manage?-qrIoX0EUn5aioFQadY1LET6g\"
      data-post-link=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\"
      data-prompt-text=\"Veuillez nommer ce raccourci :\"
      data-link=\"Modules - Liste\"
    >
      <i class=\"material-icons\">add_circle</i>
      Ajouter la page actuelle à l'accès rapide
    </a>
    <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\">
    <i class=\"material-icons\">settings</i>
    Gérez vos accès rapides
  </a>
</div>
        </div>

        <div class=\"component-search-background d-none\"></div>
      </div>

              <div class=\"component hide-mobile-sm\" id=\"header-debug-mode-container\">
          <a class=\"link shop-state\"
             id=\"debug-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
             data-html=\"true\"
             title=\"<p class=&quot;text-left&quot;><strong>Votre boutique est en mode debug.</strong></p><p class=&quot;text-left&quot;>Tous les messages et erreurs PHP sont affichés. Lorsque vous n&#039;en avez plus besoin, &lt;strong&gt;désactivez&lt;/strong&gt; ce mode.</p>\"
             href=\"/admin775xjv1augggrxcdzkl/index.php";
        // line 334
        echo "/configure/advanced/performance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
          >
            <i class=\"material-icons\">bug_report</i>
            <span>Mode debug</span>
          </a>
        </div>
      
                      <div class=\"component hide-mobile-sm\" id=\"header-maintenance-mode-container\">
          <a class=\"link shop-state\"
             id=\"maintenance-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
             data-html=\"true\"
             title=\"          &lt;p class=&quot;text-left text-nowrap&quot;&gt;
            &lt;strong&gt;Votre boutique est en mode maintenance.&lt;/strong&gt;
          &lt;/p&gt;
          &lt;p class=&quot;text-left&quot;&gt;
              Vos visiteurs et clients ne peuvent pas accéder à votre boutique lorsque le mode maintenance est activé.
          &lt;/p&gt;
          &lt;p class=&quot;text-left&quot;&gt;
              Pour gérer les paramètres de maintenance, rendez-vous sur la page Paramètres de la boutique &amp;gt; Paramètres généraux &amp;gt; Maintenance.
          &lt;/p&gt;
                      &lt;p class=&quot;text-left&quot;&gt;
              Les administrateurs peuvent accéder au front-office de la boutique sans que leur adresse IP ne soit enregistrée.
            &lt;/p&gt;
                  \"
             href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/maintenance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
          >
            <i class=\"material-icons\"
              style=\"color: var(--green);\"
            >build</i>
            <span>Mode maintenance</span>
          </a>
        </div>
      
      <div class=\"header-right\">
                  <div class=\"component\" id=\"header-shop-list-container\">
              <div class=\"shop-list\">
    <a class=\"link\" id=\"header_shopname\" href=\"http://localhost:8080/\" target= \"_blank\">
      <i class=\"material-icons\">visibility</i>
      <span>Voir ma boutique</span>
    </a>
  </div>";
        // line 376
        echo "
          </div>
                          <div class=\"component header-right-component\" id=\"header-notifications-container\">
            <div id=\"notif\" class=\"notification-center dropdown dropdown-clickable\">
  <button class=\"btn notification js-notification dropdown-toggle\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">notifications_none</i>
    <span id=\"notifications-total\" class=\"count hide\">0</span>
  </button>
  <div class=\"dropdown-menu dropdown-menu-right js-notifs_dropdown\">
    <div class=\"notifications\">
      <ul class=\"nav nav-tabs\" role=\"tablist\">
                          <li class=\"nav-item\">
            <a
              class=\"nav-link active\"
              id=\"orders-tab\"
              data-toggle=\"tab\"
              data-type=\"order\"
              href=\"#orders-notifications\"
              role=\"tab\"
            >
              Commandes<span id=\"_nb_new_orders_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"customers-tab\"
              data-toggle=\"tab\"
              data-type=\"customer\"
              href=\"#customers-notifications\"
              role=\"tab\"
            >
              Clients<span id=\"_nb_new_customers_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"messages-tab\"
              data-toggle=\"tab\"
              data-type=\"customer_message\"
              href=\"#messages-notifications\"
              role=\"tab\"
            >
              Messages<span id=\"_nb_new_messages_\"></span>
            </a>
          </li>
                        </ul>

      <!-- Tab panes -->
      <div class=\"tab-content\">
                          <div class=\"tab-pane active empty\" id=\"orders-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Pas de nouvelle commande pour le mome";
        // line 429
        echo "nt :(<br>
              Avez-vous consulté vos <strong><a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarts&action=filterOnlyAbandonedCarts&token=e5d31e1239e98d072b400434ca92d67d\">paniers abandonnés</a></strong> ?<br> Votre prochaine commande s'y trouve peut-être !
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"customers-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Aucun nouveau client pour l'instant :(<br>
              Êtes-vous actifs sur les réseaux sociaux en ce moment ?
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"messages-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Pas de nouveau message pour l'instant.<br>
              On dirait que vos clients sont satisfaits :)
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                        </div>
    </div>
  </div>
</div>

  <script type=\"text/html\" id=\"order-notification-template\">
    <a class=\"notif\" href='order_url'>
      #_id_order_ -
      de <strong>_customer_name_</strong> (_iso_code_)_carrier_
      <strong class=\"float-sm-right\">_total_paid_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"customer-notification-template\">
    <a class=\"notif\" href='customer_url'>
      #_id_customer_ - <strong>_customer_name_</strong>_company_ - enregistré le <strong>_date_add_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"message-notification-template\">
    <a class=\"notif\" href='message_url'>
    <span class=\"message-notification-status _status_\">
      <i class=\"material-icons\">fiber_manual_record</i> _status_
    </span>
      - <strong>_customer_name_</strong> (_company_) - <i class=\"material-icons\">access";
        // line 472
        echo "_time</i> _date_add_
    </a>
  </script>
          </div>
        
        <div class=\"component\" id=\"header-employee-container\">
          <div class=\"dropdown employee-dropdown\">
  <div class=\"rounded-circle person\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">account_circle</i>
  </div>
  <div class=\"dropdown-menu dropdown-menu-right\">
    <div class=\"employee-wrapper-avatar\">
      <div class=\"employee-top\">
        <span class=\"employee-avatar\"><img class=\"avatar rounded-circle\" src=\"http://localhost:8080/img/pr/default.jpg\" alt=\"Brandon Villanova\" /></span>
        <span class=\"employee_profile\">Ravi de vous revoir Brandon Villanova</span>
      </div>

      <a class=\"dropdown-item employee-link profile-link\" href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/1/edit?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">
      <i class=\"material-icons\">edit</i>
      <span>Votre profil</span>
    </a>
    </div>

    <p class=\"divider\"></p>

                  <a class=\"dropdown-item \" href=\"https://accounts.distribution.prestashop.net?utm_source=localhost%3A8080&utm_medium=back-office&utm_campaign=ps_accounts&utm_content=headeremployeedropdownlink\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">open_in_new</i> Gérer votre compte PrestaShop
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://www.prestashop.com/fr/formation?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=training-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">school</i> Formation
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://www.prestashop.com/fr/experts?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=expert-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">person_pin_circle</i> Trouver un expert
        </";
        // line 505
        echo "a>
                          <a class=\"dropdown-item ps_mbo\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?utm_mbo_source=menu-user-back-office&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g&utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=addons-fr\"  rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">extension</i> Marketplace Prestashop
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://help-center.prestashop.com/fr?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=help-center-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">help</i> Centre d'assistance
        </a>
                  <p class=\"divider\"></p>
            
    <a class=\"dropdown-item employee-link text-center\" id=\"header_logout\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLogin&amp;logout=1&amp;token=b7cdcdf32c0234bfbb8e1201e192a878\">
      <i class=\"material-icons d-lg-none\">power_settings_new</i>
      <span>Déconnexion</span>
    </a>
  </div>
</div>
        </div>
              </div>
    </nav>
  </header>

  <nav class=\"nav-bar d-none d-print-none d-md-block\">
  <span class=\"menu-collapse\" data-toggle-url=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/toggle-navigation?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">
    <i class=\"material-icons rtl-flip\">chevron_left</i>
    <i class=\"material-icons rtl-flip\">chevron_left</i>
  </span>

  <div class=\"nav-bar-overflow\">
      <div class=\"logo-container\">
          <a id=\"header_logo\" class=\"logo float-left\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></a>
          <span id=\"shop_version\" class=\"header-version\">8.2.2</span>
      </div>

      <ul class=\"main-menu\">
              
                                          
  ";
        // line 540
        echo "                  
          
            <li class=\"category-title\" data-submenu=\"138\" id=\"tab-HOME\">
                <span class=\"title\">Bienvenue</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"139\" id=\"subtab-AdminPsEditionBasicHomepageController\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-home\">home</i>
                      <span>
                      Accueil
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"1\" id=\"subtab-AdminDashboard\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminDashboard&amp;token=cdc5a31d64b9f6c4980b57515ca2fe66\" class=\"link\">
                      <i class=\"material-icons mi-trending_up\">trending_up</i>
                      <span>
                      Tableau de bord
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
           ";
        // line 576
        echo "                   
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"2\" id=\"tab-SELL\">
                <span class=\"title\">Vendre</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"3\" id=\"subtab-AdminParentOrders\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-shopping_basket\">shopping_basket</i>
                      <span>
                      Commandes
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-3\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"4\" id=\"subtab-AdminOrders\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Commandes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"5\" id=\"subtab-AdminInvoices\">
                           ";
        // line 613
        echo "     <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/invoices/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Factures
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"6\" id=\"subtab-AdminSlip\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/credit-slips/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Avoirs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"7\" id=\"subtab-AdminDeliverySlip\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/delivery-slips/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Bons de livraison
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"8\" id=\"subtab-AdminCarts\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarts&amp;token=e5d31e1239e98d072b400434ca92d67d\" class=\"link\"> Paniers
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
       ";
        // line 644
        echo "           
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"9\" id=\"subtab-AdminCatalog\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-store\">store</i>
                      <span>
                      Catalogue
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-9\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"10\" id=\"subtab-AdminProducts\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Produits
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"11\" id=\"subtab-AdminCategories\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Catégories
                                </a>
                              </li>

                                                                                  
";
        // line 675
        echo "                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"12\" id=\"subtab-AdminTracking\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/monitoring/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Suivi
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"13\" id=\"subtab-AdminParentAttributesGroups\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminAttributesGroups&amp;token=0586fcaff5b5e3d14998d8b3ba538ed7\" class=\"link\"> Attributs &amp; caractéristiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"16\" id=\"subtab-AdminParentManufacturers\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/brands/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Marques et fournisseurs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"19\" id=\"subtab-AdminAttachments\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/attachments/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6";
        // line 702
        echo "g\" class=\"link\"> Fichiers
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"20\" id=\"subtab-AdminParentCartRules\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\" class=\"link\"> Réductions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"23\" id=\"subtab-AdminStockManagement\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/stocks/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Stock
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"24\" id=\"subtab-AdminParentCustomer\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customers/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-account_circle\">account_circle</i>
                      <span>
                      Clients
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                      ";
        // line 735
        echo "                              keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-24\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"25\" id=\"subtab-AdminCustomers\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customers/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Clients
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"26\" id=\"subtab-AdminAddresses\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/addresses/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Adresses
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"28\" id=\"subtab-AdminParentCustomerThreads\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCustomerThreads&amp;token=7364cf85fb7f8d299d5c18643e4f49b6\" class=\"link\">
                      <i class=\"material-icons mi-chat\">chat</i>
                      <span>
                    ";
        // line 765
        echo "  SAV
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-28\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"29\" id=\"subtab-AdminCustomerThreads\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCustomerThreads&amp;token=7364cf85fb7f8d299d5c18643e4f49b6\" class=\"link\"> SAV
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"30\" id=\"subtab-AdminOrderMessage\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customer-service/order-messages/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Messages prédéfinis
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"31\" id=\"subtab-AdminReturn\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminReturn&amp;token=0afcf61d93fde7e62b138a42ffd6b6aa\" class=\"link\"> Retours produits
                     ";
        // line 793
        echo "           </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"32\" id=\"subtab-AdminStats\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics/legacy/stats?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-assessment\">assessment</i>
                      <span>
                      Statistiques
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-32\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"173\" id=\"subtab-AdminMetricsLegacyStatsController\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics/legacy/stats?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Statistiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"174\" id=\"subtab-AdminMetricsController\">
                                <a href";
        // line 825
        echo "=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> PrestaShop Metrics
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title link-active\" data-submenu=\"37\" id=\"tab-IMPROVE\">
                <span class=\"title\">Personnaliser</span>
            </li>

                              
                  
                                                      
                                                          
                  <li class=\"link-levelone has_submenu link-active open ul-open\" data-submenu=\"38\" id=\"subtab-AdminParentModulesSf\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Modules
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_up
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-38\" class=\"submenu panel-collapse\">
                                                                                                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"152\" id=\"subtab";
        // line 859
        echo "-AdminPsMboModuleParent\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Marketplace
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo link-active\" data-submenu=\"39\" id=\"subtab-AdminModulesSf\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Gestionnaire de modules 
                                </a>
                              </li>

                                                                                                                                                                                          </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"43\" id=\"subtab-AdminParentThemes\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsThemeCustoConfiguration&amp;token=a06b222043c90b8c8c0e4b6d39f078b6\" class=\"link\">
                      <i class=\"material-icons mi-desktop_mac\">desktop_mac</i>
                      <span>
                      Apparence
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                           ";
        // line 888
        echo "                   <ul id=\"collapse-43\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"126\" id=\"subtab-AdminThemesParent\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsThemeCustoConfiguration&amp;token=a06b222043c90b8c8c0e4b6d39f078b6\" class=\"link\"> Modules du thème
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"156\" id=\"subtab-AdminPsMboTheme\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/themes/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Catalogue de thèmes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"130\" id=\"subtab-AdminPsxDesignParentTab\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/improve/design/themes?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Personnalisation
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"45\" id=\"subtab-AdminParentMailTheme\">
      ";
        // line 917
        echo "                          <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/mail_theme/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Thème d&#039;e-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"47\" id=\"subtab-AdminCmsContent\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/cms-pages/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Pages
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"48\" id=\"subtab-AdminModulesPositions\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/modules/positions/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Positions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"49\" id=\"subtab-AdminImages\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminImages&amp;token=0297012a7ea2f2e34b7eb91b7467a4c4\" class=\"link\"> Images
                                </a>
                              </li>

                                                                                  
                              
                     ";
        // line 947
        echo "                                       
                              <li class=\"link-leveltwo\" data-submenu=\"118\" id=\"subtab-AdminLinkWidget\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/link-widget/list?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Liste de liens
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"177\" id=\"subtab-AdminParentCEContent\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEThemes&amp;token=a32fc4604f7336fb46c2138516217fc6\" class=\"link\">
                      <i class=\"material-icons mi-ce\">ce</i>
                      <span>
                      Creative Elements
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-177\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"178\" id=\"subtab-AdminCEThemes\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEThemes&amp;token=a32fc4604f7336fb46c2138516217fc6\" class=\"link\"> Constructeur de thème
                                </a>
     ";
        // line 976
        echo "                         </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"179\" id=\"subtab-AdminCEContent\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEContent&amp;token=2a0ba796ea09df432ebce82fd7509702\" class=\"link\"> Contenu n’importe où
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"180\" id=\"subtab-AdminCETemplates\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCETemplates&amp;token=f84d15c05949c870ecaed532d264e9a7\" class=\"link\"> Modèles enregistrés
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"181\" id=\"subtab-AdminParentCEFonts\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEFonts&amp;token=08fd9b2feeb26b0710f51ace2442afd4\" class=\"link\"> Polices &amp; Icônes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"184\" id=\"subtab-AdminCESettings\">
             ";
        // line 1006
        echo "                   <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCESettings&amp;token=cf142a9ce770d8d80d7743825befe849\" class=\"link\"> Réglages
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"50\" id=\"subtab-AdminParentShipping\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarriers&amp;token=1bc0b3dff044119c1079ac8dd7f4cded\" class=\"link\">
                      <i class=\"material-icons mi-local_shipping\">local_shipping</i>
                      <span>
                      Livraison
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-50\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"51\" id=\"subtab-AdminCarriers\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarriers&amp;token=1bc0b3dff044119c1079ac8dd7f4cded\" class=\"link\"> Transporteurs
                                </a>
                              </li>

                                                          ";
        // line 1035
        echo "                        
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"52\" id=\"subtab-AdminShipping\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/shipping/preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Préférences
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"53\" id=\"subtab-AdminParentPayment\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/payment_methods?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-payment\">payment</i>
                      <span>
                      Paiement
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-53\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"54\" id=\"subtab-AdminPayment\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/payment_methods?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Moye";
        // line 1064
        echo "ns de paiement
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"55\" id=\"subtab-AdminPaymentPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Préférences
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"56\" id=\"subtab-AdminInternational\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/localization/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-language\">language</i>
                      <span>
                      International
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-56\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"57\" id=\"subtab-AdminParentLocalization\">
  ";
        // line 1097
        echo "                              <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/localization/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Localisation
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"62\" id=\"subtab-AdminParentCountries\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/zones/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Zones géographiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"66\" id=\"subtab-AdminParentTaxes\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/taxes/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Taxes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"69\" id=\"subtab-AdminTranslations\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/translations/settings?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Traductions
                                </a>
                              </li>

                                                                              </ul>
                  ";
        // line 1126
        echo "                      </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"159\" id=\"subtab-Marketing\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsfacebookModule&amp;token=92ce73708505fe45a64f1f3c5213a444\" class=\"link\">
                      <i class=\"material-icons mi-campaign\">campaign</i>
                      <span>
                      Marketing
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-159\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"160\" id=\"subtab-AdminPsfacebookModule\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsfacebookModule&amp;token=92ce73708505fe45a64f1f3c5213a444\" class=\"link\"> Facebook &amp; Instagram
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"168\" id=\"subtab-AdminPsxMktgWithGoogleModule\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsxMktgWithGoogleModule&amp;token=e0349891085f";
        // line 1154
        echo "aab46dc78cb64977dddf\" class=\"link\"> Google
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"70\" id=\"tab-CONFIGURE\">
                <span class=\"title\">Configurer</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"140\" id=\"subtab-AdminPsEditionBasicSettingsController\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/settings?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Paramètres
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"71\" id=\"subtab-ShopParameters\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/preferences/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Paramètres de la ";
        // line 1193
        echo "boutique
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-71\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"72\" id=\"subtab-AdminParentPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/preferences/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Paramètres généraux
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"75\" id=\"subtab-AdminParentOrderPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/order-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Commandes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"78\" id=\"subtab-AdminPPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/product-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Produits
           ";
        // line 1221
        echo "                     </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"79\" id=\"subtab-AdminParentCustomerPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/customer-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Clients
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"83\" id=\"subtab-AdminParentStores\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/contacts/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Contact
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"86\" id=\"subtab-AdminParentMeta\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/seo-urls/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Trafic et SEO
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"89\" id=\"subtab-AdminParentSearchConf\">
                                <a";
        // line 1252
        echo " href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminSearchConf&amp;token=fa0c75650c1b8e1c15e1b5b0736bd622\" class=\"link\"> Rechercher
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"92\" id=\"subtab-AdminAdvancedParameters\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/system-information/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings_applications\">settings_applications</i>
                      <span>
                      Paramètres avancés
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-92\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"93\" id=\"subtab-AdminInformation\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/system-information/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Informations
                                </a>
                              </li>

                                                                                  
                ";
        // line 1282
        echo "              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"94\" id=\"subtab-AdminPerformance\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/performance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Performances
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"95\" id=\"subtab-AdminAdminPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/administration/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Administration
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"96\" id=\"subtab-AdminEmails\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/emails/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> E-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"97\" id=\"subtab-AdminImport\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/import/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Importer
                             ";
        // line 1310
        echo "   </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"98\" id=\"subtab-AdminParentEmployees\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Équipe
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"102\" id=\"subtab-AdminParentRequestSql\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/sql-requests/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Base de données
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"105\" id=\"subtab-AdminLogs\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/logs/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Logs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"106\" id=\"subtab-AdminWebservice\">
                                <a href=\"/admin775xjv1augggrxcdzkl";
        // line 1341
        echo "/index.php/configure/advanced/webservice-keys/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Webservice
                                </a>
                              </li>

                                                                                                                                                                                                                                                    
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"110\" id=\"subtab-AdminFeatureFlag\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/feature-flags/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Fonctionnalités nouvelles et expérimentales
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"111\" id=\"subtab-AdminParentSecurity\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/security/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Sécurité
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"144\" id=\"subtab-AdminKlaviyoPsConfig\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminKlaviyoPsConfig&amp;token=aa8be1e3c92a0479a38ae9c03465";
        // line 1368
        echo "5922\" class=\"link\">
                      <i class=\"material-icons mi-trending_up\">trending_up</i>
                      <span>
                      Klaviyo
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"171\" id=\"subtab-AdminPsAssistantSettings\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsAssistantSettings&amp;token=27ec2abb1bd7fbf937725e75d7073f4f\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Assistance By PrestaShop
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"186\" id=\"subtab-AdminParentLayerSlider\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSlider&amp;token=1f5e1f79556ad7472d0fd734657e0316\" class=\"link\">
                      <i class=\"material-icons mi-collections\">collections</i>
                      <s";
        // line 1400
        echo "pan>
                      Creative Slider
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-186\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"187\" id=\"subtab-AdminLayerSlider\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSlider&amp;token=1f5e1f79556ad7472d0fd734657e0316\" class=\"link\"> Diaporamas
                                </a>
                              </li>

                                                                                                                                        
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"189\" id=\"subtab-AdminLayerSliderRevisions\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderRevisions&amp;token=dfada4bb8d83094ee4e3a6b847f52cf5\" class=\"link\"> Révisions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"190\" id=\"subtab-AdminLayerSliderTransition\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?c";
        // line 1428
        echo "ontroller=AdminLayerSliderTransition&amp;token=c3eba98398f7288c546fd9f24200abae\" class=\"link\"> Effets de Transition
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"191\" id=\"subtab-AdminLayerSliderSkin\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderSkin&amp;token=78aeda60a0b3c457ef37731e6751849e\" class=\"link\"> Éditeur de skin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"192\" id=\"subtab-AdminLayerSliderStyle\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderStyle&amp;token=4056b2967b7ae3d2171d6f92f2953145\" class=\"link\"> Éditeur de CSS
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"116\" id=\"tab-DEFAULT\">
                <span class=\"title\">Détails</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"206\" id=\"subtab-AdminFaqParent\">
                    <a href=\"http://loc";
        // line 1465
        echo "alhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqCategory&amp;token=7c21c83d673af87265531f01839d4d8b\" class=\"link\">
                      <i class=\"material-icons mi-\"></i>
                      <span>
                      FAQ TechNova
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-206\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"207\" id=\"subtab-AdminFaqCategory\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqCategory&amp;token=7c21c83d673af87265531f01839d4d8b\" class=\"link\"> Catégories FAQ
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"208\" id=\"subtab-AdminFaqQuestion\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqQuestion&amp;token=eda2f15838f5a7dc6baf37823bcfff1a\" class=\"link\"> Questions / Réponses
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                  </ul>
  </div>
  
</nav>


<div class=\"heade";
        // line 1501
        echo "r-toolbar d-print-none\">
    
  <div class=\"container-fluid\">

    
      <nav aria-label=\"Breadcrumb\">
        <ol class=\"breadcrumb\">
                      <li class=\"breadcrumb-item\">Gestionnaire de modules </li>
          
                      <li class=\"breadcrumb-item active\">
              <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" aria-current=\"page\">Modules</a>
            </li>
                  </ol>
      </nav>
    

    <div class=\"title-row\">
      
          <h1 class=\"title\">
            Gestionnaire de modules          </h1>
      

      
        <div class=\"toolbar-icons\">
          <div class=\"wrapper\">
            
                                                          <a
                  class=\"btn btn-primary pointer\"                  id=\"page-header-desc-configuration-add_module\"
                  href=\"#\"                  title=\"Installer un module\"                  data-toggle=\"pstooltip\"
                  data-placement=\"bottom\"                                  >
                  <i class=\"material-icons\">cloud_upload</i>                  Installer un module
                </a>
                                      
            
                              <a class=\"btn btn-outline-secondary btn-help btn-sidebar\" href=\"#\"
                   title=\"Aide\"
                   data-toggle=\"sidebar\"
                   data-target=\"#right-sidebar\"
                   data-url=\"/admin775xjv1augggrxcdzkl/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Ffr%252Fdoc%252FAdminModules%253Fversion%253D8.2.2%2526country%253Dfr/Aide?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
                   id=\"product_form_open_help\"
                >
                  Aide
                </a>
                                    </div>
        </div>

      
    </div>
  </div>

  
      <div class=\"page-head-tabs\" id=\"head_tabs\">
      <ul class=";
        // line 1553
        echo "\"nav nav-pills\">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesManage\" class=\"nav-link tab active current\" data-submenu=\"40\">
                      Modules
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/alerts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesNotifications\" class=\"nav-link tab \" data-submenu=\"41\">
                      Alertes
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/updates?_token=03MZgC4IxP";
        // line 1571
        echo "3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesUpdates\" class=\"nav-link tab \" data-submenu=\"42\">
                      Mises à jour
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
    </div>
  
  <div class=\"btn-floating\">
    <button class=\"btn btn-primary collapsed\" data-toggle";
        // line 1582
        echo "=\"collapse\" data-target=\".btn-floating-container\" aria-expanded=\"false\">
      <i class=\"material-icons\">add</i>
    </button>
    <div class=\"btn-floating-container collapse\">
      <div class=\"btn-floating-menu\">
        
                              <a
              class=\"btn btn-floating-item   pointer\"              id=\"page-header-desc-floating-configuration-add_module\"
              href=\"#\"              title=\"Installer un module\"              data-toggle=\"pstooltip\"
              data-placement=\"bottom\"            >
              Installer un module
              <i class=\"material-icons\">cloud_upload</i>            </a>
                  
                              <a class=\"btn btn-floating-item btn-help btn-sidebar\" href=\"#\"
               title=\"Aide\"
               data-toggle=\"sidebar\"
               data-target=\"#right-sidebar\"
               data-url=\"/admin775xjv1augggrxcdzkl/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Ffr%252Fdoc%252FAdminModules%253Fversion%253D8.2.2%2526country%253Dfr/Aide?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
            >
              Aide
            </a>
                        </div>
    </div>
  </div>
  
</div>

<div id=\"main-div\">
          
      <div class=\"content-div  with-tabs\">

        <script>
  if (typeof window.mboCdc !== undefined && typeof window.mboCdc !== \"undefined\") {
    const renderModulesManagerMessage = window.mboCdc.renderModulesManagerMessage

    const context = {\"currency\":\"EUR\",\"iso_lang\":\"fr\",\"iso_code\":\"fr\",\"shop_version\":\"8.2.2\",\"shop_url\":\"http:\\/\\/localhost:8080\",\"shop_uuid\":\"49bf17a8-514c-43d7-bbdf-cbfface68e7a\",\"mbo_token\":\"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzaG9wX3VybCI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODA4MCIsInNob3BfdXVpZCI6IjQ5YmYxN2E4LTUxNGMtNDNkNy1iYmRmLWNiZmZhY2U2OGU3YSJ9.SSGVIdKsVDM99-eInGJsUgYvg-9Su1UfetUnAWh-PzQ\",\"mbo_version\":\"4.13.2\",\"mbo_reset_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/ma";
        // line 1617
        echo "nage\\/action\\/reset\\/ps_mbo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"user_id\":\"1\",\"admin_token\":\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"refresh_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php?controller=apiSecurityPsMbo&token=bc16912a49bbc146ff0beeedb9b31bbe\",\"installed_modules\":[{\"id\":0,\"name\":\"ps_customeraccountlinks\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.2.0\",\"config_url\":null},{\"id\":0,\"name\":\"statsbestsuppliers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.2\",\"config_url\":null},{\"id\":0,\"name\":\"technova_faq\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"gridhtml\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_bestsellers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.7\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_bestsellers?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestcategories\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_sharebuttons\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_sharebuttons?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_crossselling\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_crossselling?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psxdesign\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"ps_currencyselector\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"statscheckup\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":";
        echo "\"statssales\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.0\",\"config_url\":null},{\"id\":0,\"name\":\"contactform\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.4.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/contactform?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statspersonalinfos\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_shoppingcart\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_shoppingcart?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_categorytree\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_categorytree?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestmanufacturers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_imageslider\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.2.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_imageslider?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_searchbar\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.4\",\"config_url\":null},{\"id\":0,\"name\":\"productcomments\",\"status\":\"enabled__mobile_enabled\",\"version\":\"7.0.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/productcomments?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"gsitemap\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.4.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/gsitemap?_token=03MZgC4";
        echo "IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_customtext\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.2.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_customtext?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_checkpayment\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_checkpayment?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"layerslider\",\"status\":\"enabled__mobile_enabled\",\"version\":\"6.6.11\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/layerslider?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsnewsletter\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_cashondelivery\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_facetedsearch\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.0.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_facetedsearch?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_edition_basic\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.20\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_edition_basic?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_wirepayment\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.2.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_wirepayment?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestvouchers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":";
        echo "null},{\"id\":0,\"name\":\"ps_emailsubscription\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.8.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_emailsubscription?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_facebook\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.38.11\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_facebook?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_featuredproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.6\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_featuredproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_distributionapiclient\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"blockreassurance\",\"status\":\"enabled__mobile_enabled\",\"version\":\"5.1.4\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/blockreassurance?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsdata\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/statsdata?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psgdpr\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.4.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/psgdpr?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statscatalog\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_supplierlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.6\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1a";
        echo "ugggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_supplierlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_specials\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_specials?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_banner\",\"status\":\"enabled__mobile_disabled\",\"version\":\"2.1.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_banner?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"technova_hooks\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"ps_contactinfo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.3.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_contactinfo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statscarrier\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_eventbus\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.0.11\",\"config_url\":null},{\"id\":0,\"name\":\"gamification\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.6\",\"config_url\":null},{\"id\":0,\"name\":\"ps_brandlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_brandlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_languageselector\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"statsbestproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_checkout\",\"status\":\"enabled__mobile_en";
        echo "abled\",\"version\":\"8.4.4.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_checkout?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashtrends\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"pagesnotfound\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_newproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.5\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_newproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_mbo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.13.2\",\"config_url\":null},{\"id\":0,\"name\":\"statssearch\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.2\",\"config_url\":null},{\"id\":0,\"name\":\"ps_faviconnotificationbo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_faviconnotificationbo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_accounts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"7.2.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_accounts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"blockwishlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/blockwishlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashgoals\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_socialfollow\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.3.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\";
        echo "/manage\\/action\\/configure\\/ps_socialfollow?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"graphnvd3\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"statsstock\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"klaviyopsautomation\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.11.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/klaviyopsautomation?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_emailalerts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_emailalerts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psxmarketingwithgoogle\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.75.4\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/psxmarketingwithgoogle?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_linklist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"6.0.7\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_linklist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_categoryproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.8\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_categoryproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_metrics\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.1.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_metrics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psassistant\",\"status";
        echo "\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/psassistant?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"creativeelements\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.13.0\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/creativeelements?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestcustomers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_viewedproduct\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.2.5\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_viewedproduct?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_themecusto\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.2.5\",\"config_url\":null},{\"id\":0,\"name\":\"statsregistrations\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"statsproduct\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_googleanalytics\",\"status\":\"enabled__mobile_enabled\",\"version\":\"5.0.2\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_googleanalytics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_mainmenu\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.3.4\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_mainmenu?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psshipping\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.1.4\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/psshipping?_token=03MZgC4IxP3eraNBfR-q";
        echo "rIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_customersignin\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.5\",\"config_url\":null},{\"id\":0,\"name\":\"dashactivity\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_dataprivacy\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/ps_dataprivacy?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsforecast\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/configure\\/statsforecast?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"autoupgrade\",\"status\":\"uninstalled\",\"version\":\"7.6.3\",\"config_url\":null}],\"upgradable_modules\":[\"statsbestsuppliers\",\"ps_bestsellers\",\"statsbestcategories\",\"psxdesign\",\"statscheckup\",\"statssales\",\"statspersonalinfos\",\"ps_categorytree\",\"statsbestmanufacturers\",\"ps_imageslider\",\"productcomments\",\"gsitemap\",\"ps_customtext\",\"statsnewsletter\",\"ps_facetedsearch\",\"ps_edition_basic\",\"ps_wirepayment\",\"statsbestvouchers\",\"ps_emailsubscription\",\"ps_facebook\",\"ps_featuredproducts\",\"ps_distributionapiclient\",\"statscatalog\",\"ps_supplierlist\",\"dashproducts\",\"statscarrier\",\"ps_eventbus\",\"ps_brandlist\",\"statsbestproducts\",\"ps_checkout\",\"pagesnotfound\",\"ps_newproducts\",\"ps_mbo\",\"statssearch\",\"ps_faviconnotificationbo\",\"ps_accounts\",\"dashgoals\",\"ps_socialfollow\",\"statsstock\",\"klaviyopsautomation\",\"psxmarketingwithgoogle\",\"ps_categoryproducts\",\"statsbestcustomers\",\"ps_viewedproduct\",\"statsregistrations\",\"statsproduct\",\"ps_googleanalytics\",\"ps_mainmenu\",\"psshipping\",\"statsforecast\"],\"accounts_user_id\":null,\"accounts_shop_id\":null,\"accounts_token\":\"\",\"accounts_shop_token\":\"\",\"accounts_component_loaded\":false,\"module_manager_updates_tab_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/imp";
        echo "rove\\/modules\\/updates?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"module_catalog_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/modules\\/mbo\\/modules\\/catalog\\/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"theme_catalog_url\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/modules\\/mbo\\/themes\\/catalog\\/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"php_version\":\"8.2.30\",\"shop_creation_date\":\"2026-04-19\",\"shop_business_sector_id\":null,\"shop_business_sector\":null,\"actions_token\":\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"actions_url\":{\"install\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/install\\/:module?id=_module_id_&source=_download_url_&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"uninstall\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/uninstall\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"delete\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/delete\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"enable\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/enable\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"disable\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/disable\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"reset\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/reset\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"upgrade\":\"http:\\/\\/localhost:8080\\/admin775xjv1augggrxcdzkl\\/index.php\\/improve\\/modules\\/manage\\/action\\/upgrade\\/:module?id=_module_id_&source=_download_url_&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},\"prestaShop_controller_class_name\":\"AdminModulesManage\"};

    renderModulesManagerMessage(co";
        // line 1619
        echo "ntext, '#module-manager-message-cdc-container')
  }
</script>
<div class=\"module-manager-message-wrapper cdc-container\" id=\"module-manager-message-cdc-container\" data-error-path=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/cdc_error?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></div>


                                                        
        <div id=\"ajax_confirmation\" class=\"alert alert-success\" style=\"display: none;\"></div>
<div id=\"content-message-box\"></div>


  ";
        // line 1630
        $this->displayBlock('content_header', $context, $blocks);
        $this->displayBlock('content', $context, $blocks);
        $this->displayBlock('content_footer', $context, $blocks);
        $this->displayBlock('sidebar_right', $context, $blocks);
        echo "

        

      </div>
    </div>

  <div id=\"non-responsive\" class=\"js-non-responsive\">
  <h1>Oh non !</h1>
  <p class=\"mt-3\">
    La version mobile de cette page n'est pas encore disponible.
  </p>
  <p class=\"mt-2\">
    Cette page n'est pas encore disponible sur mobile, merci de la consulter sur ordinateur.
  </p>
  <p class=\"mt-2\">
    Merci.
  </p>
  <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"btn btn-primary py-1 mt-3\">
    <i class=\"material-icons rtl-flip\">arrow_back</i>
    Précédent
  </a>
</div>
  <div class=\"mobile-layer\"></div>

      <div id=\"footer\" class=\"bootstrap\">
    
</div>
  

      <div class=\"bootstrap\">
      
    </div>
  
";
        // line 1664
        $this->displayBlock('javascripts', $context, $blocks);
        $this->displayBlock('extra_javascripts', $context, $blocks);
        $this->displayBlock('translate_javascripts', $context, $blocks);
        echo "</body>";
        echo "
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 168
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_extra_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 1630
    public function block_content_header($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_content_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_footer"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_footer"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_sidebar_right($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "sidebar_right"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "sidebar_right"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 1664
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_extra_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function block_translate_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "translate_javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "translate_javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "__string_template__a6647abc4b2f12a2effab389ba8f5743";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  1956 => 1664,  1887 => 1630,  1852 => 168,  1837 => 1664,  1797 => 1630,  1784 => 1619,  1771 => 1617,  1734 => 1582,  1721 => 1571,  1701 => 1553,  1647 => 1501,  1609 => 1465,  1570 => 1428,  1540 => 1400,  1506 => 1368,  1477 => 1341,  1444 => 1310,  1414 => 1282,  1382 => 1252,  1349 => 1221,  1319 => 1193,  1278 => 1154,  1248 => 1126,  1217 => 1097,  1182 => 1064,  1151 => 1035,  1120 => 1006,  1088 => 976,  1057 => 947,  1025 => 917,  994 => 888,  963 => 859,  927 => 825,  893 => 793,  863 => 765,  831 => 735,  796 => 702,  767 => 675,  734 => 644,  701 => 613,  662 => 576,  624 => 540,  587 => 505,  552 => 472,  507 => 429,  452 => 376,  408 => 334,  367 => 295,  328 => 258,  309 => 241,  269 => 203,  229 => 168,  197 => 138,  147 => 90,  127 => 72,  94 => 41,  52 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{{ '<!DOCTYPE html>
<html lang=\"fr\">
<head>
  <meta charset=\"utf-8\">
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
<meta name=\"apple-mobile-web-app-capable\" content=\"yes\">
<meta name=\"robots\" content=\"NOFOLLOW, NOINDEX\">

<link rel=\"icon\" type=\"image/x-icon\" href=\"/img/favicon.ico\" />
<link rel=\"apple-touch-icon\" href=\"/img/app_icon.png\" />

<title>Gestionnaire de modules • TechNova</title>

  <script type=\"text/javascript\">
    var help_class_name = \\'AdminModulesManage\\';
    var iso_user = \\'fr\\';
    var lang_is_rtl = \\'0\\';
    var full_language_code = \\'fr\\';
    var full_cldr_language_code = \\'fr-FR\\';
    var country_iso_code = \\'FR\\';
    var _PS_VERSION_ = \\'8.2.2\\';
    var roundMode = 2;
    var youEditFieldFor = \\'\\';
        var new_order_msg = \\'Une nouvelle commande a été passée sur votre boutique.\\';
    var order_number_msg = \\'Numéro de commande : \\';
    var total_msg = \\'Total : \\';
    var from_msg = \\'Du \\';
    var see_order_msg = \\'Afficher cette commande\\';
    var new_customer_msg = \\'Un nouveau client s\\\\\\'est inscrit sur votre boutique.\\';
    var customer_name_msg = \\'Nom du client : \\';
    var new_msg = \\'Un nouveau message a été posté sur votre boutique.\\';
    var see_msg = \\'Lire le message\\';
    var token = \\'c7ae27e10ce577045cb5ab7b0a8c16d5\\';
    var currentIndex = \\'index.php?controller=AdminModulesManage\\';
    var employee_token = \\'d840ed0bd20793484220f904c05e2c2a\\';
    var choose_language_translate = \\'Choisissez la langue :\\';
    var default_language = \\'1\\';
    var admin_modules_link = \\'/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\\';
    var admin_notification_get_link = \\'/admin775xjv1augggrxcdzkl/index.php/common/notifications?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\\';
    var admin_notification_push_link = adminNotificationPushLink = \\'/admin775xjv1augggrxcdzkl/index.php/common/notifications/ack?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\\';
    var tab_mo' | raw }}{{ 'dules_list = \\'\\';
    var update_success_msg = \\'Mise à jour réussie\\';
    var search_product_msg = \\'Rechercher un produit\\';
  </script>



<link
      rel=\"preload\"
      href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/2d8017489da689caedc1.preload..woff2\"
      as=\"font\"
      crossorigin
    >
      <link href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/create_product_default_theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/theme.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"https://unpkg.com/@prestashopcorp/edition-reskin/dist/back.min.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/chosen/jquery.chosen.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/js/jquery/plugins/fancybox/jquery.fancybox.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/blockwishlist/public/backoffice.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/admin775xjv1augggrxcdzkl/themes/default/css/vendor/nv.d3.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/klaviyopsautomation/dist/css/klaviyops-admin-global.b13cfc23.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/module-catalog.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/connection-toolbar.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_mbo/views/css/cdc-error-templating.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/psxdesign/views/css/admin/dashboard-notification.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/ps_facebook/views/css/admin/menu.css\" rel=\"stylesheet\" type=\"text/css\"/>
      <link href=\"/modules/psxmarketingwithgoogle/views/css/admin/menu.css\" rel=\"stylesheet\" type=\"text/css\"/>
  
  <script type=\"text/javascript\">
var baseAdminDir = \"\\\\/admin775xjv1augggrxcdzkl\\\\/\";
var baseDir = \"\\\\/\";
var changeFormLanguageUrl = \"\\\\/admin77' | raw }}{{ '5xjv1augggrxcdzkl\\\\/index.php\\\\/configure\\\\/advanced\\\\/employees\\\\/change-form-language?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\";
var currency = {\"iso_code\":\"EUR\",\"sign\":\"\\\\u20ac\",\"name\":\"Euro\",\"format\":null};
var currency_specifications = {\"symbol\":[\",\",\"\\\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"currencyCode\":\"EUR\",\"currencySymbol\":\"\\\\u20ac\",\"numberSymbols\":[\",\",\"\\\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.00\\\\u00a0\\\\u00a4\",\"negativePattern\":\"-#,##0.00\\\\u00a0\\\\u00a4\",\"maxFractionDigits\":2,\"minFractionDigits\":2,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var number_specifications = {\"symbol\":[\",\",\"\\\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"numberSymbols\":[\",\",\"\\\\u202f\",\";\",\"%\",\"-\",\"+\",\"E\",\"\\\\u00d7\",\"\\\\u2030\",\"\\\\u221e\",\"NaN\"],\"positivePattern\":\"#,##0.###\",\"negativePattern\":\"-#,##0.###\",\"maxFractionDigits\":3,\"minFractionDigits\":0,\"groupingUsed\":true,\"primaryGroupSize\":3,\"secondaryGroupSize\":3};
var prestashop = {\"debug\":true};
var ps_edition_basic_favicon = \"\\\\/modules\\\\/ps_edition_basic\\\\/views\\\\/favicon.png\";
var psxDesignUpdateNotification = \"\\\\n<div class=\\\\\"psxdesign-notification\\\\\">\\\\n  1\\\\n<\\\\/div>\\\\n\";
var show_new_customers = \"1\";
var show_new_messages = \"1\";
var show_new_orders = \"1\";
</script>
<script type=\"text/javascript\" src=\"/modules/ps_edition_basic/views/js/favicon.js\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/main.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/jquery.chosen.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/fancybox/jquery.fancybox.js\"></script>
<script type=\"text/javascript\" src=\"/js/admin.js?v=8.2.2\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/new-theme/public/cldr.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/js/tools.js?v=8.2.2\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxc' | raw }}{{ 'dzkl/themes/new-theme/public/create_product.bundle.js\"></script>
<script type=\"text/javascript\" src=\"/modules/blockwishlist/public/vendors.js\"></script>
<script type=\"text/javascript\" src=\"/modules/gamification/views/js/gamification_bt.js\"></script>
<script type=\"text/javascript\" src=\"/js/vendor/d3.v3.min.js\"></script>
<script type=\"text/javascript\" src=\"/admin775xjv1augggrxcdzkl/themes/default/js/vendor/nv.d3.min.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_emailalerts/js/admin/ps_emailalerts.js\"></script>
<script type=\"text/javascript\" src=\"/js/jquery/plugins/growl/jquery.growl.js?v=4.13.2\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/connection-toolbar.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/cdc-error-templating.js\"></script>
<script type=\"text/javascript\" src=\"https://assets.prestashop3.com/dst/mbo/v1/mbo-cdc.umd.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_mbo/views/js/recommended-modules.js?v=4.13.2\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/favico.js\"></script>
<script type=\"text/javascript\" src=\"/modules/ps_faviconnotificationbo/views/js/ps_faviconnotificationbo.js\"></script>

  <style>
i.mi-ce {
\tfont-size: 14px !important;
}
i.icon-AdminParentCEContent, i.mi-ce {
\tposition: relative;
\theight: 1em;
\twidth: 1.2857em;
\t-webkit-text-fill-color: transparent;
}
i.icon-AdminParentCEContent::before, i.mi-ce::before,
i.icon-AdminParentCEContent::after, i.mi-ce::after {
\tcontent: \\'\\';
\tposition: absolute;
\tmargin: 0;
\tleft: .2143em;
\ttop: 0;
\twidth: .9286em;
\theight: .6428em;
\tborder-width: .2143em 0;
\tborder-style: solid;
\tborder-color: currentColor;
\tbox-sizing: content-box;
}
i.icon-AdminParentCEContent::after, i.mi-ce::after {
\ttop: .4286em;
\twidth: .6428em;
\theight: 0;
\tborder-width: .2143em 0 0;
}
.ps-bo-rebrand i.icon-AdminParentCEContent,
.ps-bo-rebrand i.material-icons.mi-ce {
\twidth: 24px;
\tborder: solid transparent;
' | raw }}{{ '\tborder-width: 0 2px;
\tbox-sizing: border-box;
}
#maintab-AdminParentCreativeElements, #subtab-AdminParentCreativeElements {
\tdisplay: none;
}
</style>
<script type=\"module\" src=\"/modules/psxdesign/views/js/upgrade-notification.js\"></script>
<script>
            var admin_gamification_ajax_url = \"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php?controller=AdminGamification&token=ac0555c44db5a9cbaa65b1d9acd27661\";
            var current_id_tab = 40;
        </script>    <script>
        window.userLocale  = \\'fr\\';
        window.userflow_id = \\'ct_55jfryadgneorc45cjqxpbf6o4\\';
    </script>
    <script type=\"module\" src=\"https://unpkg.com/@prestashopcorp/smb-edition-homepage/dist/assets/index.js\"></script><script>
  if (undefined !== ps_faviconnotificationbo) {
    ps_faviconnotificationbo.initialize({
      backgroundColor: \\'#DF0067\\',
      textColor: \\'#FFFFFF\\',
      notificationGetUrl: \\'/admin775xjv1augggrxcdzkl/index.php/common/notifications?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\\',
      CHECKBOX_ORDER: 1,
      CHECKBOX_CUSTOMER: 1,
      CHECKBOX_MESSAGE: 1,
      timer: 120000, // Refresh every 2 minutes
    });
  }
</script>


' | raw }}{% block stylesheets %}{% endblock %}{% block extra_stylesheets %}{% endblock %}</head>{{ '

<body
  class=\"lang-fr adminmodulesmanage developer-mode\"
  data-base-url=\"/admin775xjv1augggrxcdzkl/index.php\"  data-token=\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">

  <header id=\"header\" class=\"d-print-none\">

    <nav id=\"header_infos\" class=\"main-header\">
      <button class=\"btn btn-primary-reverse onclick btn-lg unbind ajax-spinner\"></button>

            <i class=\"material-icons js-mobile-menu\">menu</i>
      <a id=\"header_logo\" class=\"logo float-left\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></a>
      <span id=\"shop_version\">8.2.2</span>

      <div class=\"component\" id=\"quick-access-container\">
        <div class=\"dropdown quick-accesses\">
  <button class=\"btn btn-link btn-sm dropdown-toggle\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" id=\"quick_select\">
    Accès rapide
  </button>
  <div class=\"dropdown-menu\">
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/orders?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Commandes\"
      >Commandes</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=23476048023fefda87ce3ebccde686ff\"
                 data-item=\"Évaluation du catalogue\"
      >Évaluation du catalogue</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Modules installés\"
      >Modules installés</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\"
                 data-ite' | raw }}{{ 'm=\"Nouveau bon de réduction\"
      >Nouveau bon de réduction</a>
          <a class=\"dropdown-item quick-row-link new-product-button\"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products-v2/create?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Nouveau produit\"
      >Nouveau produit</a>
          <a class=\"dropdown-item quick-row-link \"
         href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories/new?token=8a5c41a717b68e8309f09049cae7c692\"
                 data-item=\"Nouvelle catégorie\"
      >Nouvelle catégorie</a>
        <div class=\"dropdown-divider\"></div>
          <a id=\"quick-add-link\"
        class=\"dropdown-item js-quick-link\"
        href=\"#\"
        data-rand=\"189\"
        data-icon=\"icon-AdminModulesSf\"
        data-method=\"add\"
        data-url=\"index.php/improve/modules/manage?-qrIoX0EUn5aioFQadY1LET6g\"
        data-post-link=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\"
        data-prompt-text=\"Veuillez nommer ce raccourci :\"
        data-link=\"Modules - Liste\"
      >
        <i class=\"material-icons\">add_circle</i>
        Ajouter la page actuelle à l\\'accès rapide
      </a>
        <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\">
      <i class=\"material-icons\">settings</i>
      Gérez vos accès rapides
    </a>
  </div>
</div>
      </div>
      <div class=\"component component-search\" id=\"header-search-container\">
        <div class=\"component-search-body\">
          <div class=\"component-search-top\">
            <form id=\"header_search\"
      class=\"bo_search_form dropdown-form js-dropdown-form collapsed\"
      method=\"post\"
      action=\"/admin775xjv1augggrxcdzkl/index.php?controller=AdminSearch&amp;token=7590517484c37d2d8b1a74976' | raw }}{{ '86f3aba\"
      role=\"search\">
  <input type=\"hidden\" name=\"bo_search_type\" id=\"bo_search_type\" class=\"js-search-type\" />
    <div class=\"input-group\">
    <input type=\"text\" class=\"form-control js-form-search\" id=\"bo_query\" name=\"bo_query\" value=\"\" placeholder=\"Rechercher (ex. : référence produit, nom du client, etc.)\" aria-label=\"Barre de recherche\">
    <div class=\"input-group-append\">
      <button type=\"button\" class=\"btn btn-outline-secondary dropdown-toggle js-dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
        Partout
      </button>
      <div class=\"dropdown-menu js-items-list\">
        <a class=\"dropdown-item\" data-item=\"Partout\" href=\"#\" data-value=\"0\" data-placeholder=\"Que souhaitez-vous trouver ?\" data-icon=\"icon-search\"><i class=\"material-icons\">search</i> Partout</a>
        <div class=\"dropdown-divider\"></div>
        <a class=\"dropdown-item\" data-item=\"Catalogue\" href=\"#\" data-value=\"1\" data-placeholder=\"Nom du produit, référence, etc.\" data-icon=\"icon-book\"><i class=\"material-icons\">store_mall_directory</i> Catalogue</a>
        <a class=\"dropdown-item\" data-item=\"Clients par nom\" href=\"#\" data-value=\"2\" data-placeholder=\"Nom\" data-icon=\"icon-group\"><i class=\"material-icons\">group</i> Clients par nom</a>
        <a class=\"dropdown-item\" data-item=\"Clients par adresse IP\" href=\"#\" data-value=\"6\" data-placeholder=\"123.45.67.89\" data-icon=\"icon-desktop\"><i class=\"material-icons\">desktop_mac</i> Clients par adresse IP</a>
        <a class=\"dropdown-item\" data-item=\"Commandes\" href=\"#\" data-value=\"3\" data-placeholder=\"ID commande\" data-icon=\"icon-credit-card\"><i class=\"material-icons\">shopping_basket</i> Commandes</a>
        <a class=\"dropdown-item\" data-item=\"Factures\" href=\"#\" data-value=\"4\" data-placeholder=\"Numéro de facture\" data-icon=\"icon-book\"><i class=\"material-icons\">book</i> Factures</a>
        <a class=\"dropdown-item\" data-item=\"Paniers\" href=\"#\" data-value=\"5\" data-placeholder=\"ID panier\" data-' | raw }}{{ 'icon=\"icon-shopping-cart\"><i class=\"material-icons\">shopping_cart</i> Paniers</a>
        <a class=\"dropdown-item\" data-item=\"Modules\" href=\"#\" data-value=\"7\" data-placeholder=\"Nom du module\" data-icon=\"icon-puzzle-piece\"><i class=\"material-icons\">extension</i> Modules</a>
      </div>
      <button class=\"btn btn-primary\" type=\"submit\"><span class=\"d-none\">RECHERCHE</span><i class=\"material-icons\">search</i></button>
    </div>
  </div>
</form>

<script type=\"text/javascript\">
 \$(document).ready(function(){
    \$(\\'#bo_query\\').one(\\'click\\', function() {
    \$(this).closest(\\'form\\').removeClass(\\'collapsed\\');
  });
});
</script>
            <button class=\"component-search-cancel d-none\">Annuler</button>
          </div>

          <div class=\"component-search-quickaccess d-none\">
  <p class=\"component-search-title\">Accès rapide</p>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/orders?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Commandes\"
    >Commandes</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminStats&amp;module=statscheckup&amp;token=23476048023fefda87ce3ebccde686ff\"
             data-item=\"Évaluation du catalogue\"
    >Évaluation du catalogue</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Modules installés\"
    >Modules installés</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;addcart_rule&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\"
             data-item=\"Nouveau bon de réduction\"
    >Nouveau bon de réduction</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/i' | raw }}{{ 'ndex.php/sell/catalog/products-v2/create?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Nouveau produit\"
    >Nouveau produit</a>
      <a class=\"dropdown-item quick-row-link\"
       href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories/new?token=8a5c41a717b68e8309f09049cae7c692\"
             data-item=\"Nouvelle catégorie\"
    >Nouvelle catégorie</a>
    <div class=\"dropdown-divider\"></div>
      <a id=\"quick-add-link\"
      class=\"dropdown-item js-quick-link\"
      href=\"#\"
      data-rand=\"117\"
      data-icon=\"icon-AdminModulesSf\"
      data-method=\"add\"
      data-url=\"index.php/improve/modules/manage?-qrIoX0EUn5aioFQadY1LET6g\"
      data-post-link=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\"
      data-prompt-text=\"Veuillez nommer ce raccourci :\"
      data-link=\"Modules - Liste\"
    >
      <i class=\"material-icons\">add_circle</i>
      Ajouter la page actuelle à l\\'accès rapide
    </a>
    <a id=\"quick-manage-link\" class=\"dropdown-item\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminQuickAccesses&token=736605860a6e858ea9ceed8652cb675b\">
    <i class=\"material-icons\">settings</i>
    Gérez vos accès rapides
  </a>
</div>
        </div>

        <div class=\"component-search-background d-none\"></div>
      </div>

              <div class=\"component hide-mobile-sm\" id=\"header-debug-mode-container\">
          <a class=\"link shop-state\"
             id=\"debug-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
             data-html=\"true\"
             title=\"<p class=&quot;text-left&quot;><strong>Votre boutique est en mode debug.</strong></p><p class=&quot;text-left&quot;>Tous les messages et erreurs PHP sont affichés. Lorsque vous n&#039;en avez plus besoin, &lt;strong&gt;désactivez&lt;/strong&gt; ce mode.</p>\"
             href=\"/admin775xjv1augggrxcdzkl/index.php' | raw }}{{ '/configure/advanced/performance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
          >
            <i class=\"material-icons\">bug_report</i>
            <span>Mode debug</span>
          </a>
        </div>
      
                      <div class=\"component hide-mobile-sm\" id=\"header-maintenance-mode-container\">
          <a class=\"link shop-state\"
             id=\"maintenance-mode\"
             data-toggle=\"pstooltip\"
             data-placement=\"bottom\"
             data-html=\"true\"
             title=\"          &lt;p class=&quot;text-left text-nowrap&quot;&gt;
            &lt;strong&gt;Votre boutique est en mode maintenance.&lt;/strong&gt;
          &lt;/p&gt;
          &lt;p class=&quot;text-left&quot;&gt;
              Vos visiteurs et clients ne peuvent pas accéder à votre boutique lorsque le mode maintenance est activé.
          &lt;/p&gt;
          &lt;p class=&quot;text-left&quot;&gt;
              Pour gérer les paramètres de maintenance, rendez-vous sur la page Paramètres de la boutique &amp;gt; Paramètres généraux &amp;gt; Maintenance.
          &lt;/p&gt;
                      &lt;p class=&quot;text-left&quot;&gt;
              Les administrateurs peuvent accéder au front-office de la boutique sans que leur adresse IP ne soit enregistrée.
            &lt;/p&gt;
                  \"
             href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/maintenance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
          >
            <i class=\"material-icons\"
              style=\"color: var(--green);\"
            >build</i>
            <span>Mode maintenance</span>
          </a>
        </div>
      
      <div class=\"header-right\">
                  <div class=\"component\" id=\"header-shop-list-container\">
              <div class=\"shop-list\">
    <a class=\"link\" id=\"header_shopname\" href=\"http://localhost:8080/\" target= \"_blank\">
      <i class=\"material-icons\">visibility</i>
      <span>Voir ma boutique</span>
    </a>
  </div>' | raw }}{{ '
          </div>
                          <div class=\"component header-right-component\" id=\"header-notifications-container\">
            <div id=\"notif\" class=\"notification-center dropdown dropdown-clickable\">
  <button class=\"btn notification js-notification dropdown-toggle\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">notifications_none</i>
    <span id=\"notifications-total\" class=\"count hide\">0</span>
  </button>
  <div class=\"dropdown-menu dropdown-menu-right js-notifs_dropdown\">
    <div class=\"notifications\">
      <ul class=\"nav nav-tabs\" role=\"tablist\">
                          <li class=\"nav-item\">
            <a
              class=\"nav-link active\"
              id=\"orders-tab\"
              data-toggle=\"tab\"
              data-type=\"order\"
              href=\"#orders-notifications\"
              role=\"tab\"
            >
              Commandes<span id=\"_nb_new_orders_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"customers-tab\"
              data-toggle=\"tab\"
              data-type=\"customer\"
              href=\"#customers-notifications\"
              role=\"tab\"
            >
              Clients<span id=\"_nb_new_customers_\"></span>
            </a>
          </li>
                                    <li class=\"nav-item\">
            <a
              class=\"nav-link \"
              id=\"messages-tab\"
              data-toggle=\"tab\"
              data-type=\"customer_message\"
              href=\"#messages-notifications\"
              role=\"tab\"
            >
              Messages<span id=\"_nb_new_messages_\"></span>
            </a>
          </li>
                        </ul>

      <!-- Tab panes -->
      <div class=\"tab-content\">
                          <div class=\"tab-pane active empty\" id=\"orders-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Pas de nouvelle commande pour le mome' | raw }}{{ 'nt :(<br>
              Avez-vous consulté vos <strong><a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarts&action=filterOnlyAbandonedCarts&token=e5d31e1239e98d072b400434ca92d67d\">paniers abandonnés</a></strong> ?<br> Votre prochaine commande s\\'y trouve peut-être !
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"customers-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Aucun nouveau client pour l\\'instant :(<br>
              Êtes-vous actifs sur les réseaux sociaux en ce moment ?
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                                    <div class=\"tab-pane  empty\" id=\"messages-notifications\" role=\"tabpanel\">
            <p class=\"no-notification\">
              Pas de nouveau message pour l\\'instant.<br>
              On dirait que vos clients sont satisfaits :)
            </p>
            <div class=\"notification-elements\"></div>
          </div>
                        </div>
    </div>
  </div>
</div>

  <script type=\"text/html\" id=\"order-notification-template\">
    <a class=\"notif\" href=\\'order_url\\'>
      #_id_order_ -
      de <strong>_customer_name_</strong> (_iso_code_)_carrier_
      <strong class=\"float-sm-right\">_total_paid_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"customer-notification-template\">
    <a class=\"notif\" href=\\'customer_url\\'>
      #_id_customer_ - <strong>_customer_name_</strong>_company_ - enregistré le <strong>_date_add_</strong>
    </a>
  </script>

  <script type=\"text/html\" id=\"message-notification-template\">
    <a class=\"notif\" href=\\'message_url\\'>
    <span class=\"message-notification-status _status_\">
      <i class=\"material-icons\">fiber_manual_record</i> _status_
    </span>
      - <strong>_customer_name_</strong> (_company_) - <i class=\"material-icons\">access' | raw }}{{ '_time</i> _date_add_
    </a>
  </script>
          </div>
        
        <div class=\"component\" id=\"header-employee-container\">
          <div class=\"dropdown employee-dropdown\">
  <div class=\"rounded-circle person\" data-toggle=\"dropdown\">
    <i class=\"material-icons\">account_circle</i>
  </div>
  <div class=\"dropdown-menu dropdown-menu-right\">
    <div class=\"employee-wrapper-avatar\">
      <div class=\"employee-top\">
        <span class=\"employee-avatar\"><img class=\"avatar rounded-circle\" src=\"http://localhost:8080/img/pr/default.jpg\" alt=\"Brandon Villanova\" /></span>
        <span class=\"employee_profile\">Ravi de vous revoir Brandon Villanova</span>
      </div>

      <a class=\"dropdown-item employee-link profile-link\" href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/1/edit?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">
      <i class=\"material-icons\">edit</i>
      <span>Votre profil</span>
    </a>
    </div>

    <p class=\"divider\"></p>

                  <a class=\"dropdown-item \" href=\"https://accounts.distribution.prestashop.net?utm_source=localhost%3A8080&utm_medium=back-office&utm_campaign=ps_accounts&utm_content=headeremployeedropdownlink\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">open_in_new</i> Gérer votre compte PrestaShop
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://www.prestashop.com/fr/formation?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=training-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">school</i> Formation
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://www.prestashop.com/fr/experts?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=expert-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">person_pin_circle</i> Trouver un expert
        </' | raw }}{{ 'a>
                          <a class=\"dropdown-item ps_mbo\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?utm_mbo_source=menu-user-back-office&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g&utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=addons-fr\"  rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">extension</i> Marketplace Prestashop
        </a>
                          <a class=\"dropdown-item ps_mbo\" href=\"https://help-center.prestashop.com/fr?utm_source=back-office&utm_medium=menu&utm_content=download8_2&utm_campaign=help-center-fr\"  target=\"_blank\" rel=\"noopener noreferrer nofollow\">
            <i class=\"material-icons\">help</i> Centre d\\'assistance
        </a>
                  <p class=\"divider\"></p>
            
    <a class=\"dropdown-item employee-link text-center\" id=\"header_logout\" href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLogin&amp;logout=1&amp;token=b7cdcdf32c0234bfbb8e1201e192a878\">
      <i class=\"material-icons d-lg-none\">power_settings_new</i>
      <span>Déconnexion</span>
    </a>
  </div>
</div>
        </div>
              </div>
    </nav>
  </header>

  <nav class=\"nav-bar d-none d-print-none d-md-block\">
  <span class=\"menu-collapse\" data-toggle-url=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/toggle-navigation?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\">
    <i class=\"material-icons rtl-flip\">chevron_left</i>
    <i class=\"material-icons rtl-flip\">chevron_left</i>
  </span>

  <div class=\"nav-bar-overflow\">
      <div class=\"logo-container\">
          <a id=\"header_logo\" class=\"logo float-left\" href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></a>
          <span id=\"shop_version\" class=\"header-version\">8.2.2</span>
      </div>

      <ul class=\"main-menu\">
              
                                          
  ' | raw }}{{ '                  
          
            <li class=\"category-title\" data-submenu=\"138\" id=\"tab-HOME\">
                <span class=\"title\">Bienvenue</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"139\" id=\"subtab-AdminPsEditionBasicHomepageController\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-home\">home</i>
                      <span>
                      Accueil
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"1\" id=\"subtab-AdminDashboard\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminDashboard&amp;token=cdc5a31d64b9f6c4980b57515ca2fe66\" class=\"link\">
                      <i class=\"material-icons mi-trending_up\">trending_up</i>
                      <span>
                      Tableau de bord
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
           ' | raw }}{{ '                   
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"2\" id=\"tab-SELL\">
                <span class=\"title\">Vendre</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"3\" id=\"subtab-AdminParentOrders\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-shopping_basket\">shopping_basket</i>
                      <span>
                      Commandes
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-3\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"4\" id=\"subtab-AdminOrders\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Commandes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"5\" id=\"subtab-AdminInvoices\">
                           ' | raw }}{{ '     <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/invoices/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Factures
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"6\" id=\"subtab-AdminSlip\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/credit-slips/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Avoirs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"7\" id=\"subtab-AdminDeliverySlip\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/orders/delivery-slips/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Bons de livraison
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"8\" id=\"subtab-AdminCarts\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarts&amp;token=e5d31e1239e98d072b400434ca92d67d\" class=\"link\"> Paniers
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
       ' | raw }}{{ '           
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"9\" id=\"subtab-AdminCatalog\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-store\">store</i>
                      <span>
                      Catalogue
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-9\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"10\" id=\"subtab-AdminProducts\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/products?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Produits
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"11\" id=\"subtab-AdminCategories\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/categories?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Catégories
                                </a>
                              </li>

                                                                                  
' | raw }}{{ '                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"12\" id=\"subtab-AdminTracking\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/monitoring/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Suivi
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"13\" id=\"subtab-AdminParentAttributesGroups\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminAttributesGroups&amp;token=0586fcaff5b5e3d14998d8b3ba538ed7\" class=\"link\"> Attributs &amp; caractéristiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"16\" id=\"subtab-AdminParentManufacturers\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/catalog/brands/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Marques et fournisseurs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"19\" id=\"subtab-AdminAttachments\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/attachments/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6' | raw }}{{ 'g\" class=\"link\"> Fichiers
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"20\" id=\"subtab-AdminParentCartRules\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCartRules&amp;token=d06e1962ce892ee0f9c8ceabcf3d3097\" class=\"link\"> Réductions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"23\" id=\"subtab-AdminStockManagement\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/stocks/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Stock
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"24\" id=\"subtab-AdminParentCustomer\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customers/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-account_circle\">account_circle</i>
                      <span>
                      Clients
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                      ' | raw }}{{ '                              keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-24\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"25\" id=\"subtab-AdminCustomers\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customers/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Clients
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"26\" id=\"subtab-AdminAddresses\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/addresses/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Adresses
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"28\" id=\"subtab-AdminParentCustomerThreads\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCustomerThreads&amp;token=7364cf85fb7f8d299d5c18643e4f49b6\" class=\"link\">
                      <i class=\"material-icons mi-chat\">chat</i>
                      <span>
                    ' | raw }}{{ '  SAV
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-28\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"29\" id=\"subtab-AdminCustomerThreads\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCustomerThreads&amp;token=7364cf85fb7f8d299d5c18643e4f49b6\" class=\"link\"> SAV
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"30\" id=\"subtab-AdminOrderMessage\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/sell/customer-service/order-messages/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Messages prédéfinis
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"31\" id=\"subtab-AdminReturn\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminReturn&amp;token=0afcf61d93fde7e62b138a42ffd6b6aa\" class=\"link\"> Retours produits
                     ' | raw }}{{ '           </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"32\" id=\"subtab-AdminStats\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics/legacy/stats?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-assessment\">assessment</i>
                      <span>
                      Statistiques
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-32\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"173\" id=\"subtab-AdminMetricsLegacyStatsController\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics/legacy/stats?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Statistiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"174\" id=\"subtab-AdminMetricsController\">
                                <a href' | raw }}{{ '=\"/admin775xjv1augggrxcdzkl/index.php/modules/metrics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> PrestaShop Metrics
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title link-active\" data-submenu=\"37\" id=\"tab-IMPROVE\">
                <span class=\"title\">Personnaliser</span>
            </li>

                              
                  
                                                      
                                                          
                  <li class=\"link-levelone has_submenu link-active open ul-open\" data-submenu=\"38\" id=\"subtab-AdminParentModulesSf\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Modules
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_up
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-38\" class=\"submenu panel-collapse\">
                                                                                                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"152\" id=\"subtab' | raw }}{{ '-AdminPsMboModuleParent\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Marketplace
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo link-active\" data-submenu=\"39\" id=\"subtab-AdminModulesSf\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Gestionnaire de modules 
                                </a>
                              </li>

                                                                                                                                                                                          </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"43\" id=\"subtab-AdminParentThemes\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsThemeCustoConfiguration&amp;token=a06b222043c90b8c8c0e4b6d39f078b6\" class=\"link\">
                      <i class=\"material-icons mi-desktop_mac\">desktop_mac</i>
                      <span>
                      Apparence
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                           ' | raw }}{{ '                   <ul id=\"collapse-43\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"126\" id=\"subtab-AdminThemesParent\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsThemeCustoConfiguration&amp;token=a06b222043c90b8c8c0e4b6d39f078b6\" class=\"link\"> Modules du thème
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"156\" id=\"subtab-AdminPsMboTheme\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/themes/catalog/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Catalogue de thèmes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"130\" id=\"subtab-AdminPsxDesignParentTab\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/improve/design/themes?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Personnalisation
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"45\" id=\"subtab-AdminParentMailTheme\">
      ' | raw }}{{ '                          <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/mail_theme/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Thème d&#039;e-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"47\" id=\"subtab-AdminCmsContent\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/cms-pages/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Pages
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"48\" id=\"subtab-AdminModulesPositions\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/design/modules/positions/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Positions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"49\" id=\"subtab-AdminImages\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminImages&amp;token=0297012a7ea2f2e34b7eb91b7467a4c4\" class=\"link\"> Images
                                </a>
                              </li>

                                                                                  
                              
                     ' | raw }}{{ '                                       
                              <li class=\"link-leveltwo\" data-submenu=\"118\" id=\"subtab-AdminLinkWidget\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/link-widget/list?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Liste de liens
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"177\" id=\"subtab-AdminParentCEContent\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEThemes&amp;token=a32fc4604f7336fb46c2138516217fc6\" class=\"link\">
                      <i class=\"material-icons mi-ce\">ce</i>
                      <span>
                      Creative Elements
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-177\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"178\" id=\"subtab-AdminCEThemes\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEThemes&amp;token=a32fc4604f7336fb46c2138516217fc6\" class=\"link\"> Constructeur de thème
                                </a>
     ' | raw }}{{ '                         </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"179\" id=\"subtab-AdminCEContent\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEContent&amp;token=2a0ba796ea09df432ebce82fd7509702\" class=\"link\"> Contenu n’importe où
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"180\" id=\"subtab-AdminCETemplates\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCETemplates&amp;token=f84d15c05949c870ecaed532d264e9a7\" class=\"link\"> Modèles enregistrés
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"181\" id=\"subtab-AdminParentCEFonts\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCEFonts&amp;token=08fd9b2feeb26b0710f51ace2442afd4\" class=\"link\"> Polices &amp; Icônes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"184\" id=\"subtab-AdminCESettings\">
             ' | raw }}{{ '                   <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCESettings&amp;token=cf142a9ce770d8d80d7743825befe849\" class=\"link\"> Réglages
                                </a>
                              </li>

                                                                                                                                    </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"50\" id=\"subtab-AdminParentShipping\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarriers&amp;token=1bc0b3dff044119c1079ac8dd7f4cded\" class=\"link\">
                      <i class=\"material-icons mi-local_shipping\">local_shipping</i>
                      <span>
                      Livraison
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-50\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"51\" id=\"subtab-AdminCarriers\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminCarriers&amp;token=1bc0b3dff044119c1079ac8dd7f4cded\" class=\"link\"> Transporteurs
                                </a>
                              </li>

                                                          ' | raw }}{{ '                        
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"52\" id=\"subtab-AdminShipping\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/shipping/preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Préférences
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"53\" id=\"subtab-AdminParentPayment\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/payment_methods?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-payment\">payment</i>
                      <span>
                      Paiement
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-53\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"54\" id=\"subtab-AdminPayment\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/payment_methods?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Moye' | raw }}{{ 'ns de paiement
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"55\" id=\"subtab-AdminPaymentPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/payment/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Préférences
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"56\" id=\"subtab-AdminInternational\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/localization/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-language\">language</i>
                      <span>
                      International
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-56\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"57\" id=\"subtab-AdminParentLocalization\">
  ' | raw }}{{ '                              <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/localization/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Localisation
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"62\" id=\"subtab-AdminParentCountries\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/zones/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Zones géographiques
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"66\" id=\"subtab-AdminParentTaxes\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/taxes/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Taxes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"69\" id=\"subtab-AdminTranslations\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/international/translations/settings?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Traductions
                                </a>
                              </li>

                                                                              </ul>
                  ' | raw }}{{ '                      </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"159\" id=\"subtab-Marketing\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsfacebookModule&amp;token=92ce73708505fe45a64f1f3c5213a444\" class=\"link\">
                      <i class=\"material-icons mi-campaign\">campaign</i>
                      <span>
                      Marketing
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-159\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"160\" id=\"subtab-AdminPsfacebookModule\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsfacebookModule&amp;token=92ce73708505fe45a64f1f3c5213a444\" class=\"link\"> Facebook &amp; Instagram
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"168\" id=\"subtab-AdminPsxMktgWithGoogleModule\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsxMktgWithGoogleModule&amp;token=e0349891085f' | raw }}{{ 'aab46dc78cb64977dddf\" class=\"link\"> Google
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"70\" id=\"tab-CONFIGURE\">
                <span class=\"title\">Configurer</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"140\" id=\"subtab-AdminPsEditionBasicSettingsController\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/settings?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Paramètres
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"71\" id=\"subtab-ShopParameters\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/preferences/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings\">settings</i>
                      <span>
                      Paramètres de la ' | raw }}{{ 'boutique
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-71\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"72\" id=\"subtab-AdminParentPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/preferences/preferences?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Paramètres généraux
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"75\" id=\"subtab-AdminParentOrderPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/order-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Commandes
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"78\" id=\"subtab-AdminPPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/product-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Produits
           ' | raw }}{{ '                     </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"79\" id=\"subtab-AdminParentCustomerPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/customer-preferences/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Clients
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"83\" id=\"subtab-AdminParentStores\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/contacts/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Contact
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"86\" id=\"subtab-AdminParentMeta\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/shop/seo-urls/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Trafic et SEO
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"89\" id=\"subtab-AdminParentSearchConf\">
                                <a' | raw }}{{ ' href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminSearchConf&amp;token=fa0c75650c1b8e1c15e1b5b0736bd622\" class=\"link\"> Rechercher
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"92\" id=\"subtab-AdminAdvancedParameters\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/system-information/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\">
                      <i class=\"material-icons mi-settings_applications\">settings_applications</i>
                      <span>
                      Paramètres avancés
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-92\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"93\" id=\"subtab-AdminInformation\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/system-information/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Informations
                                </a>
                              </li>

                                                                                  
                ' | raw }}{{ '              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"94\" id=\"subtab-AdminPerformance\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/performance/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Performances
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"95\" id=\"subtab-AdminAdminPreferences\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/administration/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Administration
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"96\" id=\"subtab-AdminEmails\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/emails/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> E-mail
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"97\" id=\"subtab-AdminImport\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/import/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Importer
                             ' | raw }}{{ '   </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"98\" id=\"subtab-AdminParentEmployees\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/employees/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Équipe
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"102\" id=\"subtab-AdminParentRequestSql\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/sql-requests/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Base de données
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"105\" id=\"subtab-AdminLogs\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/logs/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Logs
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"106\" id=\"subtab-AdminWebservice\">
                                <a href=\"/admin775xjv1augggrxcdzkl' | raw }}{{ '/index.php/configure/advanced/webservice-keys/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Webservice
                                </a>
                              </li>

                                                                                                                                                                                                                                                    
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"110\" id=\"subtab-AdminFeatureFlag\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/feature-flags/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Fonctionnalités nouvelles et expérimentales
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"111\" id=\"subtab-AdminParentSecurity\">
                                <a href=\"/admin775xjv1augggrxcdzkl/index.php/configure/advanced/security/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"link\"> Sécurité
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"144\" id=\"subtab-AdminKlaviyoPsConfig\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminKlaviyoPsConfig&amp;token=aa8be1e3c92a0479a38ae9c03465' | raw }}{{ '5922\" class=\"link\">
                      <i class=\"material-icons mi-trending_up\">trending_up</i>
                      <span>
                      Klaviyo
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone\" data-submenu=\"171\" id=\"subtab-AdminPsAssistantSettings\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminPsAssistantSettings&amp;token=27ec2abb1bd7fbf937725e75d7073f4f\" class=\"link\">
                      <i class=\"material-icons mi-extension\">extension</i>
                      <span>
                      Assistance By PrestaShop
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                        </li>
                                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"186\" id=\"subtab-AdminParentLayerSlider\">
                    <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSlider&amp;token=1f5e1f79556ad7472d0fd734657e0316\" class=\"link\">
                      <i class=\"material-icons mi-collections\">collections</i>
                      <s' | raw }}{{ 'pan>
                      Creative Slider
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-186\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"187\" id=\"subtab-AdminLayerSlider\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSlider&amp;token=1f5e1f79556ad7472d0fd734657e0316\" class=\"link\"> Diaporamas
                                </a>
                              </li>

                                                                                                                                        
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"189\" id=\"subtab-AdminLayerSliderRevisions\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderRevisions&amp;token=dfada4bb8d83094ee4e3a6b847f52cf5\" class=\"link\"> Révisions
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"190\" id=\"subtab-AdminLayerSliderTransition\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?c' | raw }}{{ 'ontroller=AdminLayerSliderTransition&amp;token=c3eba98398f7288c546fd9f24200abae\" class=\"link\"> Effets de Transition
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"191\" id=\"subtab-AdminLayerSliderSkin\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderSkin&amp;token=78aeda60a0b3c457ef37731e6751849e\" class=\"link\"> Éditeur de skin
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"192\" id=\"subtab-AdminLayerSliderStyle\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminLayerSliderStyle&amp;token=4056b2967b7ae3d2171d6f92f2953145\" class=\"link\"> Éditeur de CSS
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                      
                                          
                    
          
            <li class=\"category-title\" data-submenu=\"116\" id=\"tab-DEFAULT\">
                <span class=\"title\">Détails</span>
            </li>

                              
                  
                                                      
                  
                  <li class=\"link-levelone has_submenu\" data-submenu=\"206\" id=\"subtab-AdminFaqParent\">
                    <a href=\"http://loc' | raw }}{{ 'alhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqCategory&amp;token=7c21c83d673af87265531f01839d4d8b\" class=\"link\">
                      <i class=\"material-icons mi-\"></i>
                      <span>
                      FAQ TechNova
                      </span>
                                                    <i class=\"material-icons sub-tabs-arrow\">
                                                                    keyboard_arrow_down
                                                            </i>
                                            </a>
                                              <ul id=\"collapse-206\" class=\"submenu panel-collapse\">
                                                      
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"207\" id=\"subtab-AdminFaqCategory\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqCategory&amp;token=7c21c83d673af87265531f01839d4d8b\" class=\"link\"> Catégories FAQ
                                </a>
                              </li>

                                                                                  
                              
                                                            
                              <li class=\"link-leveltwo\" data-submenu=\"208\" id=\"subtab-AdminFaqQuestion\">
                                <a href=\"http://localhost:8080/admin775xjv1augggrxcdzkl/index.php?controller=AdminFaqQuestion&amp;token=eda2f15838f5a7dc6baf37823bcfff1a\" class=\"link\"> Questions / Réponses
                                </a>
                              </li>

                                                                              </ul>
                                        </li>
                              
          
                  </ul>
  </div>
  
</nav>


<div class=\"heade' | raw }}{{ 'r-toolbar d-print-none\">
    
  <div class=\"container-fluid\">

    
      <nav aria-label=\"Breadcrumb\">
        <ol class=\"breadcrumb\">
                      <li class=\"breadcrumb-item\">Gestionnaire de modules </li>
          
                      <li class=\"breadcrumb-item active\">
              <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" aria-current=\"page\">Modules</a>
            </li>
                  </ol>
      </nav>
    

    <div class=\"title-row\">
      
          <h1 class=\"title\">
            Gestionnaire de modules          </h1>
      

      
        <div class=\"toolbar-icons\">
          <div class=\"wrapper\">
            
                                                          <a
                  class=\"btn btn-primary pointer\"                  id=\"page-header-desc-configuration-add_module\"
                  href=\"#\"                  title=\"Installer un module\"                  data-toggle=\"pstooltip\"
                  data-placement=\"bottom\"                                  >
                  <i class=\"material-icons\">cloud_upload</i>                  Installer un module
                </a>
                                      
            
                              <a class=\"btn btn-outline-secondary btn-help btn-sidebar\" href=\"#\"
                   title=\"Aide\"
                   data-toggle=\"sidebar\"
                   data-target=\"#right-sidebar\"
                   data-url=\"/admin775xjv1augggrxcdzkl/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Ffr%252Fdoc%252FAdminModules%253Fversion%253D8.2.2%2526country%253Dfr/Aide?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
                   id=\"product_form_open_help\"
                >
                  Aide
                </a>
                                    </div>
        </div>

      
    </div>
  </div>

  
      <div class=\"page-head-tabs\" id=\"head_tabs\">
      <ul class=' | raw }}{{ '\"nav nav-pills\">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/manage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesManage\" class=\"nav-link tab active current\" data-submenu=\"40\">
                      Modules
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/alerts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesNotifications\" class=\"nav-link tab \" data-submenu=\"41\">
                      Alertes
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                <li class=\"nav-item\">
                    <a href=\"/admin775xjv1augggrxcdzkl/index.php/improve/modules/updates?_token=03MZgC4IxP' | raw }}{{ '3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" id=\"subtab-AdminModulesUpdates\" class=\"nav-link tab \" data-submenu=\"42\">
                      Mises à jour
                      <span class=\"notification-container\">
                        <span class=\"notification-counter\"></span>
                      </span>
                    </a>
                  </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
    </div>
  
  <div class=\"btn-floating\">
    <button class=\"btn btn-primary collapsed\" data-toggle' | raw }}{{ '=\"collapse\" data-target=\".btn-floating-container\" aria-expanded=\"false\">
      <i class=\"material-icons\">add</i>
    </button>
    <div class=\"btn-floating-container collapse\">
      <div class=\"btn-floating-menu\">
        
                              <a
              class=\"btn btn-floating-item   pointer\"              id=\"page-header-desc-floating-configuration-add_module\"
              href=\"#\"              title=\"Installer un module\"              data-toggle=\"pstooltip\"
              data-placement=\"bottom\"            >
              Installer un module
              <i class=\"material-icons\">cloud_upload</i>            </a>
                  
                              <a class=\"btn btn-floating-item btn-help btn-sidebar\" href=\"#\"
               title=\"Aide\"
               data-toggle=\"sidebar\"
               data-target=\"#right-sidebar\"
               data-url=\"/admin775xjv1augggrxcdzkl/index.php/common/sidebar/https%253A%252F%252Fhelp.prestashop-project.org%252Ffr%252Fdoc%252FAdminModules%253Fversion%253D8.2.2%2526country%253Dfr/Aide?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"
            >
              Aide
            </a>
                        </div>
    </div>
  </div>
  
</div>

<div id=\"main-div\">
          
      <div class=\"content-div  with-tabs\">

        <script>
  if (typeof window.mboCdc !== undefined && typeof window.mboCdc !== \"undefined\") {
    const renderModulesManagerMessage = window.mboCdc.renderModulesManagerMessage

    const context = {\"currency\":\"EUR\",\"iso_lang\":\"fr\",\"iso_code\":\"fr\",\"shop_version\":\"8.2.2\",\"shop_url\":\"http:\\\\/\\\\/localhost:8080\",\"shop_uuid\":\"49bf17a8-514c-43d7-bbdf-cbfface68e7a\",\"mbo_token\":\"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzaG9wX3VybCI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODA4MCIsInNob3BfdXVpZCI6IjQ5YmYxN2E4LTUxNGMtNDNkNy1iYmRmLWNiZmZhY2U2OGU3YSJ9.SSGVIdKsVDM99-eInGJsUgYvg-9Su1UfetUnAWh-PzQ\",\"mbo_version\":\"4.13.2\",\"mbo_reset_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/ma' | raw }}{{ 'nage\\\\/action\\\\/reset\\\\/ps_mbo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"user_id\":\"1\",\"admin_token\":\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"refresh_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php?controller=apiSecurityPsMbo&token=bc16912a49bbc146ff0beeedb9b31bbe\",\"installed_modules\":[{\"id\":0,\"name\":\"ps_customeraccountlinks\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.2.0\",\"config_url\":null},{\"id\":0,\"name\":\"statsbestsuppliers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.2\",\"config_url\":null},{\"id\":0,\"name\":\"technova_faq\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"gridhtml\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_bestsellers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.7\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_bestsellers?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestcategories\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_sharebuttons\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_sharebuttons?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_crossselling\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_crossselling?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psxdesign\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"ps_currencyselector\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"statscheckup\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":' | raw }}{{ '\"statssales\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.0\",\"config_url\":null},{\"id\":0,\"name\":\"contactform\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.4.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/contactform?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statspersonalinfos\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_shoppingcart\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_shoppingcart?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_categorytree\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_categorytree?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestmanufacturers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_imageslider\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.2.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_imageslider?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_searchbar\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.4\",\"config_url\":null},{\"id\":0,\"name\":\"productcomments\",\"status\":\"enabled__mobile_enabled\",\"version\":\"7.0.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/productcomments?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"gsitemap\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.4.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/gsitemap?_token=03MZgC4' | raw }}{{ 'IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_customtext\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.2.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_customtext?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_checkpayment\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_checkpayment?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"layerslider\",\"status\":\"enabled__mobile_enabled\",\"version\":\"6.6.11\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/layerslider?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsnewsletter\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_cashondelivery\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_facetedsearch\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.0.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_facetedsearch?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_edition_basic\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.20\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_edition_basic?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_wirepayment\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.2.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_wirepayment?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestvouchers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":' | raw }}{{ 'null},{\"id\":0,\"name\":\"ps_emailsubscription\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.8.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_emailsubscription?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_facebook\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.38.11\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_facebook?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_featuredproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.6\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_featuredproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_distributionapiclient\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"blockreassurance\",\"status\":\"enabled__mobile_enabled\",\"version\":\"5.1.4\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/blockreassurance?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsdata\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/statsdata?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psgdpr\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.4.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/psgdpr?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statscatalog\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_supplierlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.6\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1a' | raw }}{{ 'ugggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_supplierlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_specials\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_specials?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_banner\",\"status\":\"enabled__mobile_disabled\",\"version\":\"2.1.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_banner?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"technova_hooks\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.0\",\"config_url\":null},{\"id\":0,\"name\":\"ps_contactinfo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.3.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_contactinfo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statscarrier\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_eventbus\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.0.11\",\"config_url\":null},{\"id\":0,\"name\":\"gamification\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.6\",\"config_url\":null},{\"id\":0,\"name\":\"ps_brandlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_brandlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_languageselector\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"statsbestproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_checkout\",\"status\":\"enabled__mobile_en' | raw }}{{ 'abled\",\"version\":\"8.4.4.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_checkout?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashtrends\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"pagesnotfound\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_newproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.5\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_newproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_mbo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.13.2\",\"config_url\":null},{\"id\":0,\"name\":\"statssearch\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.2\",\"config_url\":null},{\"id\":0,\"name\":\"ps_faviconnotificationbo\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_faviconnotificationbo?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_accounts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"7.2.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_accounts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"blockwishlist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/blockwishlist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"dashgoals\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_socialfollow\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.3.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\' | raw }}{{ '/manage\\\\/action\\\\/configure\\\\/ps_socialfollow?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"graphnvd3\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.3\",\"config_url\":null},{\"id\":0,\"name\":\"statsstock\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"klaviyopsautomation\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.11.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/klaviyopsautomation?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_emailalerts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"3.0.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_emailalerts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psxmarketingwithgoogle\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.75.4\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/psxmarketingwithgoogle?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_linklist\",\"status\":\"enabled__mobile_enabled\",\"version\":\"6.0.7\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_linklist?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_categoryproducts\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.0.8\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_categoryproducts?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_metrics\",\"status\":\"enabled__mobile_enabled\",\"version\":\"4.1.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_metrics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psassistant\",\"status' | raw }}{{ '\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/psassistant?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"creativeelements\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.13.0\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/creativeelements?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsbestcustomers\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":null},{\"id\":0,\"name\":\"ps_viewedproduct\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.2.5\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_viewedproduct?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_themecusto\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.2.5\",\"config_url\":null},{\"id\":0,\"name\":\"statsregistrations\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.1\",\"config_url\":null},{\"id\":0,\"name\":\"statsproduct\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.3\",\"config_url\":null},{\"id\":0,\"name\":\"ps_googleanalytics\",\"status\":\"enabled__mobile_enabled\",\"version\":\"5.0.2\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_googleanalytics?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_mainmenu\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.3.4\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_mainmenu?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"psshipping\",\"status\":\"enabled__mobile_enabled\",\"version\":\"1.1.4\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/psshipping?_token=03MZgC4IxP3eraNBfR-q' | raw }}{{ 'rIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"ps_customersignin\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.5\",\"config_url\":null},{\"id\":0,\"name\":\"dashactivity\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":null},{\"id\":0,\"name\":\"ps_dataprivacy\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.1.1\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/ps_dataprivacy?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"statsforecast\",\"status\":\"enabled__mobile_enabled\",\"version\":\"2.0.4\",\"config_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/configure\\\\/statsforecast?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},{\"id\":0,\"name\":\"autoupgrade\",\"status\":\"uninstalled\",\"version\":\"7.6.3\",\"config_url\":null}],\"upgradable_modules\":[\"statsbestsuppliers\",\"ps_bestsellers\",\"statsbestcategories\",\"psxdesign\",\"statscheckup\",\"statssales\",\"statspersonalinfos\",\"ps_categorytree\",\"statsbestmanufacturers\",\"ps_imageslider\",\"productcomments\",\"gsitemap\",\"ps_customtext\",\"statsnewsletter\",\"ps_facetedsearch\",\"ps_edition_basic\",\"ps_wirepayment\",\"statsbestvouchers\",\"ps_emailsubscription\",\"ps_facebook\",\"ps_featuredproducts\",\"ps_distributionapiclient\",\"statscatalog\",\"ps_supplierlist\",\"dashproducts\",\"statscarrier\",\"ps_eventbus\",\"ps_brandlist\",\"statsbestproducts\",\"ps_checkout\",\"pagesnotfound\",\"ps_newproducts\",\"ps_mbo\",\"statssearch\",\"ps_faviconnotificationbo\",\"ps_accounts\",\"dashgoals\",\"ps_socialfollow\",\"statsstock\",\"klaviyopsautomation\",\"psxmarketingwithgoogle\",\"ps_categoryproducts\",\"statsbestcustomers\",\"ps_viewedproduct\",\"statsregistrations\",\"statsproduct\",\"ps_googleanalytics\",\"ps_mainmenu\",\"psshipping\",\"statsforecast\"],\"accounts_user_id\":null,\"accounts_shop_id\":null,\"accounts_token\":\"\",\"accounts_shop_token\":\"\",\"accounts_component_loaded\":false,\"module_manager_updates_tab_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/imp' | raw }}{{ 'rove\\\\/modules\\\\/updates?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"module_catalog_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/modules\\\\/mbo\\\\/modules\\\\/catalog\\\\/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"theme_catalog_url\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/modules\\\\/mbo\\\\/themes\\\\/catalog\\\\/?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"php_version\":\"8.2.30\",\"shop_creation_date\":\"2026-04-19\",\"shop_business_sector_id\":null,\"shop_business_sector\":null,\"actions_token\":\"03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"actions_url\":{\"install\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/install\\\\/:module?id=_module_id_&source=_download_url_&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"uninstall\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/uninstall\\\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"delete\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/delete\\\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"enable\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/enable\\\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"disable\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/disable\\\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"reset\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/reset\\\\/:module?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\",\"upgrade\":\"http:\\\\/\\\\/localhost:8080\\\\/admin775xjv1augggrxcdzkl\\\\/index.php\\\\/improve\\\\/modules\\\\/manage\\\\/action\\\\/upgrade\\\\/:module?id=_module_id_&source=_download_url_&_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"},\"prestaShop_controller_class_name\":\"AdminModulesManage\"};

    renderModulesManagerMessage(co' | raw }}{{ 'ntext, \\'#module-manager-message-cdc-container\\')
  }
</script>
<div class=\"module-manager-message-wrapper cdc-container\" id=\"module-manager-message-cdc-container\" data-error-path=\"/admin775xjv1augggrxcdzkl/index.php/modules/mbo/modules/catalog/cdc_error?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\"></div>


                                                        
        <div id=\"ajax_confirmation\" class=\"alert alert-success\" style=\"display: none;\"></div>
<div id=\"content-message-box\"></div>


  ' | raw }}{% block content_header %}{% endblock %}{% block content %}{% endblock %}{% block content_footer %}{% endblock %}{% block sidebar_right %}{% endblock %}{{ '

        

      </div>
    </div>

  <div id=\"non-responsive\" class=\"js-non-responsive\">
  <h1>Oh non !</h1>
  <p class=\"mt-3\">
    La version mobile de cette page n\\'est pas encore disponible.
  </p>
  <p class=\"mt-2\">
    Cette page n\\'est pas encore disponible sur mobile, merci de la consulter sur ordinateur.
  </p>
  <p class=\"mt-2\">
    Merci.
  </p>
  <a href=\"/admin775xjv1augggrxcdzkl/index.php/modules/pseditionbasic/homepage?_token=03MZgC4IxP3eraNBfR-qrIoX0EUn5aioFQadY1LET6g\" class=\"btn btn-primary py-1 mt-3\">
    <i class=\"material-icons rtl-flip\">arrow_back</i>
    Précédent
  </a>
</div>
  <div class=\"mobile-layer\"></div>

      <div id=\"footer\" class=\"bootstrap\">
    
</div>
  

      <div class=\"bootstrap\">
      
    </div>
  
' | raw }}{% block javascripts %}{% endblock %}{% block extra_javascripts %}{% endblock %}{% block translate_javascripts %}{% endblock %}</body>{{ '
</html>' | raw }}", "__string_template__a6647abc4b2f12a2effab389ba8f5743", "");
    }
}
