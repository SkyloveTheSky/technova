<div id="technova-floating-bar" class="technova-floating-bar">
    <div class="floating-bar-content">
        <h5>{l s='Comparison List' d='Modules.Technovacompare.Front'}</h5>
        <div class="floating-bar-products" id="floating-bar-products">
            <!-- Products will be loaded dynamically -->
        </div>
        <div class="floating-bar-actions">
            <button class="btn btn-primary btn-block" id="technova-open-modal">
                <i class="fa fa-balance-scale"></i>
                {l s='Compare Now' d='Modules.Technovacompare.Front'}
            </button>
            <button class="btn btn-warning btn-block technova-floating-bar-clear" data-token="{$csrf_token|escape:'html'}">
                {l s='Clear All' d='Modules.Technovacompare.Front'}
            </button>
            <button class="btn btn-secondary btn-block" id="technova-select-mode">
                <i class="fa fa-hand-pointer-o"></i>
                {l s='Sélectionner' d='Modules.Technovacompare.Front'}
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

<!-- Compare Modal -->
<div id="technova-compare-modal" class="technova-modal-overlay" style="display:none;">
    <div class="technova-modal">
        <div class="technova-modal-header">
            <h4>{l s='Product Comparison' d='Modules.Technovacompare.Front'}</h4>
            <button class="technova-modal-close" id="technova-close-modal">&times;</button>
        </div>
        <div class="technova-modal-body" id="technova-modal-body">
            <div class="technova-modal-loading">
                <i class="fa fa-spinner fa-spin"></i>
                {l s='Loading...' d='Modules.Technovacompare.Front'}
            </div>
        </div>
    </div>
</div>