/* Interaksi saja. Seluruh konten sudah berupa HTML statis. */
const menuButton = document.getElementById('menuButton');
const navLinks = document.getElementById('navLinks');

if (menuButton && navLinks) {
  menuButton.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', String(isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
  });
}

document.querySelectorAll('input[data-digits-only]').forEach(input => {
  input.addEventListener('input', () => {
    input.value = input.value.replace(/[^0-9]/g, '');
  });
});

const navbar = document.querySelector('.navbar');
const hero = document.querySelector('.hero');
const searchButton = document.getElementById('searchButton');
const searchForm = document.getElementById('navbarSearch');
const searchInput = document.getElementById('navbarSearchInput');
const searchResults = document.getElementById('navbarSearchResults');

if (navbar && searchButton && searchForm && searchInput && searchResults) {
  let searchTimer;
  let activeSearch;

  const clearSearchResults = () => {
    searchResults.replaceChildren();
    searchResults.hidden = true;
  };

  const search = async () => {
    const query = searchInput.value.trim();

    if (query.length < 2) {
      if (activeSearch) activeSearch.abort();
      clearSearchResults();
      return;
    }

    if (activeSearch) activeSearch.abort();
    activeSearch = new AbortController();
    const controller = activeSearch;
    const endpoint = new URL(searchForm.dataset.searchEndpoint, window.location.href);
    endpoint.searchParams.set('search', query);
    endpoint.searchParams.set('per_page', '5');

    searchResults.replaceChildren();
    searchResults.textContent = 'Mencari...';
    searchResults.hidden = false;

    try {
      const response = await fetch(endpoint, { signal: controller.signal });
      if (!response.ok) {
        throw new Error(`Search request failed with status ${response.status}`);
      }

      const items = await response.json();
      if (controller !== activeSearch) return;

      searchResults.replaceChildren();

      if (!Array.isArray(items) || items.length === 0) {
        searchResults.textContent = 'Tidak ada hasil yang cocok.';
        return;
      }

      const list = document.createElement('ul');
      list.className = 'navbar-search-result-list';

      items.forEach(item => {
        if (typeof item.url !== 'string' || typeof item.title !== 'string') return;

        const listItem = document.createElement('li');
        const link = document.createElement('a');
        link.href = item.url;
        link.textContent = item.title;
        listItem.append(link);
        list.append(listItem);
      });

      if (list.childElementCount === 0) {
        searchResults.textContent = 'Tidak ada hasil yang cocok.';
        return;
      }

      searchResults.append(list);
    } catch (error) {
      if (error.name === 'AbortError') return;
      if (controller !== activeSearch) return;

      console.error('Pencarian gagal:', error);
      searchResults.textContent = 'Pencarian gagal. Silakan coba lagi.';
    }
  };

  const closeSearch = () => {
    searchForm.hidden = true;
    searchButton.setAttribute('aria-expanded', 'false');
    searchButton.setAttribute('aria-label', 'Cari');
    clearTimeout(searchTimer);
    if (activeSearch) activeSearch.abort();
    clearSearchResults();
  };

  searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(search, 250);
  });

  searchForm.addEventListener('submit', event => {
    event.preventDefault();
    clearTimeout(searchTimer);
    search();
  });

  searchButton.addEventListener('click', () => {
    const shouldOpen = searchForm.hidden;
    searchForm.hidden = !shouldOpen;
    searchButton.setAttribute('aria-expanded', String(shouldOpen));
    searchButton.setAttribute('aria-label', shouldOpen ? 'Tutup pencarian' : 'Cari');

    if (shouldOpen) {
      searchInput.focus();
    }
  });

  document.addEventListener('click', event => {
    if (event.target instanceof Node && !navbar.contains(event.target)) {
      closeSearch();
    }
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !searchForm.hidden) {
      closeSearch();
      searchButton.focus();
    }
  });
}

