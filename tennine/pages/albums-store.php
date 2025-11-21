<?php
// pages/albums-store.php
session_start();
require_once __DIR__ . '/../includes/db.php';

// -------- PAGINATION --------
$perPage = 24;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// COUNT TOTAL
$total = (int) $pdo->query("SELECT COUNT(*) FROM albums")->fetchColumn();
$totalPages = (int) ceil($total / $perPage);

// FETCH PAGINATED ALBUMS
$stmt = $pdo->prepare("
    SELECT id, title, artist, cover_path, description, release_date, created_at, category
    FROM albums
    ORDER BY release_date DESC, created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="/css/albums.css">

<!-- ##### Breadcumb Area Start ##### -->
<section class="breadcumb-area bg-img bg-overlay" style="background-image: url(/img/bg-img/breadcumb5.jpg);">
    <div class="bradcumbContent">
        <p>Что нового?</p>
        <h2>Недавние релизы</h2>
    </div>
</section>
<!-- ##### Breadcumb Area End ##### -->

<!-- ##### Album Category Area Start ##### -->
<section class="albums-page section-padding-100">
    <div class="container">

        <!-- SEARCH -->
        <div class="album-search mb-30">
            <div class="search-wrapper">
                <i class="fa fa-search search-icon"></i>
                <input type="text" id="albumSearchInput" placeholder="Поиск по альбомам, артистам, трекам...">
            </div>
            <p id="searchEmpty" class="search-empty">Ничего не найдено</p>
        </div>

        <!-- TYPE FILTER -->
        <div class="album-type-filter mb-20">
            <button class="type-btn active" data-type="*">Все</button>
            <button class="type-btn" data-type="album">Альбомы</button>
            <button class="type-btn" data-type="ep">EP</button>
            <button class="type-btn" data-type="single">Синглы</button>
        </div>

        <!-- ALBUMS GRID -->
        <div class="albums-grid" id="albumsGrid">
            <?php foreach ($albums as $a):
                $title = trim($a['title']);
                $cover = '/' . ltrim($a['cover_path'] ?? 'img/bg-img/a1.jpg', '/');

                $catMap = [
                    'album' => 'АЛЬБОМ',
                    'ep' => 'EP',
                    'single' => 'СИНГЛ',
                ];
                $catKey = strtolower($a['category'] ?? '');
                $catLabel = $catMap[$catKey] ?? '';
                ?>

                <article class="album-item" data-type="<?= htmlspecialchars($a['category'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    data-album-id="<?= (int) $a['id'] ?>">

                    <div class="album-link open-album" data-id="<?= (int) $a['id'] ?>"
                        aria-label="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="album-cover">
                            <img src="<?= htmlspecialchars($cover, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">

                            <!-- PLAY на карточке -->
                            <button class="album-play-btn track-play" data-album-id="<?= (int) $a['id'] ?>"
                                data-type="album" data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                                data-artist="<?= htmlspecialchars($a['artist'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                data-cover="<?= htmlspecialchars($cover, ENT_QUOTES, 'UTF-8') ?>">
                                <i class="fa fa-play"></i>
                            </button>
                        </div>

                        <div class="album-meta">
                            <h5 class="album-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h5>
                            <p class="album-artist"><?= htmlspecialchars($a['artist'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

                            <?php if ($catLabel): ?>
                                <p class="album-category"><?= $catLabel ?></p>
                            <?php endif; ?>

                            <p class="album-year">
                                <?php
                                $dateStr = $a['release_date'] ?: ($a['created_at'] ?? date('Y-m-d'));
                                echo htmlspecialchars(date('Y', strtotime($dateStr)), ENT_QUOTES, 'UTF-8');
                                ?>
                            </p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- PAGINATION -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="page-link <?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <!-- РАСШИРЕННЫЙ РЕЗУЛЬТАТ ПОИСКА -->
        <div class="search-extended-results">
            <!-- сюда полностью подставляется ответ search_albums.php -->
        </div>

    </div>
</section>
<!-- ##### Album Category Area End ##### -->

<!-- ##### Contact Area Start ##### -->
<section class="contact-area section-padding-100 bg-img bg-overlay bg-fixed has-bg-img"
    style="background-image: url(/img/bg-img/bg-2.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading white wow fadeInUp" data-wow-delay="100ms">
                    <p>Наши контакты</p>
                    <h2>Связаться</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- Contact Form Area -->
                <div class="contact-form-area">
                    <form action="#" method="post">
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="100ms">
                                    <input type="text" class="form-control" id="name" placeholder="Ваше Имя">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="200ms">
                                    <input type="email" class="form-control" id="email" placeholder="E-mail">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="300ms">
                                    <input type="text" class="form-control" id="subject" placeholder="Предложение">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group wow fadeInUp" data-wow-delay="400ms">
                                    <textarea name="message" class="form-control" id="message" cols="30" rows="10"
                                        placeholder="Сообщение"></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center wow fadeInUp" data-wow-delay="500ms">
                                <button class="btn oneMusic-btn mt-30" type="submit">
                                    Отправить <i class="fa fa-angle-double-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Contact Area End ##### -->

<!-- Album Modal (injected here) -->
<div id="albumModalWrapper" aria-hidden="true"></div>

<script>
    (function () {
        const grid = document.getElementById('albumsGrid');
        let items = Array.from(grid.querySelectorAll('.album-item'));
        const wrapper = document.getElementById('albumModalWrapper');

        const originalGridHTML = grid.innerHTML;

        // lazy
        document.querySelectorAll('.album-cover img').forEach(img => {
            img.loading = "lazy";
        });

        const searchInput = document.getElementById("albumSearchInput");
        const typeButtons = document.querySelectorAll(".type-btn");
        const emptyMsg = document.getElementById("searchEmpty");
        const extendedBox = document.querySelector(".search-extended-results");

        let currentType = "*";
        let searchTimer = null;

        function rebuildItems() {
            items = Array.from(grid.querySelectorAll('.album-item'));
        }

        function resetGrid() {
            grid.innerHTML = originalGridHTML;
            rebuildItems();

            if (emptyMsg) emptyMsg.classList.remove('show');
            if (extendedBox) extendedBox.innerHTML = "";

            if (window.initPlayerButtons) window.initPlayerButtons();
            if (window.playerAPI) {
                window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
                window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
                window.playerAPI.updateAlbumGlow && window.playerAPI.updateAlbumGlow();
            }
        }

        // фильтр только по типу
        function applyTypeFilterOnly() {
            rebuildItems();
            items.forEach(it => {
                const category = (it.dataset.type || "").toLowerCase();
                const matches = (currentType === '*') || (category === currentType);
                it.classList.toggle('hidden', !matches);
            });

            if (!emptyMsg) return;
            const visibleCount = items.filter(it => !it.classList.contains('hidden')).length;
            emptyMsg.classList.toggle('show', visibleCount === 0);
        }

        // поиск по БД
        function performSearch() {
            const q = (searchInput?.value || "").trim();

            if (!q) {
                resetGrid();
                document.querySelector(".search-extended-results").innerHTML = "";
                if (currentType !== '*') applyTypeFilterOnly();
                return;
            }

            const params = new URLSearchParams({
                q: q,
                type: currentType || '*'
            });

            fetch('/actions/search_albums.php?' + params.toString())
                .then(r => r.text())
                .then(html => {

                    if (extendedBox) extendedBox.innerHTML = html;

                    const temp = document.createElement('div');
                    temp.innerHTML = html;

                    const albumsGrid = temp.querySelector('.search-albums-grid');
                    if (albumsGrid) {
                        grid.innerHTML = albumsGrid.innerHTML;
                    } else {
                        grid.innerHTML = "";
                    }
                    rebuildItems();

                    if (window.initPlayerButtons) window.initPlayerButtons();
                    if (window.playerAPI) {
                        window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
                        window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
                        window.playerAPI.updateAlbumGlow && window.playerAPI.updateAlbumGlow();
                    }

                    if (emptyMsg) {
                        const haveAlbums = grid.querySelector('.album-item');
                        emptyMsg.classList.toggle('show', !haveAlbums);
                    }

                    document.dispatchEvent(new Event("search-results-loaded"));
                })
                .catch(err => console.error(err));

            if (window.playerAPI && window.playerAPI.syncAllButtons) {
                window.playerAPI.syncAllButtons();
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(performSearch, 350);
            });
        }

        typeButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                typeButtons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");

                currentType = (btn.dataset.type || "*").toLowerCase();

                if (searchInput && searchInput.value.trim() !== "") {
                    performSearch();
                } else {
                    resetGrid();
                    if (currentType !== '*') applyTypeFilterOnly();
                }
            });
        });

        /* ---------- OPEN MODAL ---------- */
        document.addEventListener('click', e => {
            const open = e.target.closest('.open-album');
            if (!open) return;

            e.preventDefault();

            const autoPlayFirst = !!e.target.closest(".album-play-btn");
            const id = open.dataset.id;

            fetch('/actions/get_album.php?id=' + encodeURIComponent(id))
                .then(r => r.json())
                .then(json => {
                    if (json.status !== 'ok') {
                        alert("Ошибка загрузки альбома");
                        return;
                    }
                    renderAlbumModal(json.album, json.tracks, autoPlayFirst);
                })
                .catch(err => {
                    console.error(err);
                    alert("Ошибка сети при загрузке альбома");
                });
        });

        function renderAlbumModal(album, tracks, autoPlayFirst) {
            const cover = album.cover || album.cover_path || "/img/bg-img/a1.jpg";

            const catMap = {
                album: 'АЛЬБОМ',
                ep: 'EP',
                single: 'СИНГЛ'
            };
            const catLabel = catMap[String(album.category || "").toLowerCase()] || "";

            wrapper.innerHTML = `
            <div class="album-modal-overlay"></div>
            <aside class="album-modal">
                <button class="album-modal-close">&times;</button>

                <div class="album-top-wrap">
                    <div class="album-top">
                        <div class="album-modal-cover">
                            <div class="modal-cover-wrap">
                                <img src="${escapeHtml(cover)}" alt="${escapeHtml(album.title || '')}">
                            </div>
                        </div>

                        <div class="album-meta-box">
                            <h2>${escapeHtml(album.title || '')}</h2>
                            <p class="artist">${escapeHtml(album.artist || '')}</p>

                            ${catLabel ? `<div class="album-category-tag">${catLabel}</div>` : ""}

                            <p class="release">Релиз: ${formatRuDate(album.release_date || album.created_at)}</p>

                            <div class="album-desc">${escapeHtml(album.description || '')}</div>
                        </div>
                    </div>
                </div>

                <div class="album-tracks-wrap">
                    <div class="album-tracks">
                        <h4>Треки</h4>
                        <ul class="tracks-list">
                            ${tracks.map((t, i) => `
                                <li class="track-item">
    <div class="track-index">${String(i + 1).padStart(2, "0")}</div>

    <div class="track-thumb thumb-wrap">
        <img src="${escapeHtml(t.cover_path || cover)}" alt="${escapeHtml(t.title || '')}">
        <button class="track-play modal-track-play thumb-play-btn"
            data-src="${escapeHtml(t.file_path || '')}"
            data-title="${escapeHtml(t.title || '')}"
            data-artist="${escapeHtml(t.artist || '')}"
            data-cover="${escapeHtml(t.cover_path || cover)}"
            data-index="${i}"
            data-id="${t.id}"
            data-album-id="${album.id}">
            <i class="fa fa-play"></i>
        </button>
    </div>

    <div class="t-info">
        <strong>${escapeHtml(t.title || '')}</strong>
        <div class="t-meta">${escapeHtml(t.artist || '')}</div>

        <div class="modal-mini-progress track-controls">
    <span class="mini-current">0:00</span>

    <input type="range" class="mini-bar" min="0" max="100" value="0">

    <span class="mini-duration" data-full="${escapeHtml(t.duration || "0:00")}">
    ${escapeHtml(t.duration || "0:00")}
</span>

</div>

    </div>
</li>
                            `).join("")}
                        </ul>
                    </div>
                </div>
            </aside>
        `;

            wrapper.querySelectorAll(".mini-duration").forEach(el => {
                const full = el.dataset.full;
                if (full && full !== "0:00") {
                    el.textContent = full;
                }
            });

            wrapper.style.display = "block";

            setTimeout(() => {
                if (window.playerAPI) {
                    window.initPlayerButtons?.();            // важнейшая строка!
                    window.playerAPI.attachModalButtons?.(); // чтобы поймать кнопки модалки
                    window.playerAPI.syncModalButtons?.();
                    window.playerAPI.syncAlbumButtons?.();
                    window.playerAPI.updateAlbumGlow?.();
                }
            }, 50);

            if (window.playerAPI &&
                window.playerAPI.audio &&
                !window.playerAPI.audio.paused &&
                String(window.playerAPI.currentAlbumId || "") === String(album.id || "")
            ) {
                const modalCover = wrapper.querySelector('.album-modal-cover');
                if (modalCover) modalCover.classList.add('glow');
            }

            wrapper.setAttribute("aria-hidden", "false");
            document.documentElement.classList.add("modal-open");

            const closeBtn = wrapper.querySelector(".album-modal-close");
            const overlay = wrapper.querySelector(".album-modal-overlay");

            closeBtn.addEventListener("click", closeModal);
            overlay.addEventListener("click", closeModal);

            if (window.playerAPI && window.playerAPI.attachModalButtons) {
                window.playerAPI.attachModalButtons();
            }

            if (autoPlayFirst) {
                setTimeout(() => {
                    const first = wrapper.querySelector('.modal-track-play[data-index="0"]');
                    if (first) first.click();
                }, 150);
            }
        }

        function closeModal() {
            wrapper.innerHTML = "";
            wrapper.style.display = "none";
            wrapper.setAttribute("aria-hidden", "true");
            document.documentElement.classList.remove("modal-open");

            if (window.playerAPI) {
                window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
                window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
            }
        }

        function escapeHtml(s) {
            return String(s || "").replace(/[&<>"']/g, m => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[m] || m));
        }

        function formatRuDate(dateStr) {
            if (!dateStr) return "";
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;

            const now = new Date();
            const diff = now - d;
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const months = Math.floor(days / 30);
            const years = Math.floor(days / 365);

            if (days === 0) return "Сегодня";
            if (days === 1) return "Вчера";
            if (days < 7) return `${days} ${plural(days, "день", "дня", "дней")} назад`;
            if (days < 31) {
                const w = Math.floor(days / 7);
                return `${w} ${plural(w, "неделю", "недели", "недель")} назад`;
            }
            if (months === 1) return "Месяц назад";
            if (months > 1 && months < 12) return `${months} ${plural(months, "месяц", "месяца", "месяцев")} назад`;
            if (years === 1) return "Год назад";
            if (years > 1) return `${years} ${plural(years, "год", "года", "лет")} назад`;

            return formatDateFull(d);
        }

        function plural(n, one, few, many) {
            if ((n % 10 === 1) && (n % 100 !== 11)) return one;
            if ((n % 10 >= 2 && n % 10 <= 4) && !(n % 100 >= 12 && n % 100 <= 14)) return few;
            return many;
        }

        function formatDateFull(d) {
            const months = [
                "января", "февраля", "марта", "апреля", "мая", "июня",
                "июля", "августа", "сентября", "октября", "ноября", "декабря"
            ];
            return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()} года`;
        }

    })();
</script>