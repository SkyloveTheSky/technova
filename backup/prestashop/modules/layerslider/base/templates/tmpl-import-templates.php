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
if (defined('LS_INCLUDE')) {
    $lsStoreHasUpdate = null;
    $validity = null;
    $slider = null;
    $lsDefaults = null;
    $lsStoreUpdate = null;
    $lsStoreData = null;
    $postTypes = $postCategories = $postTags = $postTaxonomies = null;
    $repoUrl = null;
    $root = null;
    $version = null;
    $itemID = 0;
    $codeKey = 0;
    $authKey = 0;
    $channelKey = 0;
}

$demoSliders = LsSources::getDemoSliders(); ?>
<script type="text/html" id="tmpl-import-sliders">
    <div id="ls-import-modal-window" class="ls-modal fullpage ls-box <?php echo $lsStoreHasUpdate ? 'has-updates' : ''; ?>">
        <header class="header">
            <div class="layerslider-logo"></div>
            <h1>
                <?php ls_e('LayerSlider'); ?>
                <span><?php ls_e('Templates'); ?></span>
            </h1>
<!--        <nav>
                <ul>
                    <li class="active"><span><?php ls_e('Sliders'); ?></span></li>
                    <li><span><?php ls_e('Plugins'); ?></span></li>
                    <li><span><?php ls_e('Skins'); ?></span></li>
                </ul>
            </nav>
-->
            <div class="last-update">
                <strong><?php ls_e('Last updated: '); ?></strong>
                <span>
                    <?php
                    if ($lsStoreUpdate) {
                        echo ls_human_time_diff($lsStoreUpdate), ls__(' ago');
                    } else {
                        ls_e('Just now');
                    } ?>
                </span>
                <a href="<?php echo ls_admin_url('?controller=AdminLayerSlider&action=update_store'); ?>" class="button"><?php ls_e('Force Library Update'); ?></a>
            </div>
             <b class="dashicons dashicons-no"></b>
        </header>
        <div class="inner">
            <nav>
                <ul>
                    <li class="uppercase active" data-group="all"><?php ls_e('All'); ?></li>
                    <li class="uppercase" data-group="free"><?php ls_e('All free'); ?></li>
                    <li class="uppercase" data-group="premium"><?php ls_e('All Premium'); ?></li>
                    <?php if (count($demoSliders)) { ?>
                        <li class="uppercase" data-group="bundled"><?php ls_e('Bundled'); ?></li>
                    <?php } ?>
                    <li class="uppercase separator" data-group="packs"><?php ls_e('SLIDER PACKS'); ?></li>

                    <li data-group="fullwidth"><?php ls_e('Full-width'); ?></li>
                    <li data-group="fullsize"><?php ls_e('Full-size'); ?></li>

                    <li data-group="landing"><?php ls_e('Landing Page'); ?></li>
                    <li data-group="parallax"><?php ls_e('Parallax'); ?></li>
                    <li data-group="loop"><?php ls_e('Loop'); ?></li>
                    <li data-group="text"><?php ls_e('Text Transition'); ?></li>
                    <li data-group="kenburns"><?php ls_e('Ken Burns'); ?></li>
                    <li data-group="playbyscroll"><?php ls_e('Play By Scroll'); ?></li>
                    <li data-group="filter"><?php ls_e('Filter Transition'); ?></li>
                    <li data-group="blendmode"><?php ls_e('Blend Modes'); ?></li>
                    <li data-group="carousel"><?php ls_e('Carousel'); ?></li>
                    <li data-group="media"><?php ls_e('Media'); ?></li>

                    <li data-group="experiments"><?php ls_e('Experimental'); ?></li>
                    <li data-group="specialeffects"><?php ls_e('Special Effects'); ?></li>

                    <li data-group="3dtransition"><?php ls_e('3D Transition'); ?></li>
                    <li data-group="api"><?php ls_e('API'); ?></li>
                </ul>
            </nav>

            <div class="items">
            <?php $now = time(); ?>
            <?php empty($lsStoreData) || empty($lsStoreData['sliders']) || $demoSliders = array_merge($demoSliders, $lsStoreData['sliders']); ?>
            <?php foreach ($demoSliders as $handle => $item) { ?>
                <figure class="item" data-groups="<?php echo $item['groups']; ?>" data-handle="<?php echo $handle; ?>" data-bundled="<?php echo !empty($item['bundled']) ? 'true' : 'false'; ?>" data-premium-warning="<?php echo (!$validity && !empty($item['premium'])) ? 'true' : 'false'; ?>" data-version-warning="<?php echo version_compare($item['requires'], LS_PLUGIN_VERSION, '>') ? 'true' : 'false'; ?>">
                    <div class="aspect">
                        <div class="item-picture" style="background: url(<?php echo $item['preview']; ?>);">
                        </div>
                        <figcaption>
                            <span><?php echo $item['name']; ?></span>
                        </figcaption>
                        <a class="item-preview" target="_blank" href="<?php echo !empty($item['url']) ? $item['url'] : '#'; ?>" ><b class="dashicons dashicons-format-image"></b><?php ls_e('preview'); ?></a>
                        <a class="item-import" href="#"><?php ls_e('import'); ?><b class="dashicons dashicons-download"></b></a>

                        <?php if (!empty($item['released'])) { ?>
                            <?php if (strtotime($item['released']) + MONTH_IN_SECONDS > $now) {  ?>
                            <span class="badge-new"><?php ls_e('NEW'); ?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </figure>
            <?php } ?>
                <figure class="coming-soon">
                    <div class="aspect">
                        <table class="absolute-wrapper">
                            <tr>
                                <td>
                                    <span><?php ls_e('Coming soon,<br>stay tuned!'); ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </figure>
            </div>
        </div>
    </div>
</script>