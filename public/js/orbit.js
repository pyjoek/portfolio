(function () {
  const projects = window.JIA_PROJECTS || [];
  const ringsEl = document.getElementById('rings');
  const focusEl = document.getElementById('focus');
  const focusImage = document.getElementById('focus-image');
  const focusTitle = document.getElementById('focus-title');
  const focusMeta = document.getElementById('focus-meta');
  const focusTags = document.getElementById('focus-tags');
  const focusDesc = document.getElementById('focus-desc');
  const focusLink = document.getElementById('focus-link');
  const toggleBtn = document.getElementById('toggle-spin');
  const iconPause = document.getElementById('icon-pause');
  const iconPlay = document.getElementById('icon-play');

  if (!projects.length) {
    ringsEl.innerHTML = '<p style="text-align:center;color:var(--muted);padding:4rem 1rem">No projects yet. <a href="admin/" style="color:var(--primary)">Add some in Admin</a></p>';
    return;
  }

  let activeId = projects[0].id;
  let stopped = false;
  let hovering = false;

  function splitRings(items) {
    if (items.length <= 3) return { outer: items, inner: [] };
    const outerCount = Math.ceil(items.length * 0.6);
    return { outer: items.slice(0, outerCount), inner: items.slice(outerCount) };
  }

  function showFocus(p) {
    activeId = p.id;
    focusEl.hidden = false;

    focusImage.innerHTML = p.image_url
      ? `<img src="${escapeAttr(p.image_url)}" alt="${escapeAttr(p.title)}">`
      : '';

    focusTitle.textContent = p.title;
    focusMeta.textContent = [p.category, p.year].filter(Boolean).join(' · ');
    focusTags.innerHTML = (p.tags || []).map(t => `<span>${escapeHtml(t)}</span>`).join('');
    focusDesc.textContent = p.description || '';

    if (p.link) {
      focusLink.href = p.link;
      focusLink.hidden = false;
    } else {
      focusLink.hidden = true;
    }

    // Update active nodes
    document.querySelectorAll('.node button').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.id === p.id);
    });
  }

  function buildRing(items, radius, nodeSize, direction, speed) {
    const ring = document.createElement('div');
    ring.className = 'ring' + (direction === 'ccw' ? ' ccw' : '');
    ring.style.setProperty('--speed', speed + 's');

    const circle = document.createElement('div');
    circle.className = 'ring-circle';
    circle.style.inset = `calc(50% - var(--s) * ${radius})`;
    ring.appendChild(circle);

    items.forEach((p, i) => {
      const angle = (360 / items.length) * i;
      const node = document.createElement('div');
      node.className = 'node';
      node.style.transform = `rotate(${angle}deg) translateX(calc(var(--s) * ${radius})) rotate(${-angle}deg) translateZ(0)`;
      // node.style.transform = `rotate(${angle}deg) translateX(calc(var(--s) * ${radius})) rotate(${-angle}deg)`;

      const wrap = document.createElement('div');
      wrap.className = 'node-wrap';
      wrap.style.setProperty('--speed', speed + 's');

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.dataset.id = p.id;
      btn.setAttribute('aria-label', 'Show ' + p.title);
      btn.style.setProperty('--node-size', `calc(var(--s) * ${nodeSize})`);

      if (p.image_url) {
        const img = document.createElement('img');
        img.src = p.image_url;
        img.alt = '';
        img.loading = 'lazy';
        btn.appendChild(img);
      } else {
        const ph = document.createElement('span');
        ph.className = 'placeholder';
        ph.textContent = (p.title || '?').charAt(0);
        btn.appendChild(ph);
      }

      btn.addEventListener('mouseenter', () => {
        hovering = true;
        updatePause();
        showFocus(p);
      });
      btn.addEventListener('mouseleave', () => {
        hovering = false;
        updatePause();
      });
      btn.addEventListener('focus', () => showFocus(p));
      btn.addEventListener('click', () => showFocus(p));

      wrap.appendChild(btn);
      node.appendChild(wrap);
      ring.appendChild(node);
    });

    return ring;
  }

  function updatePause() {
    const paused = stopped || hovering;
    document.querySelectorAll('.ring').forEach(r => {
      r.classList.toggle('paused', paused);
    });
    iconPause.style.display = stopped ? 'none' : '';
    iconPlay.style.display = stopped ? '' : 'none';
    toggleBtn.setAttribute('aria-label', stopped ? 'Play rotation' : 'Pause rotation');
  }

  function render() {
    ringsEl.innerHTML = '';
    const { outer, inner } = splitRings(projects);
    ringsEl.appendChild(buildRing(outer, 0.42, 0.11, 'cw', 70));
    if (inner.length) {
      ringsEl.appendChild(buildRing(inner, 0.29, 0.09, 'ccw', 50));
    }
    showFocus(projects.find(p => p.id === activeId) || projects[0]);
    updatePause();
  }

  toggleBtn.addEventListener('click', () => {
    stopped = !stopped;
    updatePause();
  });

  function escapeHtml(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
  function escapeAttr(s) {
    return escapeHtml(s).replace(/'/g, '&#39;');
  }

  render();
})();