if (navbar) {
  const getBackgroundLuminance = element => {
    const backgrounds = [];

    for (let current = element; current && current !== document.documentElement; current = current.parentElement) {
      const match = getComputedStyle(current).backgroundColor.match(/rgba?\(([^)]+)\)/);
      if (!match) continue;

      const values = match[1].split(',').map(value => parseFloat(value.trim()));
      const alpha = values.length > 3 ? values[3] : 1;

      if (alpha > 0) {
        backgrounds.push([values[0], values[1], values[2], alpha]);
      }
    }

    const color = [255, 255, 255];

    backgrounds.reverse().forEach(([red, green, blue, alpha]) => {
      color[0] = red * alpha + color[0] * (1 - alpha);
      color[1] = green * alpha + color[1] * (1 - alpha);
      color[2] = blue * alpha + color[2] * (1 - alpha);
    });

    const channels = color.map(value => {
      const channel = value / 255;
      return channel <= 0.04045
        ? channel / 12.92
        : ((channel + 0.055) / 1.055) ** 2.4;
    });

    return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
  };

  const updateNavbarContrast = () => {
    const sampleY = Math.min(navbar.offsetHeight + 1, window.innerHeight - 1);
    const backgroundElement = document.elementFromPoint(window.innerWidth / 2, sampleY);
    const heroHasImage = hero && getComputedStyle(hero).backgroundImage !== 'none';
    const isDarkHero = heroHasImage && hero.contains(backgroundElement);
    const luminance = isDarkHero
      ? 0
      : getBackgroundLuminance(backgroundElement);

    navbar.classList.toggle('scrolled', luminance > 0.42);
  };

  updateNavbarContrast();
  window.addEventListener('scroll', updateNavbarContrast, { passive: true });
  window.addEventListener('resize', updateNavbarContrast);
}

// Pagination
document.querySelectorAll('.pager').forEach(p=>p.addEventListener('click',e=>{
  const v=e.target.dataset.p;if(!v)return;
  const nums=[...p.querySelectorAll('button:not(.nav-b)')];
  let cur=nums.findIndex(b=>b.classList.contains('on'))+1;
  cur=v==='-1'?Math.max(1,cur-1):v==='+1'?Math.min(nums.length,cur+1):+v;
  nums.forEach((b,i)=>b.classList.toggle('on',i+1===cur));
}));
// Accordion modul
document.querySelectorAll('.acc>button').forEach(b=>b.onclick=()=>b.parentElement.classList.toggle('closed'));
// Tab aktif saat scroll
const tabs=[...document.querySelectorAll('.tabs a')];
if(tabs.length){const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)tabs.forEach(t=>t.classList.toggle('on',t.getAttribute('href')==='#'+e.target.id))}),{rootMargin:'-30% 0px -60% 0px'});
tabs.forEach(t=>{const s=document.querySelector(t.getAttribute('href'));s&&io.observe(s)})}
// Validasi form
document.querySelectorAll('form[data-validate]').forEach(f=>f.addEventListener('submit',e=>{e.preventDefault();let ok=true;
f.querySelectorAll('[required]').forEach(i=>{const bad=!i.value.trim();i.closest('.field').classList.toggle('invalid',bad);if(bad)ok=false});
if(ok){/* TODO: kirim ke backend / lanjut ke langkah 2 */alert('Data tersimpan (demo frontend).')}}));

const aboutPage = document.querySelector('.about-page');
if (aboutPage && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const revealItems = aboutPage.querySelectorAll([
    '.stat-item',
    '.story-image',
    '.story-copy',
    '.vision-card',
    '.mission-card',
    '.section-heading',
    '.value-card',
    '.about-cta > div',
    '.about-cta > a'
  ].join(','));

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealItems.forEach((item, index) => {
      item.classList.add('about-reveal');
      item.style.setProperty('--about-reveal-delay', `${(index % 4) * 90}ms`);
      revealObserver.observe(item);
    });
  }
}

const trainingPage = document.querySelector('.beranda-page');
if (trainingPage && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const revealItems = trainingPage.querySelectorAll([
    '.fact-item',
    '.detail-tab',
    '.content-section > h2',
    '#overview .overview-text',
    '.module-accordion',
    '.checklist-row',
    '.schedule-table',
    '.recommended-inner > h2',
    '.recommended-card'
  ].join(','));

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.01 });

    revealItems.forEach((item, index) => {
      item.classList.add('beranda-reveal');
      item.style.setProperty('--beranda-reveal-delay', `${(index % 4) * 90}ms`);
      revealObserver.observe(item);
    });
  }
}

const editorialPages = document.querySelectorAll('.articles-page, .activities-page');
if (
  editorialPages.length &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
  'IntersectionObserver' in window
) {
  const editorialObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        editorialObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.01 });

  editorialPages.forEach(page => {
    const revealItems = page.querySelectorAll(
      page.matches('.articles-page')
        ? '.articles-toolbar, .article-card, .pagination, .no-articles'
        : '.activities-toolbar, .activity-card, .activities-pagination, .no-activities, .activities-cta > div, .activities-cta > a'
    );

    revealItems.forEach((item, index) => {
      item.classList.add('editorial-reveal');
      item.style.setProperty('--editorial-reveal-delay', `${(index % 4) * 80}ms`);
      editorialObserver.observe(item);
    });
  });
}