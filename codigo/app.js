(function () {
  const CACHE_PREFIX = 'pt_cache_';
  const graficosStats = {};
  let usuarioAtual = null;
  let listasUsuario = [];

  async function api(acao, options = {}) {
    const isGet = !options.method || options.method === 'GET';
    const url = `api.php?acao=${acao}`;

    try {
      const res = await fetch(url, {
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        ...options
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || `Erro HTTP ${res.status}`);

      if (isGet && acao !== 'sessao') {
        localStorage.setItem(CACHE_PREFIX + acao, JSON.stringify({ ts: Date.now(), data }));
      }
      return data;
    } catch (err) {
      if (isGet && acao !== 'sessao') {
        const cached = localStorage.getItem(CACHE_PREFIX + acao);
        if (cached) return JSON.parse(cached).data;
      }
      throw err;
    }
  }

  function renderizarGrafico(canvasId, config) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return;
    if (graficosStats[canvasId]) {
      graficosStats[canvasId].destroy();
    }
    graficosStats[canvasId] = new Chart(canvas, config);
  }

  function criarModalDinamico() {
    if (document.getElementById('modal-obra-dinamico')) return;
    const div = document.createElement('div');
    div.id = 'modal-obra-dinamico';
    div.className = 'css-modal';
    div.innerHTML = `
      <div class="modal-box">
        <a href="#" class="modal-close-btn" id="fechar-modal-dinamico">✕</a>
        <div id="modal-obra-conteudo"></div>
      </div>
    `;
    document.body.appendChild(div);
    document.getElementById('fechar-modal-dinamico').addEventListener('click', (e) => {
      e.preventDefault();
      div.style.display = 'none';
    });
  }

  async function abrirModalObra(tmdbId, tipoMidia, itemAtual = null) {
    criarModalDinamico();
    const modal = document.getElementById('modal-obra-dinamico');
    const box = modal.querySelector('.modal-box');
    const conteudo = document.getElementById('modal-obra-conteudo');
    box.style.maxWidth = '620px';
    modal.style.display = 'flex';
    conteudo.innerHTML = '<p style="color:var(--pt-text-muted)">Carregando dados do TMDb...</p>';

    try {
      const det = await api(`detalhes&tipo=${tipoMidia}&id=${tmdbId}`);
      const titulo = det.title || det.name || 'Sem título';
      const img = det.backdrop_path || det.poster_path
        ? `https://image.tmdb.org/t/p/w500${det.backdrop_path || det.poster_path}`
        : '';

      conteudo.innerHTML = `
        ${img ? `<img src="${img}" style="width:100%;border-radius:0.75rem;margin-bottom:1rem;max-height:220px;object-fit:cover;">` : ''}
        <h3 class="modal-title">${titulo}</h3>
        <p style="font-size:0.82rem;color:#d1d5db;margin-bottom:1rem;">${det.overview || 'Sem sinopse disponível.'}</p>

        <div class="settings-form-grid">
          <div class="settings-field">
            <label class="settings-label">Status</label>
            <select id="obra-status" class="settings-select">
              <option value="assistindo" ${itemAtual?.status === 'assistindo' ? 'selected' : ''}>Assistindo</option>
              <option value="assistido" ${itemAtual?.status === 'assistido' ? 'selected' : ''}>Assistido</option>
              <option value="pretendo" ${itemAtual?.status === 'pretendo' ? 'selected' : ''}>Pretendo Assistir</option>
              <option value="reassistido" ${itemAtual?.status === 'reassistido' ? 'selected' : ''}>Reassistido</option>
              <option value="abandonado" ${itemAtual?.status === 'abandonado' ? 'selected' : ''}>Abandonado</option>
            </select>
          </div>
          <div class="settings-field">
            <label class="settings-label">Nota (1 a 10)</label>
            <input id="obra-nota" type="number" min="1" max="10" step="0.5" class="settings-input" value="${itemAtual?.nota ?? ''}">
          </div>
          <div class="settings-field full">
            <label class="settings-label">Opinião</label>
            <textarea id="obra-opiniao" class="settings-textarea">${itemAtual?.opiniao ?? ''}</textarea>
          </div>
          <div class="settings-field">
            <label><input type="checkbox" id="obra-fav" ${itemAtual?.favorito ? 'checked' : ''}> Favorita</label>
          </div>
          <div class="settings-field">
            <label><input type="checkbox" id="obra-spoiler" ${itemAtual?.contem_spoiler ? 'checked' : ''}> Contém spoiler</label>
          </div>
        </div>

        ${listasUsuario.length ? `
          <div style="display:flex;gap:0.5rem;margin-top:1rem;align-items:center;">
            <select id="obra-lista-select" class="settings-select" style="flex:1;">
              ${listasUsuario.map(l => `<option value="${l.id}">${l.titulo}</option>`).join('')}
            </select>
            <button type="button" id="btn-add-obra-lista" class="auth-neutral-btn">+ Adicionar à lista</button>
          </div>
        ` : ''}

        <div class="auth-flow-actions">
          ${itemAtual ? '<button type="button" id="btn-remover-obra" class="danger-btn">Remover do catálogo</button>' : ''}
          <button type="button" id="btn-salvar-obra" class="settings-btn">Salvar no catálogo</button>
        </div>
      `;

      document.getElementById('btn-salvar-obra').addEventListener('click', async () => {
        try {
          await api('salvar_obra', {
            method: 'POST',
            body: JSON.stringify({
              tmdb_id: tmdbId,
              tipo_midia: tipoMidia,
              formato: tipoMidia === 'tv' ? 'serie' : 'filme',
              status: document.getElementById('obra-status').value,
              nota: document.getElementById('obra-nota').value,
              opiniao: document.getElementById('obra-opiniao').value,
              favorito: document.getElementById('obra-fav').checked,
              contem_spoiler: document.getElementById('obra-spoiler').checked
            })
          });
          modal.style.display = 'none';
          await recarregarTudo();
        } catch (e) {
          alert(e.message);
        }
      });

      document.getElementById('btn-remover-obra')?.addEventListener('click', async () => {
        if (!confirm('Remover obra e apagar estatísticas dela?')) return;
        await api('remover_obra', {
          method: 'POST',
          body: JSON.stringify({ tmdb_id: tmdbId, tipo_midia: tipoMidia })
        });
        modal.style.display = 'none';
        await recarregarTudo();
      });

      document.getElementById('btn-add-obra-lista')?.addEventListener('click', async () => {
        try {
          const listaId = Number(document.getElementById('obra-lista-select').value);
          await api('adicionar_item_lista', {
            method: 'POST',
            body: JSON.stringify({
              lista_id: listaId,
              tmdb_id: tmdbId,
              tipo_midia: tipoMidia,
              formato: tipoMidia === 'tv' ? 'serie' : 'filme'
            })
          });
          alert('Obra adicionada à lista.');
          await carregarListas();
        } catch (e) {
          alert(e.message);
        }
      });
    } catch (e) {
      conteudo.innerHTML = `<p style="color:#fda4af">${e.message}</p>`;
    }
  }

  async function abrirPerfilPublico(userId) {
    criarModalDinamico();
    const modal = document.getElementById('modal-obra-dinamico');
    const box = modal.querySelector('.modal-box');
    const conteudo = document.getElementById('modal-obra-conteudo');

    box.style.maxWidth = '860px';
    modal.style.display = 'flex';
    conteudo.innerHTML = '<p style="color:var(--pt-text-muted)">Carregando perfil...</p>';

    try {
      const p = await api(`perfil_publico&id=${userId}`);
      const est = p.estatisticas || {};
      const conquistas = p.conquistas || [];

      const sintoniaHtml = p.sao_amigos
        ? (p.sintonia
            ? `<div style="margin:0.9rem 0;padding:0.75rem 1rem;border-radius:0.85rem;background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.3);color:var(--pt-cyan);font-weight:800;font-size:0.85rem;">🤝 Sintonia cultural: ${p.sintonia.sintonia_percentual}% (${p.sintonia.obras_em_comum} obras avaliadas em comum)</div>`
            : `<div style="margin:0.9rem 0;font-size:0.78rem;color:var(--pt-text-muted);">Sintonia disponível após 5 obras avaliadas em comum.</div>`)
        : '';

      const iconesTipo = { medalha: '🏆', namecard: '🪪', banner: '🌌' };
      const conquistasHtml = conquistas.length
        ? `<div class="achievements-grid" style="margin-bottom:0;">
            ${conquistas.map(c => `
              <article class="achievement-card" style="min-height:130px;padding:1rem;">
                <div class="achievement-icon">${iconesTipo[c.tipo] || '🏆'}</div>
                <div class="achievement-title">${c.titulo}</div>
                <span class="achievement-unlocked">${c.tipo}</span>
              </article>
            `).join('')}
          </div>`
        : '<p style="color:var(--pt-text-muted);font-size:0.82rem;">Nenhuma conquista desbloqueada ainda.</p>';

      conteudo.innerHTML = `
        <div class="profile-sidebar-card" style="margin-bottom:1.25rem;">
          <div class="profile-banner" style="height:120px;">
            ${p.banner_url ? `<img src="${p.banner_url}" alt="Banner">` : ''}
          </div>
          <div class="profile-body">
            <div class="avatar-wrapper">
              <img src="${p.avatar_url || ''}" alt="${p.nome}" class="profile-avatar-img">
            </div>
            <h2 class="profile-name">${p.nome}</h2>
            <p class="profile-status">@${p.username}${p.status_texto ? ' • ' + p.status_texto : ''}</p>
            <div class="quote-box">${p.bio || 'Sem biografia.'}</div>
            ${sintoniaHtml}
          </div>
        </div>

        <h3 style="font-size:1rem;font-weight:900;margin-bottom:0.75rem;color:var(--pt-cyan);">Visão Geral</h3>
        <div class="profile-cards-grid" style="margin-bottom:1.5rem;">
          <div class="profile-stat-card">
            <div class="card-info">
              <h3 class="card-title">Tempo total</h3>
              <div class="card-value">${est.tempo_total?.texto || '0d 0h 0m 0s'}</div>
            </div>
          </div>
          <div class="profile-stat-card">
            <div class="card-info">
              <h3 class="card-title">Total Filmes</h3>
              <div class="card-value">${est.total_filmes ?? 0}</div>
            </div>
          </div>
          <div class="profile-stat-card">
            <div class="card-info">
              <h3 class="card-title">Gênero predominante</h3>
              <div class="card-value">${est.genero_predominante || 'Nenhum'}</div>
            </div>
          </div>
          <div class="profile-stat-card">
            <div class="card-info">
              <h3 class="card-title">Total Episódios</h3>
              <div class="card-value">${est.total_episodios ?? 0}</div>
            </div>
          </div>
          <div class="profile-stat-card">
            <div class="card-info">
              <h3 class="card-title">Total Séries</h3>
              <div class="card-value">${est.total_series ?? 0}</div>
            </div>
          </div>
        </div>

        <h3 style="font-size:1rem;font-weight:900;margin-bottom:0.75rem;color:var(--pt-cyan);">Conquistas (${conquistas.length})</h3>
        ${conquistasHtml}
      `;
    } catch (e) {
      conteudo.innerHTML = `<p style="color:#fda4af">${e.message}</p>`;
    }
  }

  async function carregarCatalogo() {
    const grid = document.querySelector('.catalog-cards-grid');
    if (!grid) return;

    const { itens = [] } = await api('catalogo&pagina=1');

    const trackerBox = document.querySelector('.tracker-box');
    if (trackerBox) {
      const temDark = itens.some(i => Number(i.tmdb_id) === 70523 && i.tipo_midia === 'tv');
      trackerBox.style.display = temDark ? 'block' : 'none';
    }

    const grupos = { filme: 'Filmes', serie: 'Séries', animacao: 'Animações', documentario: 'Documentários' };
    let html = '';

    for (const [chave, titulo] of Object.entries(grupos)) {
      const bloco = itens.filter(i => (i.formato || 'filme') === chave);
      if (!bloco.length) continue;

      html += `<h3 style="grid-column:1/-1;margin:1rem 0 0.5rem;color:var(--pt-cyan);">${titulo} (${bloco.length})</h3>`;
      html += bloco.map(item => `
        <div class="media-card" data-status="${item.status}" data-fav="${item.favorito ? 'true' : 'false'}">
          <div class="media-thumb-box">
            <img src="${item.poster}" alt="${item.titulo}" class="media-thumb-img">
            <span class="media-badge-top-left">${titulo.toUpperCase()}</span>
            <span class="media-badge-top-right">★ ${item.nota ?? item.nota_tmdb}</span>
          </div>
          <div class="media-card-body">
            <div>
              <h3 class="media-card-title">${item.titulo}</h3>
              <div class="media-card-meta">${item.ano || ''}</div>
              <span class="status-indicator-tag status-${item.status}">${item.status}</span>
            </div>
            <div class="media-card-actions">
              <button type="button" class="btn-card-detail" data-open-id="${item.tmdb_id}" data-open-type="${item.tipo_midia}">Gerenciar</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    grid.innerHTML = html || '<p style="color:var(--pt-text-muted)">Seu catálogo está vazio. Use a aba Explorar para adicionar obras.</p>';

    grid.querySelectorAll('[data-open-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = Number(btn.dataset.openId);
        const type = btn.dataset.openType;
        const atual = itens.find(i => Number(i.tmdb_id) === id && i.tipo_midia === type);
        abrirModalObra(id, type, atual);
      });
    });
  }

  async function carregarEmAlta() {
    const grid = document.querySelector('.explore-ranked-grid');
    if (!grid) return;

    const itens = await api('tendencias');
    grid.innerHTML = itens.map((item, idx) => {
      const titulo = item.title || item.name;
      const tipo = item.media_type === 'tv' ? 'SÉRIE' : 'FILME';
      const img = item.backdrop_path || item.poster_path
        ? `https://image.tmdb.org/t/p/w500${item.backdrop_path || item.poster_path}`
        : '';
      return `
        <div class="media-card ${idx < 3 ? 'ranked-card' : ''}">
          <div class="media-thumb-box">
            <img src="${img}" alt="${titulo}" class="media-thumb-img">
            ${idx < 3 ? `<span class="rank-badge">${idx + 1}</span>` : ''}
            <span class="media-badge-top-left">${tipo}</span>
            <span class="media-badge-top-right">★ ${(item.vote_average || 0).toFixed(1)}</span>
          </div>
          <div class="media-card-body">
            <div>
              <h3 class="media-card-title">${titulo}</h3>
              <div class="media-card-meta">${(item.release_date || item.first_air_date || '').slice(0, 4)}</div>
            </div>
            <div class="media-card-actions">
              <button type="button" class="btn-card-detail" data-trend-id="${item.id}" data-trend-type="${item.media_type}">Ver / Adicionar</button>
            </div>
          </div>
        </div>
      `;
    }).join('');

    grid.querySelectorAll('[data-trend-id]').forEach(btn => {
      btn.addEventListener('click', () => abrirModalObra(Number(btn.dataset.trendId), btn.dataset.trendType));
    });
  }

  async function carregarRecomendacoes() {
    const grid = document.querySelector('.explore-recommendations-grid');
    if (!grid) return;

    const itens = await api('recomendacoes');
    grid.innerHTML = itens.map((item) => {
      const titulo = item.title || item.name;
      const tipo = item.media_type === 'tv' ? 'SÉRIE' : 'FILME';
      const img = item.backdrop_path || item.poster_path
        ? `https://image.tmdb.org/t/p/w500${item.backdrop_path || item.poster_path}`
        : '';
      return `
        <div class="media-card">
          <div class="media-thumb-box">
            <img src="${img}" alt="${titulo}" class="media-thumb-img">
            <span class="media-badge-top-left">${tipo}</span>
            <span class="media-badge-top-right">★ ${(item.vote_average || 0).toFixed(1)}</span>
          </div>
          <div class="media-card-body">
            <div>
              <h3 class="media-card-title">${titulo}</h3>
              <div class="media-card-meta">${(item.release_date || item.first_air_date || '').slice(0, 4)}</div>
            </div>
            <div class="media-card-actions">
              <button type="button" class="btn-card-detail" data-rec-id="${item.id}" data-rec-type="${item.media_type}">Ver / Adicionar</button>
            </div>
          </div>
        </div>
      `;
    }).join('') || '<p style="color:var(--pt-text-muted)">Adicione obras ao seu catálogo para receber recomendações.</p>';

    grid.querySelectorAll('[data-rec-id]').forEach(btn => {
      btn.addEventListener('click', () => abrirModalObra(Number(btn.dataset.recId), btn.dataset.recType));
    });
  }

  async function executarBusca() {
    const input = document.querySelector('.explore-search-input');
    const container = document.querySelector('#explore-view-search .explore-results');
    const q = input?.value.trim();
    if (!q || !container) return;

    const { tmdb, usuarios = [] } = await api(`buscar&q=${encodeURIComponent(q)}&pagina=1`);
    const results = tmdb?.results || [];
    const obras = results.filter(r => r.media_type === 'movie' || r.media_type === 'tv');

    container.innerHTML = `
      <section class="explore-result-group">
        <div class="explore-result-header"><h3 class="explore-result-title">Obras</h3><span class="explore-result-count">${obras.length}</span></div>
        <div class="explore-result-list">
          ${obras.map(o => `
            <div class="explore-result-item">
              <div class="explore-result-identity">
                <img class="explore-result-image" src="${o.poster_path ? 'https://image.tmdb.org/t/p/w200' + o.poster_path : ''}" alt="">
                <div>
                  <div class="explore-result-name">${o.title || o.name}</div>
                  <div class="explore-result-meta">${o.media_type === 'tv' ? 'Série' : 'Filme'} • ★ ${(o.vote_average || 0).toFixed(1)}</div>
                </div>
              </div>
              <button type="button" class="explore-result-action" data-search-id="${o.id}" data-search-type="${o.media_type}">Ver / Adicionar</button>
            </div>
          `).join('')}
        </div>
      </section>
      <section class="explore-result-group">
        <div class="explore-result-header"><h3 class="explore-result-title">Usuários</h3><span class="explore-result-count">${usuarios.length}</span></div>
        <div class="explore-result-list">
          ${usuarios.map(u => {
            let btnHtml = `<button type="button" class="explore-result-action" data-add-friend="${u.id}">Adicionar amigo</button>`;
            if (u.status_amizade === 'aceita') {
              btnHtml = `<button type="button" class="explore-result-action" disabled style="opacity:0.6;cursor:default;">Amigos ✓</button>`;
            } else if (u.status_amizade === 'enviada') {
              btnHtml = `<button type="button" class="explore-result-action" disabled style="opacity:0.6;cursor:default;">Solicitação enviada</button>`;
            } else if (u.status_amizade === 'recebida') {
              btnHtml = `<button type="button" class="explore-result-action" data-add-friend="${u.id}">Aceitar solicitação</button>`;
            }
            return `
              <div class="explore-result-item">
                <div class="explore-result-identity" style="cursor:pointer;" data-view-profile="${u.id}">
                  <img class="explore-result-image round" src="${u.avatar_url || ''}" alt="">
                  <div><div class="explore-result-name">@${u.username}</div><div class="explore-result-meta">${u.nome}</div></div>
                </div>
                <div style="display:flex;gap:0.5rem;">
                  <button type="button" class="explore-result-action" data-view-profile="${u.id}">Ver perfil</button>
                  ${btnHtml}
                </div>
              </div>
            `;
          }).join('')}
        </div>
      </section>
    `;

    container.querySelectorAll('[data-search-id]').forEach(btn => {
      btn.addEventListener('click', () => abrirModalObra(Number(btn.dataset.searchId), btn.dataset.searchType));
    });
    container.querySelectorAll('[data-view-profile]').forEach(el => {
      el.addEventListener('click', () => abrirPerfilPublico(Number(el.dataset.viewProfile)));
    });
    container.querySelectorAll('[data-add-friend]').forEach(btn => {
      btn.addEventListener('click', async () => {
        try {
          const res = await api('solicitar_amizade', {
            method: 'POST',
            body: JSON.stringify({ destinatario_id: Number(btn.dataset.addFriend) })
          });
          btn.disabled = true;
          btn.style.opacity = '0.6';
          btn.style.cursor = 'default';
          btn.textContent = res.status === 'aceita' ? 'Amigos ✓' : 'Solicitação enviada';
          carregarAmizades();
        } catch (e) {
          alert(e.message);
        }
      });
    });
  }

  async function abrirModalLista(listaId) {
    criarModalDinamico();
    const modal = document.getElementById('modal-obra-dinamico');
    const box = modal.querySelector('.modal-box');
    const conteudo = document.getElementById('modal-obra-conteudo');

    const lista = listasUsuario.find(l => Number(l.id) === Number(listaId));
    if (!lista) return;

    box.style.maxWidth = '720px';
    modal.style.display = 'flex';

    const itens = lista.itens || [];
    conteudo.innerHTML = `
      <h3 class="modal-title">${lista.titulo}</h3>
      <p style="font-size:0.82rem;color:var(--pt-text-muted);margin-bottom:1rem;">${lista.descricao || 'Sem descrição.'}</p>

      <div style="display:flex;gap:0.5rem;margin-bottom:1rem;">
        <input type="text" id="lista-busca-input" class="settings-input" placeholder="Buscar filme ou série para adicionar...">
        <button type="button" id="lista-busca-btn" class="settings-btn">Buscar</button>
      </div>
      <div id="lista-busca-resultados" style="margin-bottom:1.25rem;"></div>

      <h4 style="font-size:0.85rem;color:var(--pt-cyan);margin-bottom:0.6rem;">Obras na lista (${itens.length})</h4>
      <div class="explore-result-list" style="margin-bottom:1.25rem;">
        ${itens.length ? itens.map(it => `
          <div class="explore-result-item">
            <div class="explore-result-identity">
              ${it.poster ? `<img class="explore-result-image" src="${it.poster}" alt="">` : ''}
              <div>
                <div class="explore-result-name">${it.titulo}</div>
                <div class="explore-result-meta">${it.tipo_midia === 'tv' ? 'Série' : 'Filme'}</div>
              </div>
            </div>
            <button type="button" class="danger-btn" data-rm-item="${it.tmdb_id}" data-rm-type="${it.tipo_midia}">Remover</button>
          </div>
        `).join('') : '<p style="color:var(--pt-text-muted);font-size:0.82rem;">Nenhuma obra nesta lista ainda.</p>'}
      </div>

      <div class="auth-flow-actions">
        <button type="button" id="btn-excluir-lista" class="danger-btn">Excluir lista</button>
      </div>
    `;

    const buscarParaLista = async () => {
      const q = document.getElementById('lista-busca-input').value.trim();
      const resBox = document.getElementById('lista-busca-resultados');
      if (!q) return;
      resBox.innerHTML = '<p style="font-size:0.78rem;color:var(--pt-text-muted)">Buscando...</p>';
      const { tmdb } = await api(`buscar&q=${encodeURIComponent(q)}&pagina=1`);
      const obras = (tmdb?.results || []).filter(r => r.media_type === 'movie' || r.media_type === 'tv').slice(0, 6);
      resBox.innerHTML = obras.length ? obras.map(o => `
        <div class="explore-result-item" style="margin-bottom:0.5rem;">
          <div class="explore-result-identity">
            <img class="explore-result-image" src="${o.poster_path ? 'https://image.tmdb.org/t/p/w200' + o.poster_path : ''}" alt="">
            <div>
              <div class="explore-result-name">${o.title || o.name}</div>
              <div class="explore-result-meta">${o.media_type === 'tv' ? 'Série' : 'Filme'}</div>
            </div>
          </div>
          <button type="button" class="settings-btn" data-add-item="${o.id}" data-add-type="${o.media_type}">+ Adicionar</button>
        </div>
      `).join('') : '<p style="font-size:0.78rem;color:var(--pt-text-muted)">Nenhum resultado.</p>';

      resBox.querySelectorAll('[data-add-item]').forEach(btn => {
        btn.addEventListener('click', async () => {
          await api('adicionar_item_lista', {
            method: 'POST',
            body: JSON.stringify({
              lista_id: Number(lista.id),
              tmdb_id: Number(btn.dataset.addItem),
              tipo_midia: btn.dataset.addType,
              formato: btn.dataset.addType === 'tv' ? 'serie' : 'filme'
            })
          });
          await carregarListas();
          abrirModalLista(lista.id);
        });
      });
    };

    document.getElementById('lista-busca-btn').addEventListener('click', buscarParaLista);
    document.getElementById('lista-busca-input').addEventListener('keydown', (e) => { if (e.key === 'Enter') buscarParaLista(); });

    conteudo.querySelectorAll('[data-rm-item]').forEach(btn => {
      btn.addEventListener('click', async () => {
        await api('remover_item_lista', {
          method: 'POST',
          body: JSON.stringify({
            lista_id: Number(lista.id),
            tmdb_id: Number(btn.dataset.rmItem),
            tipo_midia: btn.dataset.rmType
          })
        });
        await carregarListas();
        abrirModalLista(lista.id);
      });
    });

    document.getElementById('btn-excluir-lista').addEventListener('click', async () => {
      if (!confirm(`Excluir a lista "${lista.titulo}"?`)) return;
      await api('excluir_lista', { method: 'POST', body: JSON.stringify({ lista_id: Number(lista.id) }) });
      modal.style.display = 'none';
      await carregarListas();
    });
  }
async function abrirListaCompartilhada(token) {
    criarModalDinamico();
    const modal = document.getElementById('modal-obra-dinamico');
    const box = modal.querySelector('.modal-box');
    const conteudo = document.getElementById('modal-obra-conteudo');

    box.style.maxWidth = '720px';
    modal.style.display = 'flex';
    conteudo.innerHTML = '<p style="color:var(--pt-text-muted)">Carregando lista compartilhada...</p>';

    try {
      const lista = await api(`ver_lista_compartilhada&token=${encodeURIComponent(token)}`);
      const itens = lista.itens || [];

      conteudo.innerHTML = `
        <h3 class="modal-title">${lista.titulo}</h3>
        <p style="font-size:0.78rem;color:var(--pt-cyan);margin-bottom:0.5rem;">Criada por @${lista.autor}</p>
        <p style="font-size:0.82rem;color:var(--pt-text-muted);margin-bottom:1rem;">${lista.descricao || 'Sem descrição.'}</p>

        <h4 style="font-size:0.85rem;color:var(--pt-cyan);margin-bottom:0.6rem;">Obras na lista (${itens.length})</h4>
        <div class="explore-result-list" style="margin-bottom:1.25rem;">
          ${itens.length ? itens.map(it => `
            <div class="explore-result-item">
              <div class="explore-result-identity">
                ${it.poster ? `<img class="explore-result-image" src="${it.poster}" alt="">` : ''}
                <div>
                  <div class="explore-result-name">${it.titulo}</div>
                  <div class="explore-result-meta">${it.tipo_midia === 'tv' ? 'Série' : 'Filme'}</div>
                </div>
              </div>
              <button type="button" class="explore-result-action" data-shared-id="${it.tmdb_id}" data-shared-type="${it.tipo_midia}">Ver obra</button>
            </div>
          `).join('') : '<p style="color:var(--pt-text-muted);font-size:0.82rem;">Lista vazia.</p>'}
        </div>

        <div class="auth-flow-actions">
          <button type="button" id="btn-copiar-lista-compartilhada" class="settings-btn">Copiar para Minhas Listas</button>
        </div>
      `;

      conteudo.querySelectorAll('[data-shared-id]').forEach(btn => {
        btn.addEventListener('click', () => abrirModalObra(Number(btn.dataset.sharedId), btn.dataset.sharedType));
      });

      document.getElementById('btn-copiar-lista-compartilhada')?.addEventListener('click', async () => {
        try {
          await api('seguir_lista', { method: 'POST', body: JSON.stringify({ token }) });
          alert('Lista copiada para Minhas Listas.');
          modal.style.display = 'none';
          await carregarListas();
        } catch (e) {
          alert(e.message);
        }
      });
    } catch (e) {
      conteudo.innerHTML = `<p style="color:#fda4af">${e.message}</p>`;
    }
  }
  async function carregarListas() {
    const grid = document.querySelector('.custom-lists-grid');
    if (!grid) return;
    const listas = await api('listas');
    listasUsuario = listas;
    grid.innerHTML = listas.map(l => `
      <article class="custom-list-card">
        <div class="custom-list-body">
          <div class="custom-list-topline">
            <h3 class="custom-list-title">${l.titulo}</h3>
            <span class="custom-list-count">${(l.itens || []).length} obras</span>
          </div>
          ${l.copiada_de ? `<span class="custom-list-origin">↳ Copiada de @${l.copiada_de}</span>` : ''}
          <p class="custom-list-description">${l.descricao || ''}</p>
          <div class="custom-list-actions">
            <button type="button" class="btn-open-list" data-open-lista="${l.id}">Ver / Editar</button>
            <button type="button" class="btn-share-list" data-share-token="${l.token_compartilhamento}">Copiar link</button>
          </div>
        </div>
      </article>
    `).join('') || '<p style="color:var(--pt-text-muted)">Nenhuma lista criada ainda.</p>';

    grid.querySelectorAll('[data-open-lista]').forEach(btn => {
      btn.addEventListener('click', () => abrirModalLista(Number(btn.dataset.openLista)));
    });

    grid.querySelectorAll('[data-share-token]').forEach(btn => {
      btn.addEventListener('click', () => {
        const link = `${location.origin}${location.pathname}?lista=${btn.dataset.shareToken}`;
        navigator.clipboard?.writeText(link);
        alert('Link copiado: ' + link);
      });
    });
  }

  async function carregarAmizades() {
    if (usuarioAtual?.menor_idade) return;
    const listas = document.querySelectorAll('#profile-view-friends .friends-list');
    if (listas.length < 2) return;

    const rows = await api('amizades');
    const pendentes = rows.filter(r => r.status === 'pendente' && Number(r.solicitante_id) !== Number(usuarioAtual.id));
    const amigos = rows.filter(r => r.status === 'aceita');

    listas[0].innerHTML = pendentes.map(p => `
      <article class="friend-card">
        <div class="friend-profile">
          <img class="friend-avatar" src="${p.avatar_url || ''}" alt="">
          <div class="friend-meta"><div class="friend-user">@${p.username}</div></div>
        </div>
        <div class="friend-actions">
          <button type="button" class="friend-action-btn friend-action-accept" data-amz="${p.id}" data-ok="1">Aceitar</button>
          <button type="button" class="friend-action-btn friend-action-decline" data-amz="${p.id}" data-ok="0">Recusar</button>
        </div>
      </article>
    `).join('') || '<p style="color:var(--pt-text-muted)">Sem solicitações pendentes.</p>';

    listas[1].innerHTML = amigos.map(a => `
      <article class="friend-card">
        <div class="friend-profile">
          <img class="friend-avatar" src="${a.avatar_url || ''}" alt="">
          <div class="friend-meta">
            <div class="friend-user">@${a.username}</div>
            <div class="friend-note">${a.sintonia ? `Sintonia: ${a.sintonia.sintonia_percentual}% (${a.sintonia.obras_em_comum} obras)` : 'Menos de 5 obras em comum'}</div>
          </div>
        </div>
        <div class="friend-actions">
          <button type="button" class="friend-action-btn" data-view-friend="${a.amigo_id}">Ver perfil</button>
          <button type="button" class="friend-action-btn friend-action-remove" data-amz="${a.id}" data-ok="0">Desfazer</button>
        </div>
      </article>
    `).join('') || '<p style="color:var(--pt-text-muted)">Nenhum amigo adicionado.</p>';

    document.querySelectorAll('#profile-view-friends [data-amz]').forEach(btn => {
      btn.addEventListener('click', async () => {
        await api('responder_amizade', {
          method: 'POST',
          body: JSON.stringify({ amizade_id: Number(btn.dataset.amz), aceitar: btn.dataset.ok === '1' })
        });
        carregarAmizades();
      });
    });

    document.querySelectorAll('#profile-view-friends [data-view-friend]').forEach(btn => {
      btn.addEventListener('click', () => abrirPerfilPublico(Number(btn.dataset.viewFriend)));
    });
  }

  async function carregarEstatisticas() {
    const est = await api('estatisticas_comunidade');

    const setTxt = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.textContent = val;
    };

    setTxt('stats-kpi-ativos', est.usuarios_ativos_30d ?? 0);
    setTxt('stats-kpi-obras', est.obras_catalogadas ?? 0);
    setTxt('stats-kpi-avaliacoes', est.avaliacoes_publicadas ?? 0);
    setTxt('stats-kpi-media', est.nota_media_geral ?? 0);

    setTxt('stats-rat-media', est.nota_media_geral ?? 0);
    setTxt('stats-rat-moda', est.nota_mais_frequente || '-');
    setTxt('stats-rat-opiniao', `${est.com_opiniao_pct ?? 0}%`);
    setTxt('stats-rat-spoiler', `${est.spoilers_pct ?? 0}%`);

    const opcoesBase = {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { labels: { color: '#F3F4F6' } } },
      scales: {
        x: { ticks: { color: '#9CA3AF' }, grid: { color: 'rgba(255,255,255,0.06)' } },
        y: { ticks: { color: '#9CA3AF' }, grid: { color: 'rgba(255,255,255,0.06)' }, beginAtZero: true }
      }
    };

    const generos = est.top_generos || [];
    renderizarGrafico('chart-generos', {
      type: 'bar',
      data: {
        labels: generos.map(g => g.nome),
        datasets: [{
          label: 'Obras',
          data: generos.map(g => g.total),
          backgroundColor: '#00E5FF',
          borderRadius: 6
        }]
      },
      options: { ...opcoesBase, indexAxis: 'y', plugins: { legend: { display: false } } }
    });

    const fmt = est.por_formato || {};
    renderizarGrafico('chart-formatos', {
      type: 'doughnut',
      data: {
        labels: ['Filmes', 'Séries', 'Animações', 'Documentários'],
        datasets: [{
          data: [fmt.filme || 0, fmt.serie || 0, fmt.animacao || 0, fmt.documentario || 0],
          backgroundColor: ['#00E5FF', '#8B24BE', '#F97316', '#10B981'],
          borderWidth: 0
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: '#F3F4F6' } } } }
    });

    const st = est.por_status || {};
    renderizarGrafico('chart-status', {
      type: 'bar',
      data: {
        labels: ['Assistido', 'Assistindo', 'Pretendo', 'Reassistido', 'Abandonado'],
        datasets: [{
          label: 'Registros',
          data: [st.assistido || 0, st.assistindo || 0, st.pretendo || 0, st.reassistido || 0, st.abandonado || 0],
          backgroundColor: ['#10B981', '#00E5FF', '#F97316', '#8B24BE', '#FB7185'],
          borderRadius: 6
        }]
      },
      options: { ...opcoesBase, plugins: { legend: { display: false } } }
    });

    renderizarGrafico('chart-notas', {
      type: 'bar',
      data: {
        labels: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'],
        datasets: [{
          label: 'Avaliações',
          data: est.distribuicao_notas || [],
          backgroundColor: '#8B24BE',
          borderRadius: 6
        }]
      },
      options: { ...opcoesBase, plugins: { legend: { display: false } } }
    });

    const tbodyObras = document.getElementById('stats-top-obras-body');
    if (tbodyObras) {
      const obras = est.top_obras || [];
      tbodyObras.innerHTML = obras.length
        ? obras.map((o, idx) => `
            <tr style="cursor:pointer;" data-stat-obra-id="${o.tmdb_id}" data-stat-obra-type="${o.tipo_midia}">
              <td>${idx + 1}</td>
              <td>${o.titulo}</td>
              <td>${o.total}</td>
              <td>★ ${o.media_nota}</td>
            </tr>
          `).join('')
        : '<tr><td colspan="4" style="color:var(--pt-text-muted)">Nenhuma obra catalogada ainda.</td></tr>';

      tbodyObras.querySelectorAll('[data-stat-obra-id]').forEach(el => {
        el.addEventListener('click', () => abrirModalObra(Number(el.dataset.statObraId), el.dataset.statObraType));
      });
    }
  }

  async function carregarAdmin() {
    if (!usuarioAtual?.isAdmin) return;

    const formatarBytes = (b) => {
      if (b < 1024) return b + ' B';
      if (b < 1048576) return (b / 1024).toFixed(1) + ' KB';
      return (b / 1048576).toFixed(2) + ' MB';
    };

    const desenharLinhaSvg = (svg, pontos) => {
      if (!svg || !pontos?.length) return;
      const max = Math.max(...pontos, 1);
      const passo = 420 / (pontos.length - 1);
      const coords = pontos.map((v, i) => {
        const x = Math.round(i * passo);
        const y = Math.round(88 - (v / max) * 70);
        return `${x},${y}`;
      });
      const poly = svg.querySelector('polyline');
      const area = svg.querySelector('path');
      if (poly) poly.setAttribute('points', coords.join(' '));
      if (area) area.setAttribute('d', `M${coords.join(' L')} L420,100 L0,100 Z`);
    };

    const dash = await api('admin_dashboard');
    const valores = document.querySelectorAll('#admin-view-dashboard .admin-metric-value');
    const periodos = document.querySelectorAll('#admin-view-dashboard .admin-metric-period');
    const variacoes = document.querySelectorAll('#admin-view-dashboard .admin-variation');
    const svgs = document.querySelectorAll('#admin-view-dashboard .admin-sparkline');

    if (valores.length >= 4) {
      valores[0].textContent = dash.novos_usuarios_30d;
      valores[1].textContent = dash.usuarios_ativos_30d;
      valores[2].textContent = dash.denuncias_abertas;
      valores[3].textContent = dash.denuncias_resolvidas;
    }

    periodos.forEach(p => { p.textContent = 'Últimos 30 dias'; });
    if (variacoes[0]) variacoes[0].textContent = `${dash.variacao_novos >= 0 ? '▲' : '▼'} ${Math.abs(dash.variacao_novos)}%`;

    desenharLinhaSvg(svgs[0], dash.series?.novos);
    desenharLinhaSvg(svgs[1], dash.series?.ativos);
    desenharLinhaSvg(svgs[2], dash.series?.abertas);
    desenharLinhaSvg(svgs[3], dash.series?.resolvidas);

    const apiResumo = document.querySelectorAll('#admin-view-dashboard .admin-api-summary-value');
    if (apiResumo[2]) apiResumo[2].textContent = dash.ultima_sincronizacao || 'Nunca';

    const tabelasAdmin = document.querySelectorAll('#admin-view-dashboard .admin-table tbody');
    if (tabelasAdmin[1]) {
      tabelasAdmin[1].innerHTML = (dash.retencao || []).map(r => `
        <tr>
          <td class="admin-table-strong">${r.mes}</td>
          <td class="admin-retention">${r.taxa}%</td>
        </tr>
      `).join('') || '<tr><td colspan="2">Sem dados suficientes</td></tr>';
    }

    const arm = dash.armazenamento || {};
    const storageTotal = document.querySelector('.admin-storage-value');
    if (storageTotal) storageTotal.textContent = formatarBytes(arm.total || 0);

    if (tabelasAdmin[2]) {
      tabelasAdmin[2].innerHTML = `
        <tr><td class="admin-table-strong">Armazenamento de mídia</td><td>${formatarBytes(arm.midia || 0)}</td></tr>
        <tr><td class="admin-table-strong">MySQL / MariaDB</td><td>${formatarBytes(arm.mysql || 0)}</td></tr>
        <tr><td class="admin-table-strong">Cache da API TMDb</td><td>${formatarBytes(arm.cache || 0)}</td></tr>
        <tr><td class="admin-table-strong">Logs e auditoria</td><td>${formatarBytes(arm.auditoria || 0)}</td></tr>
      `;
    }

    const recursos = Array.isArray(dash.tmdb_recursos) ? dash.tmdb_recursos : [];
    const tbodyTmdb = document.querySelector('#admin-view-dashboard .admin-table tbody');
    if (tbodyTmdb) {
      tbodyTmdb.innerHTML = recursos.map((r, idx) => {
        const rota = typeof r === 'string' ? r : r.rota;
        const nome = typeof r === 'string' ? r.replace('/', '').toUpperCase() : r.nome;
        return `
          <tr>
            <td><span class="admin-table-strong">${nome}</span></td>
            <td>${rota}</td>
            <td>Ativo • ${dash.cache_ttl} s</td>
            <td><button type="button" class="admin-action-btn" data-rm-rec="${idx}">Remover</button></td>
          </tr>
        `;
      }).join('');

      tbodyTmdb.querySelectorAll('[data-rm-rec]').forEach(btn => {
        btn.addEventListener('click', async () => {
          if (!confirm('Remover este recurso da lista?')) return;
          const novos = recursos.filter((_, i) => i !== Number(btn.dataset.rmRec));
          await api('admin_salvar_recursos', { method: 'POST', body: JSON.stringify({ recursos: novos }) });
          carregarAdmin();
        });
      });
    }

    const botoesTmdb = document.querySelectorAll('#admin-view-dashboard .admin-action-row .admin-action-btn');
    if (botoesTmdb[0] && !botoesTmdb[0].dataset.bound) {
      botoesTmdb[0].dataset.bound = '1';
      botoesTmdb[0].addEventListener('click', async (e) => {
        e.preventDefault();
        const nome = prompt('Nome do recurso (ex: Gêneros):');
        if (!nome) return;
        const rota = prompt('Rota da API TMDb (ex: /genre/movie/list):');
        if (!rota) return;
        const d = await api('admin_dashboard');
        const lista = Array.isArray(d.tmdb_recursos) ? d.tmdb_recursos : [];
        lista.push({ nome, rota });
        await api('admin_salvar_recursos', { method: 'POST', body: JSON.stringify({ recursos: lista }) });
        carregarAdmin();
      });
    }
    if (botoesTmdb[1] && !botoesTmdb[1].dataset.bound) {
      botoesTmdb[1].dataset.bound = '1';
      botoesTmdb[1].addEventListener('click', async (e) => {
        e.preventDefault();
        const res = await api('admin_limpar_cache', { method: 'POST' });
        alert(`Cache limpo (${res.removidos} arquivos).`);
        carregarAdmin();
      });
    }
    if (botoesTmdb[2] && !botoesTmdb[2].dataset.bound) {
      botoesTmdb[2].dataset.bound = '1';
      botoesTmdb[2].addEventListener('click', async (e) => {
        e.preventDefault();
        const novoTtl = prompt('Tempo de cache em segundos (mínimo 60):', String(dash.cache_ttl || 900));
        if (!novoTtl) return;
        await api('admin_config_cache', { method: 'POST', body: JSON.stringify({ cache_ttl: Number(novoTtl) }) });
        alert('Cache atualizado.');
        carregarAdmin();
      });
    }
    if (botoesTmdb[3] && !botoesTmdb[3].dataset.bound) {
      botoesTmdb[3].dataset.bound = '1';
      botoesTmdb[3].addEventListener('click', async (e) => {
        e.preventDefault();
        const nome = prompt('Nome da nova funcionalidade:');
        if (!nome) return;
        const rota = prompt('Rota ou observação (opcional):') || '';
        await api('admin_nova_funcionalidade', { method: 'POST', body: JSON.stringify({ nome, rota }) });
        alert(`Funcionalidade "${nome}" registrada na auditoria e configurações.`);
        carregarAdmin();
      });
    }

    const [abertas, resolvidas] = await Promise.all([
      api('admin_denuncias&status=aberta'),
      api('admin_denuncias&status=resolvida')
    ]);
    const todasDenuncias = [...abertas, ...resolvidas];
    const denEl = document.querySelector('#moderation-denuncias .moderation-list');
    if (denEl) {
      denEl.innerHTML = todasDenuncias.map(d => {
        const aberta = d.status === 'aberta';
        return `
          <article class="moderation-card report-item" data-report-status="${aberta ? 'open' : 'resolved'}">
            <div class="report-grid">
              <div class="moderation-user">
                <div class="moderation-user-meta">
                  <div class="moderation-user-label">Denunciante</div>
                  <div class="moderation-username">@${d.denunciante}</div>
                </div>
              </div>
              <div class="moderation-user">
                <div class="moderation-user-meta">
                  <div class="moderation-user-label">Alvo (${d.tipo_alvo})</div>
                  <div class="moderation-username">#${d.alvo_id}</div>
                </div>
              </div>
              <div>
                <div class="moderation-reason-title">Motivo</div>
                <div class="moderation-reason">${d.motivo}</div>
                <span class="moderation-status ${aberta ? 'moderation-status-open' : 'moderation-status-resolved'}">
                  ${aberta ? 'Em aberto' : 'Resolvida (' + (d.resolucao || '-') + ')'}
                </span>
              </div>
              <div class="moderation-actions">
                ${aberta ? `
                  <button type="button" class="moderation-action-btn moderation-action-suspend" data-den-id="${d.id}" data-den-res="suspender">Suspender</button>
                  <button type="button" class="moderation-action-btn moderation-action-ban" data-den-id="${d.id}" data-den-res="banir">Banir</button>
                  <button type="button" class="moderation-action-btn moderation-action-ignore" data-den-id="${d.id}" data-den-res="ignorar">Ignorar</button>
                ` : ''}
              </div>
            </div>
          </article>
        `;
      }).join('') || '<p style="color:var(--pt-text-muted)">Nenhuma denúncia registrada.</p>';

      denEl.querySelectorAll('[data-den-id]').forEach(btn => {
        btn.addEventListener('click', async () => {
          await api('admin_julgar_denuncia', {
            method: 'POST',
            body: JSON.stringify({ denuncia_id: Number(btn.dataset.denId), resolucao: btn.dataset.denRes })
          });
          carregarAdmin();
        });
      });
    }

    const contas = await api('admin_contas');
    const contasEl = document.querySelector('#moderation-contas .moderation-list');
    if (contasEl) {
      contasEl.innerHTML = contas.map(c => {
        const ehAdmin = Number(c.is_admin) === 1;
        const status = c.status_conta;

        let botoesStatus = `
          <button type="button" class="admin-account-btn suspend" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="suspender">Suspender</button>
          <button type="button" class="admin-account-btn ban" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="banir">Banir</button>
        `;
        if (status === 'suspensa') {
          botoesStatus = `
            <button type="button" class="admin-account-btn promote" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="reativar">Remover suspensão</button>
            <button type="button" class="admin-account-btn ban" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="banir">Banir</button>
          `;
        } else if (status === 'banida') {
          botoesStatus = `
            <button type="button" class="admin-account-btn promote" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="reativar">Desbanir</button>
          `;
        }

        return `
          <article class="moderation-card account-row">
            <div class="moderation-user">
              <div class="moderation-user-meta">
                <div class="moderation-username">@${c.username} (${status})</div>
                <div class="friend-note">${ehAdmin ? 'Administrador' : 'Cliente'}</div>
              </div>
            </div>
            <div class="account-detail">${c.ultima_atividade || '-'}</div>
            <div class="account-ip">${c.ultimo_ip || '-'}</div>
            <div class="admin-account-actions">
              ${botoesStatus}
              <button type="button" class="admin-account-btn ${ehAdmin ? 'demote' : 'promote'}" data-adm-u="${c.id}" data-adm-nome="${c.username}" data-adm-a="${ehAdmin ? 'rebaixar' : 'promover'}">
                ${ehAdmin ? 'Remover administrador' : 'Tornar administrador'}
              </button>
            </div>
          </article>
        `;
      }).join('');

      contasEl.querySelectorAll('[data-adm-u]').forEach(btn => {
        btn.addEventListener('click', async () => {
          const acao = btn.dataset.admA;
          const nome = btn.dataset.admNome;
          if (!confirm(`Confirmar ação "${acao}" para a conta @${nome}?`)) return;

          try {
            await api('admin_acao_conta', {
              method: 'POST',
              body: JSON.stringify({ usuario_id: Number(btn.dataset.admU), tipo: acao })
            });
            carregarAdmin();
          } catch (e) {
            alert(e.message);
          }
        });
      });
    }

    const renderAuditoria = (lista) => lista.map(a => `
      <article class="moderation-card audit-row">
        <div class="moderation-user">
          <div class="moderation-user-meta">
            <div class="moderation-username">${a.username ? '@' + a.username : 'Sistema'}</div>
          </div>
        </div>
        <div class="audit-action">${a.acao}${a.detalhes ? ' — ' + a.detalhes : ''}</div>
        <div class="audit-time">${a.criado_em}</div>
      </article>
    `).join('') || '<p style="color:var(--pt-text-muted)">Sem registros no período.</p>';

    const listasAudit = document.querySelectorAll('#moderation-auditoria .moderation-list');
    if (listasAudit[0]) {
      listasAudit[0].innerHTML = renderAuditoria(await api('admin_auditoria'));
    }
    if (listasAudit[1]) {
      listasAudit[1].innerHTML = renderAuditoria(await api('admin_auditoria&completo=1'));
    }

    const btnFiltrarAudit = document.querySelector('.audit-filter-btn');
    if (btnFiltrarAudit && !btnFiltrarAudit.dataset.bound) {
      btnFiltrarAudit.dataset.bound = '1';
      btnFiltrarAudit.addEventListener('click', async () => {
        const controles = document.querySelectorAll('.audit-filter-control');
        const qs = new URLSearchParams({
          completo: '1',
          data_ini: controles[0]?.value || '',
          data_fim: controles[1]?.value || '',
          usuario: controles[2]?.value || '',
          tipo: controles[3]?.value || ''
        });
        if (listasAudit[1]) {
          listasAudit[1].innerHTML = renderAuditoria(await api(`admin_auditoria&${qs.toString()}`));
        }
      });
    }
  }

  async function recarregarTudo() {
    const user = await api('sessao');
    usuarioAtual = user;
    document.getElementById('admin-role-state').checked = user.isAdmin;
    document.getElementById('header-user-handle').textContent = '@' + user.nome;
    document.getElementById('profile-user-name').textContent = user.nome;
    document.getElementById('profile-user-status').textContent = user.status_texto || '';
    const bioEl = document.getElementById('profile-user-bio');
    if (bioEl) bioEl.textContent = user.bio || '';
    if (user.avatar_url) {
      document.getElementById('header-user-avatar').src = user.avatar_url;
      document.getElementById('profile-user-avatar').src = user.avatar_url;
    }

    const statValues = document.querySelectorAll('#profile-view-overview .card-value');
    if (statValues.length >= 5 && user.estatisticas) {
      statValues[0].textContent = user.estatisticas.tempo_total.texto;
      statValues[1].textContent = user.estatisticas.total_filmes;
      statValues[2].textContent = user.estatisticas.genero_predominante || 'Nenhum';
      statValues[3].textContent = user.estatisticas.total_episodios;
      statValues[4].textContent = user.estatisticas.total_series;
    }

    document.getElementById('auth-state').checked = true;
    await Promise.allSettled([
      carregarCatalogo(),
      carregarEmAlta(),
      carregarRecomendacoes(),
      carregarListas(),
      carregarAmizades(),
      carregarEstatisticas(),
      carregarAdmin()
    ]);
      const tokenLista = new URLSearchParams(location.search).get('lista');
    if (tokenLista) {
      history.replaceState({}, '', location.pathname);
      abrirListaCompartilhada(tokenLista);
    }
  }

  document.getElementById('login-submit')?.addEventListener('click', async () => {
    const errEl = document.getElementById('login-error');
    try {
      await api('login', {
        method: 'POST',
        body: JSON.stringify({
          username: document.getElementById('login-username').value,
          password: document.getElementById('login-password').value
        })
      });
      errEl.classList.remove('visible');
      await recarregarTudo();
    } catch (e) {
      errEl.textContent = e.message;
      errEl.classList.add('visible');
    }
  });

  document.getElementById('logout-action')?.addEventListener('click', async () => {
    await api('logout', { method: 'POST' });
    document.getElementById('auth-state').checked = false;
  });

  document.querySelector('.menu-perfil ul li a')?.addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('tab-perfil-radio').checked = true;
    document.getElementById('profile-section-overview').checked = true;
    this.closest('details')?.removeAttribute('open');
  });

  document.getElementById('menu-edit-profile')?.addEventListener('click', function () {
    document.getElementById('tab-perfil-radio').checked = true;
    document.getElementById('profile-section-edit').checked = true;

    if (usuarioAtual) {
      document.getElementById('edit-display-name').value = usuarioAtual.nome || '';
      document.getElementById('edit-profile-bio').value = usuarioAtual.bio || '';
      if (usuarioAtual.avatar_url) {
        document.getElementById('edit-profile-avatar-preview').src = usuarioAtual.avatar_url;
      }
    }

    this.closest('details')?.removeAttribute('open');
  });

  document.querySelector('.explore-search-button')?.addEventListener('click', executarBusca);
  document.querySelector('.explore-search-input')?.addEventListener('keydown', (e) => { if (e.key === 'Enter') executarBusca(); });

  document.querySelector('.btn-create-list')?.addEventListener('click', async () => {
    const titulo = prompt('Título da nova lista:');
    if (!titulo) return;
    const descricao = prompt('Descrição (opcional):') || '';
    await api('criar_lista', { method: 'POST', body: JSON.stringify({ titulo, descricao }) });
    carregarListas();
  });

  document.querySelector('#modal-signup .settings-btn')?.addEventListener('click', async (e) => {
    e.preventDefault();
    const inputs = document.querySelectorAll('#modal-signup .settings-input, #modal-signup .settings-select');
    if (inputs[7].value !== inputs[8].value) return alert('As senhas não coincidem.');
    try {
      await api('cadastrar', {
        method: 'POST',
        body: JSON.stringify({
          nome: inputs[0].value,
          username: inputs[1].value,
          email: inputs[2].value,
          data_nascimento: inputs[3].value,
          cpf: inputs[4].value,
          genero: inputs[5].value,
          password: inputs[7].value
        })
      });
      alert('Conta criada com sucesso. Faça login.');
      location.hash = '';
    } catch (err) {
      alert(err.message);
    }
  });

  document.querySelectorAll('.ep-checkbox-native').forEach((chk, idx) => {
    chk.addEventListener('change', async () => {
      await api('marcar_episodio', {
        method: 'POST',
        body: JSON.stringify({ tmdb_id: 70523, temporada: 1, episodio: idx + 1, duracao_minutos: 48, assistido: chk.checked })
      });
      recarregarTudo();
    });
  });

  document.getElementById('edit-profile-photo')?.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    if (file) {
      document.getElementById('edit-profile-avatar-preview').src = URL.createObjectURL(file);
    }
  });

  document.querySelector('#profile-view-edit .settings-btn')?.addEventListener('click', async () => {
    try {
      const fileInput = document.getElementById('edit-profile-photo');
      const file = fileInput?.files?.[0];

      if (file) {
        const formData = new FormData();
        formData.append('avatar', file);
        const res = await fetch('api.php?acao=upload_avatar', { method: 'POST', body: formData });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Erro ao enviar foto.');
        fileInput.value = '';
      }

      await api('editar_perfil', {
        method: 'POST',
        body: JSON.stringify({
          nome: document.getElementById('edit-display-name').value,
          bio: document.getElementById('edit-profile-bio').value
        })
      });

      alert('Perfil atualizado.');
      await recarregarTudo();
    } catch (e) {
      alert(e.message);
    }
  });

  document.querySelector('#modal-delete-account .danger-btn')?.addEventListener('click', async () => {
    const senha = document.querySelector('#modal-delete-account .settings-input').value;
    try {
      await api('excluir_conta', { method: 'POST', body: JSON.stringify({ password: senha }) });
      alert('Conta anonimizada e encerrada.');
      location.hash = '';
      document.getElementById('auth-state').checked = false;
    } catch (e) {
      alert(e.message);
    }
  });

  recarregarTudo().catch(() => {});
})();
