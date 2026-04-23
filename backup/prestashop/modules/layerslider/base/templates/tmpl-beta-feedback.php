<?php
/**
 * Creative Slider - Responsive Slideshow Module
 * https://creativeslider.webshopworks.com
 *
 * @author    WebshopWorks <info@webshopworks.com>
 * @copyright 2015-2024 WebshopWorks
 * @license   One Domain Licence
 *
 * Not allowed to resell or redistribute this software
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

if (false !== strpos(LS_PLUGIN_VERSION, 'b')) { ?>
    <div class="ls-version-number">
        <?php echo sprintf(ls__('Using beta version (%s)'), LS_PLUGIN_VERSION); ?>
        <a href="mailto:info@webshopworks.com?subject=LayerSlider PS (v<?php echo LS_PLUGIN_VERSION; ?>) Feedback"><?php ls_e('Send feedback'); ?></a>
    </div>
    <?php
}
