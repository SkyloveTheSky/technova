{* =====================================================
   HC Slider — Template front-end
   Image en background-image CSS (cover centré)
   Textes + boutons superposés via z-index
   ===================================================== *}

{if $hcslider_slides|@count > 0}
<section class="hcslider" id="hcslider" aria-label="{l s='Slider promotionnel' mod='hcslider'}">

  <div class="hcslider__track" id="hcsliderTrack">

    {foreach from=$hcslider_slides item=slide name=loop}
    <div class="hcslider__slide{if $smarty.foreach.loop.first} is-active{/if}"
         role="group"
         aria-label="{l s='Slide' mod='hcslider'} {$smarty.foreach.loop.index+1} {l s='sur' mod='hcslider'} {$hcslider_slides|@count}"
         aria-hidden="{if $smarty.foreach.loop.first}false{else}true{/if}"
         {if $slide.image}style="background-image: url('{$hcslider_img_uri|escape:'htmlall':'UTF-8'}{$slide.image|escape:'htmlall':'UTF-8'}');"{/if}>

      {* Overlay gradient pour lisibilité *}
      <div class="hcslider__overlay" aria-hidden="true"></div>

      {* Contenu : titre + description + boutons *}
      <div class="hcslider__content">

        {if $slide.title}
        <h2 class="hcslider__title">{$slide.title|escape:'htmlall':'UTF-8'}</h2>
        {/if}

        {if $slide.description}
        <p class="hcslider__desc">{$slide.description|escape:'htmlall':'UTF-8'}</p>
        {/if}

        {if $slide.btn_label || $slide.btn2_label}
        <div class="hcslider__actions">
          {if $slide.btn_label}
          <a href="{$slide.btn_url|escape:'htmlall':'UTF-8'}"
             class="hcslider__btn hcslider__btn--primary">
            {$slide.btn_label|escape:'htmlall':'UTF-8'}
          </a>
          {/if}
          {if $slide.btn2_label}
          <a href="{$slide.btn2_url|escape:'htmlall':'UTF-8'}"
             class="hcslider__btn hcslider__btn--outline">
            {$slide.btn2_label|escape:'htmlall':'UTF-8'}
          </a>
          {/if}
        </div>
        {/if}

      </div>{* /.hcslider__content *}
    </div>{* /.hcslider__slide *}
    {/foreach}

  </div>{* /.hcslider__track *}

  {* Navigation dots *}
  {if $hcslider_slides|@count > 1}
  <div class="hcslider__dots" role="tablist" aria-label="{l s='Navigation slides' mod='hcslider'}">
    {foreach from=$hcslider_slides item=slide name=loop}
    <button class="hcslider__dot{if $smarty.foreach.loop.first} is-active{/if}"
            role="tab"
            aria-selected="{if $smarty.foreach.loop.first}true{else}false{/if}"
            aria-label="{l s='Aller à la slide' mod='hcslider'} {$smarty.foreach.loop.index+1}"
            data-index="{$smarty.foreach.loop.index}">
    </button>
    {/foreach}
  </div>

  {* Flèches prev / next *}
  <button class="hcslider__arrow hcslider__arrow--prev" aria-label="{l s='Slide précédente' mod='hcslider'}">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <polyline points="15 18 9 12 15 6"/>
    </svg>
  </button>
  <button class="hcslider__arrow hcslider__arrow--next" aria-label="{l s='Slide suivante' mod='hcslider'}">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <polyline points="9 18 15 12 9 6"/>
    </svg>
  </button>
  {/if}

</section>
{/if}
