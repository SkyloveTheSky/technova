{if $faq_categories}
<style>
.tn-cat-icon-img { width:20px; height:20px; vertical-align:middle; margin-right:4px; }
</style>
<div class="tn-faq-wrap">

  {* Barre de recherche *}
  <div class="tn-faq-search-box">
    <input type="text" id="tnFaqSearch"
      placeholder="Rechercher une question…"
      oninput="tnFilterFaq(this.value)">
    <button type="button">🔍</button>
  </div>

  <div class="tn-faq-layout">

    {* Sidebar catégories *}
    <aside class="tn-faq-sidebar">
      <ul class="tn-cat-list">
        <li>
          <button class="tn-cat-btn active" onclick="tnFilterCat('all', this)">
            🗂 Toutes les questions
          </button>
        </li>
        {foreach $faq_categories as $cat}
        <li>
          <button class="tn-cat-btn"
            onclick="tnFilterCat('cat-{$cat.id_faq_category}', this)">
            {if $cat.icon_file}<img src="{$base_dir}modules/technova_faq/img/{$cat.icon_file|escape:'html':'UTF-8'}" class="tn-cat-icon-img">{/if}
            {if $cat.icon && !$cat.icon_file}{$cat.icon}{/if}
            {$cat.name|escape:'html':'UTF-8'}
          </button>
        </li>
        {/foreach}
      </ul>
    </aside>

    {* Contenu FAQ *}
    <div class="tn-faq-content">
      <p id="tnNoResult" style="display:none;">
        Aucun résultat. <a href="{$link->getPageLink('contact')}">Contactez-nous</a>
      </p>

      {foreach $faq_categories as $cat}
      <div class="tn-faq-group" data-cat="cat-{$cat.id_faq_category}">
        <h2 class="tn-group-title">
          {if $cat.icon_file}<img src="{$base_dir}modules/technova_faq/img/{$cat.icon_file|escape:'html':'UTF-8'}" class="tn-cat-icon-img">{/if}
          {if $cat.icon && !$cat.icon_file}{$cat.icon}{/if}
          {$cat.name|escape:'html':'UTF-8'}
        </h2>

        {foreach $cat.questions as $q}
        <div class="tn-faq-item"
          data-keywords="{$q.keywords|escape:'html':'UTF-8'}">
          <button class="tn-faq-btn" onclick="tnToggle(this)">
            <span>{$q.question|escape:'html':'UTF-8'}</span>
            <span class="tn-faq-icon">+</span>
          </button>
          <div class="tn-faq-answer">
            <div>{$q.answer}</div>
            <div class="tn-answer-vote">
              <span>Cette réponse vous a-t-elle aidé ?</span>
              <button onclick="tnVote(this, true)">👍 Oui</button>
              <button onclick="tnVote(this, false)">👎 Non</button>
            </div>
          </div>
        </div>
        {/foreach}

      </div>
      {/foreach}
    </div>

  </div>
</div>

<script>
function tnToggle(btn) {
  const item = btn.closest('.tn-faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.tn-faq-item.open').forEach(i => i.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}
function tnFilterCat(cat, btn) {
  document.querySelectorAll('.tn-cat-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.tn-faq-group').forEach(g => {
    g.style.display = (cat === 'all' || g.dataset.cat === cat) ? '' : 'none';
  });
  document.getElementById('tnFaqSearch').value = '';
  document.getElementById('tnNoResult').style.display = 'none';
}
function tnFilterFaq(query) {
  query = query.trim().toLowerCase();
  const items = document.querySelectorAll('.tn-faq-item');
  const groups = document.querySelectorAll('.tn-faq-group');
  document.querySelectorAll('.tn-cat-btn').forEach(b => b.classList.remove('active'));
  document.querySelector('.tn-cat-btn').classList.add('active');
  if (!query) {
    groups.forEach(g => g.style.display = '');
    items.forEach(i => i.style.display = '');
    document.getElementById('tnNoResult').style.display = 'none';
    return;
  }
  let count = 0;
  items.forEach(item => {
    const match = item.textContent.toLowerCase().includes(query)
               || (item.dataset.keywords || '').toLowerCase().includes(query);
    item.style.display = match ? '' : 'none';
    if (match) count++;
  });
  groups.forEach(g => {
    const visible = [...g.querySelectorAll('.tn-faq-item')].some(i => i.style.display !== 'none');
    g.style.display = visible ? '' : 'none';
  });
  document.getElementById('tnNoResult').style.display = count === 0 ? 'block' : 'none';
}
function tnVote(btn, helpful) {
  const wrap = btn.closest('.tn-answer-vote');
  wrap.innerHTML = helpful
    ? '<span style="color:#10B981;font-weight:600;">👍 Merci pour votre retour !</span>'
    : '<span style="color:#F59E0B;font-weight:600;">✍️ Nous allons améliorer cette réponse.</span>';
}
</script>
{/if}