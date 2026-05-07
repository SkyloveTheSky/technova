<div id="module-{$module_name}-configure" class="card">
    <h2 class="card-header">
        <i class="icon icon-cogs"></i>
        {l s='Product Comparison Configuration' d='Modules.Technovacompare.Admin'}
    </h2>

    <div class="card-body">
        {if isset($confirmations) && $confirmations}
            <div class="alert alert-success">
                {foreach from=$confirmations item=confirmation}
                    <p>{$confirmation}</p>
                {/foreach}
            </div>
        {/if}

        {if isset($errors) && $errors}
            <div class="alert alert-danger">
                {foreach from=$errors item=error}
                    <p>{$error}</p>
                {/foreach}
            </div>
        {/if}

        {if $form_html}
            {$form_html}
        {/if}
    </div>
</div>
