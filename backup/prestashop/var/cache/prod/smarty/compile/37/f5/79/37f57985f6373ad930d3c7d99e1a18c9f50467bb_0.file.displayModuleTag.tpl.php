<?php
/* Smarty version 4.3.4, created on 2026-04-23 08:57:49
  from '/var/www/html/modules/psxdesign/views/templates/hook/displayModuleTag.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69e9c2edc782d9_03610314',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '37f57985f6373ad930d3c7d99e1a18c9f50467bb' => 
    array (
      0 => '/var/www/html/modules/psxdesign/views/templates/hook/displayModuleTag.tpl',
      1 => 1770114627,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69e9c2edc782d9_03610314 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 type="module" src="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['src']->value,'htmlall','UTF-8' ));?>
"><?php echo '</script'; ?>
>
<?php }
}
