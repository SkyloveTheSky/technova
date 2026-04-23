<?php
/* Smarty version 4.3.4, created on 2026-04-23 08:57:58
  from '/var/www/html/admin775xjv1augggrxcdzkl/themes/default/template/content.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69e9c2f68b6e59_09404204',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0ed8218706b2cb95cab0a98b922c74cdc62b8b20' => 
    array (
      0 => '/var/www/html/admin775xjv1augggrxcdzkl/themes/default/template/content.tpl',
      1 => 1770114627,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69e9c2f68b6e59_09404204 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="ajax_confirmation" class="alert alert-success hide"></div>
<div id="ajaxBox" style="display:none"></div>
<div id="content-message-box"></div>

<?php if ((isset($_smarty_tpl->tpl_vars['content']->value))) {?>
	<?php echo $_smarty_tpl->tpl_vars['content']->value;?>

<?php }
}
}
