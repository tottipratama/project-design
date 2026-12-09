<?php
/*
 * Template Name: Program Pelatihan
 */
get_header();

$beranda_page = get_page_by_path('beranda');
$beranda_url  = $beranda_page ? get_permalink($beranda_page) : '#';

$card_image = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80';
?>

<main class="training-catalog-page">

  
  <section class="catalog" id="pelatihan">
    <div class="container">

      <form class="search-row" id="searchForm" role="search">
        <label class="search-field">
          <span class="search-icon" aria-hidden="true">⌕</span>
          <input
            id="searchInput"
            type="search"
            placeholder="Cari pelatihan atau kompetensi..."
            aria-label="Cari pelatihan atau kompetensi"
          >
        </label>
        <button class="search-button" type="submit">Cari Pelatihan</button>
      </form>

      <div class="filters" aria-label="Filter pelatihan">
        <?php
        $filters = [
          'Kategori' => ['Keselamatan Kerja', 'Teknik', 'Manajemen'],
          'Metode' => ['Online', 'Offline', 'Hybrid'],
          'Sertifikasi' => ['Bersertifikat', 'Non Sertifikasi'],
          'Lokasi' => ['Yogyakarta', 'Jakarta', 'Bandung', 'Online'],
          'Urutkan' => ['Terbaru', 'Nama A–Z'],
        ];

        foreach ($filters as $label => $options) :
        ?>
          <div class="filter-wrap">
            <button
              class="filter-button"
              type="button"
              aria-expanded="false"
              data-label="<?php echo esc_attr($label); ?>"
            >
              <span class="filter-button-label"><?php echo esc_html($label); ?></span>
              <span class="filter-chevron" aria-hidden="true"></span>
            </button>

            <div class="filter-menu">
              <?php foreach ($options as $option) : ?>
                <button
                  class="filter-option"
                  type="button"
                  data-value="<?php echo esc_attr($option); ?>"
                >
                  <?php echo esc_html($option); ?>
                </button>
              <?php endforeach; ?>
              <button class="filter-option filter-clear" type="button" data-value="">
                Hapus pilihan
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <section class="course-section" aria-labelledby="certifiedHeading">
        <h2 id="certifiedHeading">Sertifikasi</h2>
        <div class="course-grid" id="certifiedCourses"></div>
        <nav
          class="pagination"
          id="certifiedPagination"
          aria-label="Halaman program sertifikasi"
        ></nav>
      </section>
    </div>
  </section>

  <section class="non-certified">
    <div class="container">
      <section class="course-section" aria-labelledby="nonCertifiedHeading">
        <h2 id="nonCertifiedHeading">Non Sertifikasi</h2>
        <div class="course-grid" id="nonCertifiedCourses"></div>
        <nav
          class="pagination"
          id="nonCertifiedPagination"
          aria-label="Halaman program non sertifikasi"
        ></nav>
      </section>
    </div>
  </section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const trainingUrl = <?php echo wp_json_encode(esc_url($beranda_url)); ?>;
  const cardImage = <?php echo wp_json_encode(esc_url($card_image)); ?>;

  const courses = [
    /* DATA SERTIFIKASI */
    {
      title: "Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi Tingkat 2",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: true,
      date: "12 September 2026",
      url: trainingUrl
    },
    {
      title: "Pelatihan Ahli K3 Umum",
      category: "Keselamatan Kerja",
      location: "Jakarta",
      method: "Online",
      certified: true,
      date: "20 September 2026",
      url: "#"
    },
    {
      title: "Pelatihan Petugas P3K di Tempat Kerja",
      category: "Keselamatan Kerja",
      location: "Bandung",
      method: "Offline",
      certified: true,
      date: "25 September 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Operator Forklift",
      category: "Teknik",
      location: "Jakarta",
      method: "Offline",
      certified: true,
      date: "2 Oktober 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Operator Crane",
      category: "Teknik",
      location: "Yogyakarta",
      method: "Hybrid",
      certified: true,
      date: "8 Oktober 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Ahli K3 Listrik",
      category: "Keselamatan Kerja",
      location: "Jakarta",
      method: "Online",
      certified: true,
      date: "14 Oktober 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Auditor Sistem Manajemen K3",
      category: "Manajemen",
      location: "Bandung",
      method: "Hybrid",
      certified: true,
      date: "21 Oktober 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Petugas Pemadam Kebakaran",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: true,
      date: "28 Oktober 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Teknisi K3 Ruang Terbatas",
      category: "Teknik",
      location: "Jakarta",
      method: "Offline",
      certified: true,
      date: "4 November 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Pengawas K3 Konstruksi",
      category: "Keselamatan Kerja",
      location: "Bandung",
      method: "Hybrid",
      certified: true,
      date: "11 November 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Ahli Higiene Industri",
      category: "Keselamatan Kerja",
      location: "Online",
      method: "Online",
      certified: true,
      date: "18 November 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Manajer Energi",
      category: "Manajemen",
      location: "Jakarta",
      method: "Hybrid",
      certified: true,
      date: "25 November 2026",
      url: "#"
    },
    {
      title: "Sertifikasi Operator Alat Berat",
      category: "Teknik",
      location: "Bandung",
      method: "Offline",
      certified: true,
      date: "8 Januari 2027",
      url: "#"
    },
    {
      title: "Sertifikasi Ahli K3 Lingkungan Kerja",
      category: "Keselamatan Kerja",
      location: "Online",
      method: "Hybrid",
      certified: true,
      date: "15 Januari 2027",
      url: "#"
    },
    {
      title: "Sertifikasi Petugas P3K Madya",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: true,
      date: "22 Januari 2027",
      url: "#"
    },

    /* DATA NON-SERTIFIKASI */
    {
      title: "Pelatihan Identifikasi Bahaya dan Penilaian Risiko",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: false,
      date: "15 September 2026",
      url: "#"
    },
    {
      title: "Pelatihan Budaya Keselamatan Kerja",
      category: "Manajemen",
      location: "Online",
      method: "Online",
      certified: false,
      date: "22 September 2026",
      url: "#"
    },
    {
      title: "Pelatihan Dasar Tanggap Darurat",
      category: "Keselamatan Kerja",
      location: "Bandung",
      method: "Offline",
      certified: false,
      date: "29 September 2026",
      url: "#"
    },
    {
      title: "Pelatihan Investigasi Insiden Kerja",
      category: "Keselamatan Kerja",
      location: "Jakarta",
      method: "Hybrid",
      certified: false,
      date: "5 Oktober 2026",
      url: "#"
    },
    {
      title: "Pelatihan Komunikasi Efektif di Tempat Kerja",
      category: "Manajemen",
      location: "Online",
      method: "Online",
      certified: false,
      date: "12 Oktober 2026",
      url: "#"
    },
    {
      title: "Pelatihan Penggunaan Alat Pelindung Diri",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: false,
      date: "19 Oktober 2026",
      url: "#"
    },
    {
      title: "Pelatihan Ergonomi dan Kesehatan Kerja",
      category: "Keselamatan Kerja",
      location: "Bandung",
      method: "Hybrid",
      certified: false,
      date: "26 Oktober 2026",
      url: "#"
    },
    {
      title: "Pelatihan Dasar Keselamatan Konstruksi",
      category: "Teknik",
      location: "Jakarta",
      method: "Offline",
      certified: false,
      date: "3 November 2026",
      url: "#"
    },
    {
      title: "Workshop Penyusunan Prosedur Kerja Aman",
      category: "Manajemen",
      location: "Online",
      method: "Online",
      certified: false,
      date: "10 November 2026",
      url: "#"
    },
    {
      title: "Pelatihan Pencegahan Kebakaran di Tempat Kerja",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: false,
      date: "17 November 2026",
      url: "#"
    },
    {
      title: "Pelatihan Pengelolaan Limbah Operasional",
      category: "Teknik",
      location: "Bandung",
      method: "Hybrid",
      certified: false,
      date: "24 November 2026",
      url: "#"
    },
    {
      title: "Pelatihan Kepemimpinan dan Pengembangan Tim",
      category: "Manajemen",
      location: "Jakarta",
      method: "Online",
      certified: false,
      date: "1 Desember 2026",
      url: "#"
    },
    {
      title: "Pelatihan Manajemen Risiko K3",
      category: "Manajemen",
      location: "Bandung",
      method: "Hybrid",
      certified: false,
      date: "6 Januari 2027",
      url: "#"
    },
    {
      title: "Pelatihan Keselamatan Kerja di Ketinggian",
      category: "Keselamatan Kerja",
      location: "Yogyakarta",
      method: "Offline",
      certified: false,
      date: "13 Januari 2027",
      url: "#"
    },
    {
      title: "Workshop Audit Internal Sistem K3",
      category: "Manajemen",
      location: "Jakarta",
      method: "Online",
      certified: false,
      date: "20 Januari 2027",
      url: "#"
    }
  ];

  const pageSize = 12;

  const sections = [
    {
      id: "certifiedCourses",
      paginationId: "certifiedPagination",
      certified: true
    },
    {
      id: "nonCertifiedCourses",
      paginationId: "nonCertifiedPagination",
      certified: false
    }
  ];

  const currentPages = {
    certifiedCourses: 1,
    nonCertifiedCourses: 1
  };

  const activeFilters = {
    category: "",
    method: "",
    certification: "",
    location: "",
    sort: ""
  };

  const searchInput = document.getElementById("searchInput");
  const catalogPage = document.querySelector(".training-catalog-page");
  const catalogRevealObserver =
    catalogPage &&
    !window.matchMedia("(prefers-reduced-motion: reduce)").matches &&
    "IntersectionObserver" in window
      ? new IntersectionObserver(entries => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              catalogRevealObserver.unobserve(entry.target);
            }
          });
        }, { threshold: 0.01 })
      : null;

  function observeCatalogElements(elements) {
    if (!catalogRevealObserver) return;

    elements.forEach((element, index) => {
      if (element.classList.contains("catalog-reveal")) return;

      element.classList.add("catalog-reveal");
      element.style.setProperty(
        "--catalog-reveal-delay",
        `${(index % 5) * 70}ms`
      );
      catalogRevealObserver.observe(element);
    });
  }

  if (catalogPage) {
    observeCatalogElements(
      catalogPage.querySelectorAll(
        ".course-section > h2:not(#certifiedHeading), .pagination"
      )
    );
  }

  function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;"
    })[character]);
  }

  function getFilteredCourses(isCertified) {
    const query = searchInput.value.trim().toLowerCase();

    let results = courses.filter(course => {
      const searchableText = [
        course.title,
        course.category,
        course.location,
        course.method,
        course.date
      ].join(" ").toLowerCase();

      const expectedCertification =
        activeFilters.certification === "bersertifikat" ? true :
        activeFilters.certification === "non sertifikasi" ? false :
        null;

      return course.certified === isCertified &&
        (!query || searchableText.includes(query)) &&
        (!activeFilters.category ||
          course.category.toLowerCase() === activeFilters.category) &&
        (!activeFilters.method ||
          course.method.toLowerCase() === activeFilters.method) &&
        (!activeFilters.location ||
          course.location.toLowerCase() === activeFilters.location) &&
        (expectedCertification === null ||
          course.certified === expectedCertification);
    });

    if (activeFilters.sort === "nama a–z") {
      results = [...results].sort((a, b) =>
        a.title.localeCompare(b.title, "id")
      );
    } else if (activeFilters.sort === "terbaru") {
      results = [...results].sort((a, b) =>
        new Date(a.date) - new Date(b.date)
      );
    }

    return results;
  }

  function getPaginationPages(currentPage, totalPages) {
    const visiblePages = Math.min(5, totalPages);
    let start = Math.max(1, currentPage - 2);
    let end = Math.min(totalPages, start + visiblePages - 1);

    start = Math.max(1, end - visiblePages + 1);

    return Array.from(
      { length: end - start + 1 },
      (_, index) => start + index
    );
  }

  function renderPagination(container, totalPages, sectionId) {
    if (!container) return;

    if (catalogRevealObserver) {
      container.querySelectorAll(".catalog-reveal").forEach(element => {
        catalogRevealObserver.unobserve(element);
      });
    }

    if (totalPages <= 1) {
      container.innerHTML = "";
      return;
    }

    const currentPage = currentPages[sectionId];
    const pages = getPaginationPages(currentPage, totalPages);

    container.innerHTML = `
      <button
        class="page-button arrow"
        type="button"
        data-page="${currentPage - 1}"
        aria-label="Halaman sebelumnya"
        ${currentPage === 1 ? "disabled" : ""}
      >‹</button>

      ${pages.map(page => `
        <button
          class="page-button ${page === currentPage ? "active" : ""}"
          type="button"
          data-page="${page}"
          aria-label="Halaman ${page}"
          aria-current="${page === currentPage ? "page" : "false"}"
        >${page}</button>
      `).join("")}

      <button
        class="page-button arrow"
        type="button"
        data-page="${currentPage + 1}"
        aria-label="Halaman berikutnya"
        ${currentPage === totalPages ? "disabled" : ""}
      >›</button>
    `;
  }

  function renderCourses() {
    sections.forEach(section => {
      const grid = document.getElementById(section.id);
      const pagination = document.getElementById(section.paginationId);

      if (!grid || !pagination) return;

      const filteredCourses = getFilteredCourses(section.certified);
      const totalPages = Math.max(
        1,
        Math.ceil(filteredCourses.length / pageSize)
      );

      currentPages[section.id] = Math.min(
        currentPages[section.id],
        totalPages
      );

      const currentPage = currentPages[section.id];
      const start = (currentPage - 1) * pageSize;
      const visibleCourses = filteredCourses.slice(start, start + pageSize);

      if (catalogRevealObserver) {
        grid.querySelectorAll(".catalog-reveal").forEach(element => {
          catalogRevealObserver.unobserve(element);
        });
      }

      if (visibleCourses.length === 0) {
        grid.innerHTML = `
          <p class="course-empty">
            Tidak ada program yang sesuai dengan pencarian atau filter.
          </p>
        `;
      } else {
        grid.innerHTML = visibleCourses.map(course => `
          <article class="course-card">
            <a class="course-card-link" href="${escapeHTML(course.url)}">
              <div class="course-image">
                <img src="${escapeHTML(cardImage)}" alt="" loading="lazy">
                <span class="course-badge">
                  ${course.certified ? "Sertifikasi" : "Pelatihan"}
                </span>
              </div>

              <div class="course-info">
                <h3>${escapeHTML(course.title)}</h3>
                <p class="course-meta">
                  ${escapeHTML(course.category)}
                  <span>|</span>
                  ${escapeHTML(course.location)}
                </p>
                <div class="course-date">
                  <span aria-hidden="true">▢</span>
                  ${escapeHTML(course.date)}
                </div>
              </div>
            </a>
          </article>
        `).join("");
      }

      renderPagination(pagination, totalPages, section.id);
      observeCatalogElements(
        grid.querySelectorAll(".course-card, .course-empty")
      );
      observeCatalogElements(pagination.querySelectorAll(".page-button"));
    });
  }

  document.getElementById("searchForm")?.addEventListener("submit", event => {
    event.preventDefault();
    currentPages.certifiedCourses = 1;
    currentPages.nonCertifiedCourses = 1;
    renderCourses();
  });

  searchInput?.addEventListener("input", () => {
    currentPages.certifiedCourses = 1;
    currentPages.nonCertifiedCourses = 1;
    renderCourses();
  });

  document.querySelectorAll(".pagination").forEach(container => {
    container.addEventListener("click", event => {
      const button = event.target.closest("[data-page]");
      if (!button || button.disabled) return;

      const page = Number(button.dataset.page);
      const section = sections.find(item =>
        item.paginationId === container.id
      );

      if (!section || !Number.isInteger(page) || page < 1) return;

      const total = getFilteredCourses(section.certified).length;
      const totalPages = Math.max(1, Math.ceil(total / pageSize));

      if (page > totalPages) return;

      currentPages[section.id] = page;
      renderCourses();

      document.getElementById(section.id)?.scrollIntoView({
        behavior: "smooth",
        block: "start"
      });
    });
  });

  document.querySelectorAll(".filter-button").forEach(button => {
    button.addEventListener("click", event => {
      event.stopPropagation();

      const menu = button.nextElementSibling;
      const willOpen = !menu.classList.contains("open");

      document.querySelectorAll(".filter-menu").forEach(item => {
        item.classList.remove("open");
      });

      document.querySelectorAll(".filter-button").forEach(item => {
        item.setAttribute("aria-expanded", "false");
      });

      if (willOpen) {
        menu.classList.add("open");
        button.setAttribute("aria-expanded", "true");
      }
    });
  });

  document.querySelectorAll(".filter-option").forEach(option => {
    option.addEventListener("click", event => {
      event.stopPropagation();

      const wrap = option.closest(".filter-wrap");
      const button = wrap.querySelector(".filter-button");
      const filterName = button.dataset.label;
      const value = option.dataset.value.trim().toLowerCase();

      if (filterName === "Kategori") activeFilters.category = value;
      if (filterName === "Metode") activeFilters.method = value;
      if (filterName === "Lokasi") activeFilters.location = value;

      if (filterName === "Sertifikasi") {
        activeFilters.certification =
          value === "bersertifikat" || value === "non sertifikasi"
            ? value
            : "";
      }

      if (filterName === "Urutkan") activeFilters.sort = value;

      const label = button.querySelector(".filter-button-label");

      if (value) {
        label.textContent = option.textContent.trim();
        button.classList.add("has-selection");
      } else {
        label.textContent = filterName;
        button.classList.remove("has-selection");

        if (filterName === "Kategori") activeFilters.category = "";
        if (filterName === "Metode") activeFilters.method = "";
        if (filterName === "Lokasi") activeFilters.location = "";
        if (filterName === "Sertifikasi") activeFilters.certification = "";
        if (filterName === "Urutkan") activeFilters.sort = "";
      }

      button.setAttribute("aria-expanded", "false");
      wrap.querySelector(".filter-menu").classList.remove("open");

      currentPages.certifiedCourses = 1;
      currentPages.nonCertifiedCourses = 1;
      renderCourses();
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".filter-menu").forEach(menu => {
      menu.classList.remove("open");
    });

    document.querySelectorAll(".filter-button").forEach(button => {
      button.setAttribute("aria-expanded", "false");
    });
  });

  renderCourses();
});
</script>

<?php get_footer(); ?>