<div id="technova-floating-bar" class="technova-floating-bar">
    <div class="floating-bar-content">
        <h5>{l s='Comparison List' d='Modules.Technovacompare.Front'}</h5>
        <div class="floating-bar-products" id="floating-bar-products">
            <!-- Products will be loaded dynamically -->
        </div>
        <div class="floating-bar-actions">
            <a href="{$compare_url|escape:'html'}" class="btn btn-primary btn-block">
                {l s='View Comparison' d='Modules.Technovacompare.Front'}
            </a>
            <button class="btn btn-warning btn-block technova-floating-bar-clear" data-token="{$csrf_token|escape:'html'}">
                {l s='Clear All' d='Modules.Technovacompare.Front'}
            </button>
        </div>
        <div class="floating-bar-counter">
            <span id="compare-count">0</span> / {$max_products}
        </div>
    </div>
    <button class="floating-bar-toggle" id="floating-bar-toggle">
        <i class="fa fa-balance-scale"></i>
    </button>
</div>
