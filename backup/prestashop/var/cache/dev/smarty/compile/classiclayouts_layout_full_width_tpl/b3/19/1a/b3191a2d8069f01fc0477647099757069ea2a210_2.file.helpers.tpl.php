<?php
/* Smarty version 4.3.4, created on 2026-04-23 10:07:57
  from '/var/www/html/themes/classic/templates/_partials/helpers.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69e9d35d60cb03_26817834',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b3191a2d8069f01fc0477647099757069ea2a210' => 
    array (
      0 => '/var/www/html/themes/classic/templates/_partials/helpers.tpl',
      1 => 1738226099,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69e9d35d60cb03_26817834 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_tplFunction->registerTplFunctions($_smarty_tpl, array (
  'renderLogo' => 
  array (
    'compiled_filepath' => '/var/www/html/var/cache/dev/smarty/compile/classiclayouts_layout_full_width_tpl/b3/19/1a/b3191a2d8069f01fc0477647099757069ea2a210_2.file.helpers.tpl.php',
    'uid' => 'b3191a2d8069f01fc0477647099757069ea2a210',
    'call_name' => 'smarty_template_function_renderLogo_83048280169e9d35d6097d8_96640399',
  ),
));
?> 

<?php }
/* smarty_template_function_renderLogo_83048280169e9d35d6097d8_96640399 */
if (!function_exists('smarty_template_function_renderLogo_83048280169e9d35d6097d8_96640399')) {
function smarty_template_function_renderLogo_83048280169e9d35d6097d8_96640399(Smarty_Internal_Template $_smarty_tpl,$params) {
foreach ($params as $key => $value) {
$_smarty_tpl->tpl_vars[$key] = new Smarty_Variable($value, $_smarty_tpl->isRenderingCache);
}
?>

  <a href="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['urls']->value['pages']['index'], ENT_QUOTES, 'UTF-8');?>
">
    <img
      class="logo img-fluid"
      src="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['src'], ENT_QUOTES, 'UTF-8');?>
"
      alt="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['name'], ENT_QUOTES, 'UTF-8');?>
"
      width="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['width'], ENT_QUOTES, 'UTF-8');?>
"
      height="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['shop']->value['logo_details']['height'], ENT_QUOTES, 'UTF-8');?>
">
  </a>
<?php
}}
/*/ smarty_template_function_renderLogo_83048280169e9d35d6097d8_96640399 */
}
