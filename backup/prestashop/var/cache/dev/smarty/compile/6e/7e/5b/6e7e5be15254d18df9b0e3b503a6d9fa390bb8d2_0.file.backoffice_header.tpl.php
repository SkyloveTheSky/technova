<?php
/* Smarty version 4.3.4, created on 2026-04-23 10:07:38
  from '/var/www/html/modules/creativeelements/views/templates/hook/backoffice_header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69e9d34a10ac79_93425556',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6e7e5be15254d18df9b0e3b503a6d9fa390bb8d2' => 
    array (
      0 => '/var/www/html/modules/creativeelements/views/templates/hook/backoffice_header.tpl',
      1 => 1750675262,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69e9d34a10ac79_93425556 (Smarty_Internal_Template $_smarty_tpl) {
?><style>
i.mi-ce {
	font-size: 14px !important;
}
i.icon-AdminParentCEContent, i.mi-ce {
	position: relative;
	height: 1em;
	width: 1.2857em;
	-webkit-text-fill-color: transparent;
}
i.icon-AdminParentCEContent::before, i.mi-ce::before,
i.icon-AdminParentCEContent::after, i.mi-ce::after {
	content: '';
	position: absolute;
	margin: 0;
	left: .2143em;
	top: 0;
	width: .9286em;
	height: .6428em;
	border-width: .2143em 0;
	border-style: solid;
	border-color: currentColor;
	box-sizing: content-box;
}
i.icon-AdminParentCEContent::after, i.mi-ce::after {
	top: .4286em;
	width: .6428em;
	height: 0;
	border-width: .2143em 0 0;
}
.ps-bo-rebrand i.icon-AdminParentCEContent,
.ps-bo-rebrand i.material-icons.mi-ce {
	width: 24px;
	border: solid transparent;
	border-width: 0 2px;
	box-sizing: border-box;
}
#maintab-AdminParentCreativeElements, #subtab-AdminParentCreativeElements {
	display: none;
}
</style>
<?php if (!empty($_smarty_tpl->tpl_vars['edit_width_ce']->value)) {
echo '<script'; ?>
 type="text/html" id="tmpl-btn-back-to-ps">
	<a href="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['edit_width_ce']->value,'html','UTF-8' ));?>
&amp;action=backToPsEditor" class="btn btn-default btn-back-to-ps"><i class="material-icons">navigate_before</i> <?php echo ce__('Back to PrestaShop Editor');?>
</a>
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/html" id="tmpl-btn-edit-with-ce">
	<a href="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['edit_width_ce']->value,'html','UTF-8' ));?>
" class="btn pointer btn-edit-with-ce"><i class="material-icons mi-ce"></i> <?php echo ce__('Edit with Creative Elements');?>
</a>
<?php echo '</script'; ?>
>
<?php }
}
}
