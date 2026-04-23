<?php
/* Smarty version 4.3.4, created on 2026-04-23 08:57:58
  from '/var/www/html/modules/psxdesign/views/templates/hook/displayModuleTag.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69e9c2f668be07_74519330',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2a71e630eb1e1d198ffde72be1c0e54ea8540c41' => 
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
function content_69e9c2f668be07_74519330 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 type="module" src="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['src']->value,'htmlall','UTF-8' ));?>
"><?php echo '</script'; ?>
>
<?php }
}
