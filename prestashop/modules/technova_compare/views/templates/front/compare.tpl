{extends file='page.tpl'}

{block name='page_content'}

<div class="technova-compare-container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="page-heading">{l s='Compare Products' d='Modules.Technovacompare.Front'}</h1>
        </div>
    </div>

    {if $empty_comparison}
        <div class="alert alert-info">
            <p>{l s='No products in comparison' d='Modules.Technovacompare.Front'}</p>
            <a href="{$urls.base_url}" class="btn btn-default">{l s='Continue Shopping' d='Shop.Theme.Global'}</a>
        </div>
    {else}
        <div class="technova-compare-wrapper">
            <div class="technova-compare-table-wrapper">
                <table class="table table-striped technova-compare-table">
                    <thead>
                        <tr>
                            <th>{l s='Features' d='Modules.Technovacompare.Front'}</th>
                            {foreach from=$products item=product}
                                <th class="product-column">
                                    <div class="product-info">
                                        <img src="{$product.image_url}" alt="{$product.name|escape:'html'}" class="product-image" />
                                        <h4>{$product.name|truncate:30}</h4>
                                        <p class="product-price">{$product.price|string_format:"%.2f"}€</p>
                                        <a href="{$product.link}" class="btn btn-sm btn-default">{l s='View Product' d='Shop.Theme.Global'}</a>
                                        <button class="btn btn-sm btn-danger technova-remove-compare" data-id-product="{$product.id_product}" data-token="{$csrf_token|escape:'html'}">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </th>
                            {/foreach}
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$comparison item=feature}
                            <tr class="feature-row {if $feature.hasDifferences}has-differences{/if}">
                                <td class="feature-name">
                                    <strong>{$feature.name}</strong>
                                </td>
                                {foreach from=$products key=productIndex item=product}
                                    <td class="feature-value {if $feature.products[$product.id_product].highlight}highlight{/if}">
                                        {if $feature.products[$product.id_product].values}
                                            {$feature.products[$product.id_product].values|join:', '}
                                        {else}
                                            <span class="text-muted">-</span>
                                        {/if}
                                    </td>
                                {/foreach}
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>

            <div class="row technova-compare-actions">
                <div class="col-md-12">
                    <button class="btn btn-warning technova-clear-all" data-token="{$csrf_token|escape:'html'}">
                        {l s='Clear All' d='Modules.Technovacompare.Front'}
                    </button>
                    <a href="{$urls.base_url}" class="btn btn-default">
                        {l s='Continue Shopping' d='Shop.Theme.Global'}
                    </a>
                </div>
            </div>
        </div>
    {/if}
</div>

{/block}