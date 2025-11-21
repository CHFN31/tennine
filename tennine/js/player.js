// === ГЛОБАЛЬНАЯ СИНХРОНИЗАЦИЯ ЛАЙК-КНОПОК ===
window.updateAllLikeButtons = function (trackId, liked) {
    if (!trackId) return;

    const selectors = [
        `.track-like-btn[data-track-id="${trackId}"]`,
        `.modal-track-like-btn[data-track-id="${trackId}"]`,
        `.album-track-like[data-track-id="${trackId}"]`
    ];

    selectors.forEach(sel => {
        document.querySelectorAll(sel).forEach(btn => {
            const icon = btn.querySelector("i");
            if (!icon) return;

            if (liked) {
                icon.classList.remove("fa-heart-o");
                icon.classList.add("fa-heart");
                btn.classList.add("liked");
            } else {
                icon.classList.remove("fa-heart");
                icon.classList.add("fa-heart-o");
                btn.classList.remove("liked");
            }
        });
    });
};

// player.js — полный файл (вариант A: album-button opens modal & plays album)
document.addEventListener("DOMContentLoaded", () => {

    // === ДОБАВИТЬ ПРЯМО СЮДА ===
    function normalizeSrc(src) {
        return String(src || "")
            .trim()
            .replace(/^\/+/, "")
            .replace(/\\/g, "/");
    }

    const container = document.getElementById("globalPlayerContainer");
    const globalPlayer = document.getElementById("globalPlayer");
    const audio = globalPlayer;
    const playBtn = document.getElementById("playerPlayBtn");
    const closeBtn = document.getElementById("playerClose");
    const titleEl = document.getElementById("playerTitle");
    const artistEl = document.getElementById("playerArtist");
    const coverEl = document.getElementById("playerCover");
    const volumeBar = document.getElementById("volumeBar");
    const progressBar = document.getElementById("progressBar");
    const currentTimeEl = document.getElementById("currentTime");
    const durationEl = document.getElementById("duration");
    const nextBtn = document.getElementById("playerNext");
    const prevBtn = document.getElementById("playerPrev");
    const likeBtn = document.getElementById("playerLike");
    const lyricsBtn = document.getElementById("playerLyrics");
    const scrollUpBtn = document.querySelector("#scrollUp");

    if (!container || !globalPlayer) return;

    let currentBtn = null;   // DOM element of currently active button (if any)
    let currentSrc = null;   // current audio src
    let trackButtons = [];   // page track buttons / album buttons
    let prevVolume = 1;

    // playerAPI state (Spotify-like)
    window.playerAPI = window.playerAPI || {};
    window.playerAPI.playlist = []; // array {src, id, title, artist, cover}
    window.playerAPI.playIndex = -1;
    window.playerAPI.currentAlbumId = null; // album id for which album is playing (if any)

    // helper show/hide
    function showPlayer() {
        container.classList.add("player-visible");
        container.classList.remove("player-hidden");
        document.body.classList.add("with-player");
        container.style.opacity = "1";
        container.style.transition = "opacity 0.35s ease";
        if (scrollUpBtn) scrollUpBtn.classList.add("moved-up");
    }
    function hidePlayer() {
        container.style.opacity = "0";
        container.style.transition = "opacity 0.28s ease";
        setTimeout(() => {
            container.classList.remove("player-visible");
            container.classList.add("player-hidden");
            document.body.classList.remove("with-player");
        }, 320);
        if (scrollUpBtn) scrollUpBtn.classList.remove("moved-up");
    }

    // CLEAR UI playing state
    function clearPlayingState() {
        document.querySelectorAll(".track-play").forEach((b) => {
            b.classList.remove("playing");
            b.classList.remove("pulse-active");
            const ic = b.querySelector("i");
            if (ic) ic.className = "fa fa-play";
        });

        if (playBtn && playBtn.querySelector("i")) playBtn.querySelector("i").className = "fa fa-play";
        coverEl && coverEl.classList.remove("glow");
        container.classList.remove("playing");
    }

    function highlightCurrentAlbum(btnOrAlbumId) {
        // remove previous
        document.querySelectorAll(".album-item").forEach(a => a.classList.remove("playing"));

        if (!btnOrAlbumId) return;

        let albumId = null;
        if (typeof btnOrAlbumId === 'string' || typeof btnOrAlbumId === 'number') {
            albumId = String(btnOrAlbumId);
        } else if (btnOrAlbumId.dataset && (btnOrAlbumId.dataset.albumId || btnOrAlbumId.dataset.albumid)) {
            albumId = String(btnOrAlbumId.dataset.albumId || btnOrAlbumId.dataset.albumid);
        }

        if (!albumId) return;
        const albumItem = document.querySelector(`.album-item[data-album-id="${albumId}"]`);
        if (albumItem) albumItem.classList.add("playing");
    }

    // set UI for playing button (btn may be DOM element or null)
    function setBtnPlaying(btn) {
        clearPlayingState();
        if (!btn) return;
        const icon = btn.querySelector && btn.querySelector("i");
        if (icon) icon.className = "fa fa-pause";
        btn.classList.add("playing");

        // if btn belongs to album (has album id) — highlight album card
        highlightCurrentAlbum(btn);

        if (playBtn && playBtn.querySelector("i")) playBtn.querySelector("i").className = "fa fa-pause";
        coverEl && coverEl.classList.add("glow");
        container.classList.add("playing");

        // glow на карточке альбома в главном меню
        if (window.playerAPI.currentAlbumId) {
            const card = document.querySelector(`.album-item[data-album-id="${window.playerAPI.currentAlbumId}"] .album-cover img`);
            if (card) card.classList.add("glow");
        }
    }

    // stop other <audio>
    function stopAllOtherAudios() {
        document.querySelectorAll("audio").forEach((a) => {
            if (a.id !== "globalPlayer") {
                try { a.pause(); a.currentTime = 0; } catch (e) { /* ignore */ }
            }
        });
    }

    // load and play track
    // accepts either a DOM button with .dataset properties or a plain object {src,title,artist,cover,id,albumId}
    function loadAndPlayTrack(btnOrObj) {
        // if album-button DOM clicked — just open modal (handled elsewhere). guard:
        if (btnOrObj && btnOrObj.dataset && btnOrObj.dataset.type === "album") {
            const opener = document.querySelector(`.open-album[data-id="${btnOrObj.dataset.albumId}"]`);
            if (opener) opener.click();
            return;
        }

        // normalize
        const isDom = !!(btnOrObj && btnOrObj.dataset);
        const src = isDom ? btnOrObj.dataset.src : (btnOrObj && btnOrObj.src);
        const title = isDom ? (btnOrObj.dataset.title || "Неизвестный трек") : (btnOrObj && btnOrObj.title) || "Неизвестный трек";
        const artist = isDom ? (btnOrObj.dataset.artist || "TeNNine") : (btnOrObj && btnOrObj.artist) || "TeNNine";
        const cover = isDom ? (btnOrObj.dataset.cover || "img/bg-img/wt1.jpg") : (btnOrObj && btnOrObj.cover) || "img/bg-img/wt1.jpg";
        const albumId = isDom ? (btnOrObj.dataset.albumId || null) : (btnOrObj && btnOrObj.albumId) || null;

        if (!src) return; // nothing to play
        stopAllOtherAudios();

        // play-in-progress flag
        if (window._playerPlayInProgress) window._playerPlayInProgress = false;
        window._playerPlayInProgress = true;

        // if same source just resume (с нормализацией путей)
        if (normalizeSrc(currentSrc) === normalizeSrc(src)) {
            if (globalPlayer.paused) {
                globalPlayer.play();
            }
            if (isDom) setBtnPlaying(btnOrObj);
            return;
        }

        // actually set src & metadata
        globalPlayer.pause();
        globalPlayer.src = src;
        titleEl && (titleEl.textContent = title);
        artistEl && (artistEl.textContent = artist);
        coverEl && (coverEl.src = cover);

        // set current album id for album highlight
        window.playerAPI.currentAlbumId = albumId ? String(albumId) : null;

        // ===============================
        //  Если трек запущен из ПОИСКА
        //  → загружаем плейлист всего альбома
        // ===============================
        if (albumId && isDom && btnOrObj.closest(".search-track-item")) {

            fetch("/actions/get_album.php?id=" + albumId)
                .then(r => r.json())
                .then(data => {
                    if (data && data.tracks) {
                        // Собираем плейлист по трекам альбома
                        window.playerAPI.playlist = data.tracks.map(t => ({
                            src: t.file_path,
                            id: t.id,
                            title: t.title,
                            artist: t.artist,
                            cover: t.cover_path ? '/' + t.cover_path : cover,
                            albumId: albumId
                        }));

                        // Устанавливаем индекс текущего трека
                        const idx = window.playerAPI.playlist.findIndex(t => t.src === src);
                        if (idx >= 0) {
                            window.playerAPI.playIndex = idx;
                        }

                        // 🟢 Синхронизируем кнопки
                        window.playerAPI.syncAlbumButtons?.();
                        window.playerAPI.syncModalButtons?.();
                        window.playerAPI.updateAlbumGlow?.();
                    }
                })
                .catch(err => console.warn("album playlist error:", err));
        }

        showPlayer();
        globalPlayer.play().then(() => {
            window._playerPlayInProgress = false;

            // set playing UI: prefer page button that has same data-src (if exists)
            let pageBtn = null;
            try {
                pageBtn = document.querySelector(`.track-play[data-src="${src}"]`);
            } catch (e) { pageBtn = null; }

            currentBtn = pageBtn || (isDom ? btnOrObj : null);

            // ===============
            //  FIX: если играющий трек есть в модалке — считаем модальную кнопку текущей
            // ===============
            const modalBtn = document.querySelector(
                `.modal-track-play[data-src="${src}"]`
            );

            if (modalBtn) {
                window.playerAPI.currentButton = modalBtn;
                currentBtn = modalBtn;
            }

            if (currentBtn) setBtnPlaying(currentBtn);
            else {
                // still highlight album card if albumId known
                highlightCurrentAlbum(window.playerAPI.currentAlbumId);
                if (playBtn && playBtn.querySelector("i")) playBtn.querySelector("i").className = "fa fa-pause";
                coverEl && coverEl.classList.add("glow");
                container.classList.add("playing");
            }

            // save currentTrack
            window.currentTrack = {
                id: isDom ? (btnOrObj.dataset.id || null) : (btnOrObj && btnOrObj.id) || null,
                title, artist, cover, src
            };

            window.playerAPI.currentTrackId = window.currentTrack.id || null;

            currentSrc = normalizeSrc(src);
            window.playerAPI.currentSrc = currentSrc;

            // reset mini bars/timers
            document.querySelectorAll(".mini-bar").forEach(b => b.value = 0);
            document.querySelectorAll(".mini-current").forEach(t => t.textContent = "0:00");

            // update like state
            if (window.currentTrack && window.currentTrack.id) {
                updateLikeState(window.currentTrack.id);
            } else {
                likeBtn && likeBtn.classList.remove('liked');
            }

            // set playIndex if we can find index in playlist
            if (window.playerAPI.playlist && window.playerAPI.playlist.length) {
                const idx = window.playerAPI.playlist.findIndex(item => item.src === src);
                if (idx >= 0) window.playerAPI.playIndex = idx;
            }

            // glow for modal cover (if exists)
            document.querySelectorAll('.album-modal-cover').forEach(c => c.classList.add('glow'));

            // sync UIs
            window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
            window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
            window.playerAPI.updateAlbumGlow && window.playerAPI.updateAlbumGlow();

        }).catch(err => {
            window._playerPlayInProgress = false;
            console.warn("play error:", err);
        });
    }

    // toggle play/pause (click handlers call this)
    function togglePlayPause(btn, ev) {
        if (!btn) return;

        // ===== КНОПКА АЛЬБОМА =====
        if (btn.dataset?.type === "album") {
            const albumId = btn.dataset.albumId;

            // Этот же альбом уже играет → просто пауза/плей, модалку НЕ трогаем
            if (String(window.playerAPI.currentAlbumId) === String(albumId)) {
                if (ev) {
                    ev.preventDefault();
                    ev.stopPropagation(); // не даём всплыть до .open-album
                }

                if (audio.paused) audio.play();
                else audio.pause();

                window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
                window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
                return;
            }

            // Другой альбом → ничего не делаем, даём событию всплыть до .open-album,
            // там уже откроется модалка и сработает autoPlayFirst
            return;
        }

        // ===== Обычная кнопка трека =====
        if (ev) ev.preventDefault();

        const src = btn.dataset ? btn.dataset.src : (btn && btn.src);
        if (currentSrc === src) {
            if (globalPlayer.paused) {
                stopAllOtherAudios();
                globalPlayer.play();
                setBtnPlaying(btn);
            } else {
                globalPlayer.pause();
                window.playerAPI.syncModalButtons?.();
                window.playerAPI.syncAlbumButtons?.();
                window.playerAPI.syncSearchButtons?.();
            }
        } else {
            loadAndPlayTrack(btn);
        }
    }

    // init player buttons on page (album play buttons are included but have data-type=album)
    function initPlayerButtons() {
        const all = Array.from(document.querySelectorAll(".track-play:not(.modal-track-play)"));

        // Эти кнопки используются как fallback для нижнего плеера (Play, Next/Prev)
        trackButtons = all.filter(btn => btn.dataset.type !== "album");

        all.forEach((btn) => {
            if (btn._playerClick) btn.removeEventListener("click", btn._playerClick);
            const handler = (e) => {
                togglePlayPause(btn, e); // preventDefault/stopPropagation делаем внутри
            };
            btn.addEventListener("click", handler);
            btn._playerClick = handler;
        });
    }

    initPlayerButtons();
    window.initPlayerButtons = initPlayerButtons;

    // volume
    const volumeIcon = document.querySelector(".volume-control i");
    if (volumeIcon) {
        volumeIcon.addEventListener("click", (e) => {
            e.preventDefault();
            if (globalPlayer.muted) {
                globalPlayer.muted = false;
                if (volumeBar && Number(volumeBar.value) === 0) {
                    volumeBar.value = prevVolume;
                    globalPlayer.volume = prevVolume;
                }
                volumeIcon.classList.remove("muted", "fa-volume-off", "fa-volume-mute");
                volumeIcon.classList.add("fa-volume-up");
            } else {
                prevVolume = (volumeBar ? Number(volumeBar.value) : globalPlayer.volume) || 1;
                globalPlayer.muted = true;
                volumeIcon.classList.add("muted");
                volumeIcon.classList.remove("fa-volume-up", "fa-volume-off");
                volumeIcon.classList.add("fa-volume-mute");
            }
        });
    }
    const savedVolume = localStorage.getItem('playerVolume');
    if (savedVolume !== null) {
        globalPlayer.volume = parseFloat(savedVolume);
        if (volumeBar) volumeBar.value = savedVolume;
    }
    if (volumeBar) {
        volumeBar.addEventListener('input', (e) => {
            const v = Number(e.target.value);
            globalPlayer.muted = false;
            globalPlayer.volume = v;
            localStorage.setItem('playerVolume', v.toString());
            prevVolume = v;
        });
    }

    // time formatting
    function formatTime(time) {
        if (!isFinite(time)) return "0:00";
        const m = Math.floor(time / 60);
        const s = Math.floor(time % 60);
        return `${m}:${s.toString().padStart(2, "0")}`;
    }

    // update progress and mini-bars
    globalPlayer.addEventListener("timeupdate", () => {
        if (!globalPlayer.duration) return;

        const percent = (globalPlayer.currentTime / globalPlayer.duration) * 100;

        // главный прогресс в нижнем плеере
        if (progressBar) progressBar.value = percent;
        if (currentTimeEl) currentTimeEl.textContent = formatTime(globalPlayer.currentTime);
        if (durationEl) durationEl.textContent = formatTime(globalPlayer.duration);

        if (!globalPlayer.paused) {
            container.classList.add("playing");
            coverEl && coverEl.classList.add("glow");
        }

        // текущий src трека, который играет (нормализованный)
        const currentSrcLocal = normalizeSrc(
            (window.playerAPI.currentButton && window.playerAPI.currentButton.dataset
                ? window.playerAPI.currentButton.dataset.src
                : "") || currentSrc || ""
        );

        // функция, которая обновляет мини-бар и время
        function updateMiniProgress(selector) {
            document.querySelectorAll(selector).forEach(item => {
                const btn =
                    item.querySelector(".track-play") ||
                    item.querySelector(".modal-track-play") ||
                    item.querySelector(".thumb-play-btn");

                const bar = item.querySelector(".mini-bar");
                const cur = item.querySelector(".mini-current");
                const dur = item.querySelector(".mini-duration");
                if (!btn || !bar || !cur) return;

                const btnSrc = normalizeSrc(btn.dataset.src || "");

                if (btnSrc === currentSrcLocal) {
                    const p = (globalPlayer.currentTime / globalPlayer.duration) * 100;
                    bar.value = p;
                    cur.textContent = formatTime(globalPlayer.currentTime);
                    if (dur) dur.textContent = formatTime(globalPlayer.duration);
                    item.classList.add("playing");
                } else {
                    bar.value = 0;
                    cur.textContent = "0:00";
                    // dur НЕ ТРОГАЕМ — оставляем оригинальную длительность, например "02:17"
                    item.classList.remove("playing");
                }
            });
        }

        // 1) треки в модалке
        updateMiniProgress(".track-item");
        // 2) треки в блоке поиска
        updateMiniProgress(".search-track-item");
    });

    if (progressBar) {
        progressBar.addEventListener("input", (e) => {
            if (!globalPlayer.duration) return;
            const seekTime = (Number(e.target.value) / 100) * globalPlayer.duration;
            globalPlayer.currentTime = seekTime;
        });
    }

    function restoreMiniDurations() {
        document.querySelectorAll(".mini-duration").forEach(el => {
            const full = el.dataset.full;
            if (full && full !== "0:00") {
                el.textContent = full;
            }
        });
    }

    globalPlayer.addEventListener("play", () => {
        if (currentBtn) setBtnPlaying(currentBtn);
        else {
            if (playBtn && playBtn.querySelector("i")) playBtn.querySelector("i").className = "fa fa-pause";
            coverEl && coverEl.classList.add("glow");
            container.classList.add("playing");
        }
        window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
        window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
        window.playerAPI.updateAlbumGlow && window.playerAPI.updateAlbumGlow();
        window.playerAPI.syncSearchButtons && window.playerAPI.syncSearchButtons();
    });

    globalPlayer.addEventListener("pause", () => {
        window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
        window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
        window.playerAPI.updateAlbumGlow && window.playerAPI.updateAlbumGlow();
        window.playerAPI.syncSearchButtons && window.playerAPI.syncSearchButtons();
    });

    // ended -> go to next in playlist (if exists)
    globalPlayer.addEventListener("ended", () => {
        // try next based on playlist
        if (window.playerAPI && window.playerAPI.nextModalTrack) {
            window.playerAPI.nextModalTrack();
        } else {
            clearPlayingState();
        }
    });

    // bottom play/pause button
    if (playBtn) {
        playBtn.addEventListener("click", (e) => {
            e.preventDefault();
            if (!currentBtn && trackButtons.length) {
                loadAndPlayTrack(trackButtons[0]);
                return;
            }
            if (globalPlayer.paused) {
                stopAllOtherAudios();
                globalPlayer.play();
                setBtnPlaying(currentBtn);
            } else {
                globalPlayer.pause();
                clearPlayingState();
            }
        });
    }

    // close button behaviour
    if (closeBtn) {
        closeBtn.addEventListener("click", (e) => {
            e.preventDefault();
            if (window.initPlayerButtons) window.initPlayerButtons();
            globalPlayer.pause();
            hidePlayer();
            clearPlayingState();
            document.querySelectorAll(".mini-bar").forEach(b => b.value = 0);
            document.querySelectorAll(".mini-current").forEach(t => t.textContent = "0:00");
            currentSrc = null;
            currentBtn = null;
            if (window.playerAPI) window.playerAPI.currentButton = null;
            window.currentTrack = null;
            window.playerAPI.currentAlbumId = null;
            if (window.playerAPI && window.playerAPI.syncModalButtons) window.playerAPI.syncModalButtons();
            if (window.playerAPI && window.playerAPI.syncAlbumButtons) window.playerAPI.syncAlbumButtons();
        });
    }

    // next/prev always route to playerAPI next/prev
    if (nextBtn) nextBtn.addEventListener("click", () => window.playerAPI.nextModalTrack());
    if (prevBtn) prevBtn.addEventListener("click", () => window.playerAPI.prevModalTrack());

    // =========================
    // playerAPI methods
    // =========================
    window.playerAPI.audio = audio;

    Object.defineProperty(window.playerAPI, 'currentButton', {
        get() { return currentBtn; },
        set(v) { currentBtn = v; },
    });

    window.playerAPI.loadAndPlayTrack = loadAndPlayTrack;
    window.playerAPI.initPlayerButtons = initPlayerButtons;

    window.playerAPI.play = () => audio.play();
    window.playerAPI.pause = () => audio.pause();

    // sync modal buttons icons & classes
    window.playerAPI.syncModalButtons = function () {
        const audio = this.audio;
        const currentBtnLocal = this.currentButton;
        document.querySelectorAll('.modal-track-play').forEach(btn => {
            const icon = btn.querySelector('i');
            const isCurrent = currentBtnLocal &&
                normalizeSrc(btn.dataset.src) === normalizeSrc(currentBtnLocal.dataset?.src);
            btn.classList.toggle('playing', isCurrent && !audio.paused);
            if (icon) {
                if (isCurrent) {
                    if (audio.paused) { icon.classList.replace('fa-pause', 'fa-play'); }
                    else { icon.classList.replace('fa-play', 'fa-pause'); }
                } else {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                }
            }
        });
    };

    // sync album play buttons: mark album as playing if playerAPI.currentAlbumId matches
    window.playerAPI.syncAlbumButtons = function () {
        const albumId = this.currentAlbumId || null;
        const audio = this.audio;

        document.querySelectorAll(".album-play-btn").forEach(btn => {
            const icon = btn.querySelector("i");
            const isCurrentAlbum = albumId && btn.dataset.albumId && String(btn.dataset.albumId) === String(albumId);
            const shouldLookPlaying = isCurrentAlbum && !audio.paused;

            btn.classList.toggle("playing", !!shouldLookPlaying);
            btn.closest('.album-item')?.classList.toggle('playing', !!shouldLookPlaying);

            if (icon) {
                if (shouldLookPlaying) {
                    icon.classList.remove("fa-play");
                    icon.classList.add("fa-pause");
                } else {
                    icon.classList.remove("fa-pause");
                    icon.classList.add("fa-play");
                }
            }
        });
    };

    // build playlist from modal DOM
    window.playerAPI.buildPlaylistFromModal = function () {
        const list = Array.from(document.querySelectorAll('.modal-track-play'));
        this.playlist = list.map((b) => ({
            src: b.dataset.src,
            id: b.dataset.id || null,
            title: b.dataset.title || '',
            artist: b.dataset.artist || '',
            cover: b.dataset.cover || '',
            albumId: b.dataset.albumId || null
        }));
        return this.playlist;
    };

    // next/prev using playlist; works when modal is open or closed
    window.playerAPI.nextModalTrack = function () {
        if (!this.playlist || !this.playlist.length) return;

        let nextIndex = (this.playIndex + 1) % this.playlist.length;
        this.playIndex = nextIndex;
        const entry = this.playlist[nextIndex];

        // prefer DOM button if available
        const btn = document.querySelector(`.modal-track-play[data-src="${entry.src}"]`);
        if (btn) {
            this.loadAndPlayTrack(btn);
            this.currentButton = btn;
        } else {
            // create simple object and play
            const obj = { src: entry.src, title: entry.title, artist: entry.artist, cover: entry.cover, albumId: entry.albumId, id: entry.id };
            this.currentAlbumId = entry.albumId || null;
            this.loadAndPlayTrack(obj);
            this.currentButton = null;
        }

        this.syncModalButtons();
        this.syncAlbumButtons();
    };

    window.playerAPI.prevModalTrack = function () {
        if (!this.playlist || !this.playlist.length) return;

        let prevIndex = (this.playIndex - 1 + this.playlist.length) % this.playlist.length;
        this.playIndex = prevIndex;
        const entry = this.playlist[prevIndex];

        const btn = document.querySelector(`.modal-track-play[data-src="${entry.src}"]`);
        if (btn) {
            this.loadAndPlayTrack(btn);
            this.currentButton = btn;
        } else {
            const obj = { src: entry.src, title: entry.title, artist: entry.artist, cover: entry.cover, albumId: entry.albumId, id: entry.id };
            this.currentAlbumId = entry.albumId || null;
            this.loadAndPlayTrack(obj);
            this.currentButton = null;
        }

        this.syncModalButtons();
        this.syncAlbumButtons();
    };

    // attach modal buttons — build playlist and add click handlers
    (function setupModalButtonHandlers() {
        const handlerMap = new WeakMap();

        window.playerAPI.attachModalButtons = function () {
            const modalButtons = Array.from(document.querySelectorAll('.modal-track-play'));
            const audio = this.audio;

            // rebuild playlist from modal DOM
            this.buildPlaylistFromModal();

            modalButtons.forEach((btn, idx) => {
                const old = handlerMap.get(btn);
                if (old) btn.removeEventListener('click', old);

                const handler = (e) => {
                    e.preventDefault();
                    const isSame =
                        this.currentButton &&
                        normalizeSrc(this.currentButton.dataset.src) === normalizeSrc(btn.dataset.src);

                    // set playIndex to this index
                    this.playIndex = idx;
                    this.currentAlbumId = btn.dataset.albumId || null;

                    if (isSame) {
                        if (audio.paused) audio.play();
                        else audio.pause();
                        this.syncModalButtons();
                        this.syncAlbumButtons();
                        return;
                    }

                    this.loadAndPlayTrack(btn);
                    this.currentButton = btn;
                    this.syncModalButtons();
                    this.syncAlbumButtons();
                };

                btn.addEventListener('click', handler);
                handlerMap.set(btn, handler);
            });

            // sync UI initial state
            this.syncModalButtons();
            this.syncAlbumButtons();
        };
    })();

    // main-cover-play left for compatibility (if exists) — won't be used by us usually
    window.playerAPI.attachMainCoverPlay = function () {
        const btn = document.querySelector(".main-cover-play");
        if (!btn) return;
        const audio = this.audio;
        if (btn._mainCoverHandler) btn.removeEventListener('click', btn._mainCoverHandler);
        const handler = (e) => {
            e.preventDefault();
            e.stopPropagation(); // очень важно!

            const src = btn.dataset.src;

            // === 1) Переопределяем currentButton ===
            window.playerAPI.forceActivateButton(btn);

            // === 2) Проверяем — этот трек уже играет? ===
            const isSame =
                window.playerAPI.currentSrc &&
                window.playerAPI.currentSrc === src;

            if (isSame) {
                // просто пауза/плей
                if (audio.paused) {
                    audio.play();
                } else {
                    audio.pause();
                }

                window.playerAPI.syncModalButtons();
                window.playerAPI.syncAlbumButtons();
                return;
            }

            // === 3) Новый трек ===
            window.playerAPI.playIndex = idx;
            window.playerAPI.currentAlbumId = btn.dataset.albumId || null;

            window.playerAPI.loadAndPlayTrack(btn);
        };
        btn.addEventListener("click", handler);
        btn._mainCoverHandler = handler;
    };

    // hotkeys
    document.addEventListener("keydown", e => {
        if (e.key === "ArrowRight") window.playerAPI.nextModalTrack();
        if (e.key === "ArrowLeft") window.playerAPI.prevModalTrack();
    });

    // small UI alert
    function showPlayerAlert(message, icon = "") {
        const box = document.getElementById("playerAlert");
        if (!box) return console.log(icon, message);
        box.innerHTML = `${icon} ${message}`;
        box.classList.add("show");
        clearTimeout(window._playerAlertTimeout);
        window._playerAlertTimeout = setTimeout(() => { box.classList.remove("show"); }, 3000);
    }

    // === LIKE В НИЖНЕМ ПЛЕЕРЕ — БЕЗ window.USER_AUTH ===
    likeBtn?.addEventListener('click', async () => {
        const currentTrack = window.currentTrack || null;
        if (!currentTrack || !currentTrack.id) {
            showPlayerAlert("Не удалось определить трек 😢");
            return;
        }

        try {
            const res = await fetch('/actions/favorite_track.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'track_id=' + encodeURIComponent(currentTrack.id)
            });

            if (!res.ok) throw new Error("HTTP " + res.status);
            const data = await res.json();

            if (data.status === 'added') {
                likeBtn.classList.add('liked');
                updateAllLikeButtons(currentTrack.id, true);  // <<<< синхронизация
                showPlayerAlert(data.message || "❤️ Добавлено в избранное");
            } else if (data.status === 'removed') {
                likeBtn.classList.remove('liked');
                updateAllLikeButtons(currentTrack.id, false); // <<<< синхронизация
                showPlayerAlert(data.message || "💔 Удалено из избранного");
            } else {
                // сервер сам говорит, что не авторизован
                showPlayerAlert(data.message || "❤️ Войдите в аккаунт, чтобы добавить в избранное");
            }
        } catch (err) {
            console.warn(err);
            showPlayerAlert("Ошибка сети при добавлении в избранное", "⚠️");
        }
    });

    function updateLikeState(trackId) {

        const likeBtnEl = document.getElementById('playerLike');
        if (!likeBtnEl) return;
        if (!trackId) { likeBtnEl.classList.remove('liked'); return; }

        fetch('/actions/check_favorite.php?track_id=' + encodeURIComponent(trackId), {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        })
            .then(res => { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
            .then(data => { likeBtnEl.classList.toggle('liked', !!data.isFavorite); })
            .catch(err => console.warn('updateLikeState error', err));
    }

    // === LYRICS FROM SEARCH (используем ТВОЙ get_lyrics.php) ===
    document.addEventListener("click", async (e) => {
        const btn = e.target.closest(".track-lyrics-btn");
        if (!btn) return;

        const id = btn.dataset.trackId;

        // загружаем ТВОЙ же HTML-модалки
        const html = await fetch("/actions/get_lyrics.php?id=" + id).then(r => r.text());

        // просто вставляем как ТЫ и делаешь в player.js
        const wrapper = document.createElement("div");
        wrapper.innerHTML = html;

        document.body.appendChild(wrapper);

        document.body.classList.add("lyrics-open");

        const overlay = wrapper.querySelector(".lyrics-overlay");
        const closeBtn = wrapper.querySelector(".lyrics-close");

        const closeModal = () => {
            document.body.classList.remove("lyrics-open");
            wrapper.remove();
        };

        overlay?.addEventListener("click", (ev) => {
            if (ev.target === overlay) closeModal();
        });
        closeBtn?.addEventListener("click", closeModal);
    });

    // lyrics modal (unchanged)
    lyricsBtn?.addEventListener("click", () => {
        const track = window.currentTrack;
        if (!track || !track.id) { showPlayerAlert("🎵 Сначала выбери трек"); return; }

        fetch(`/actions/get_lyrics.php?id=${track.id}`)
            .then(res => res.text())
            .then(html => {
                const modalWrapper = document.createElement("div");
                modalWrapper.className = "lyrics-wrapper";
                modalWrapper.innerHTML = html;
                document.body.appendChild(modalWrapper);
                document.body.classList.add("lyrics-open");

                const overlay = modalWrapper.querySelector(".lyrics-overlay");
                const closeBtn = modalWrapper.querySelector(".lyrics-close");

                function closeModal() {
                    document.body.classList.remove("lyrics-open");
                    modalWrapper.remove();
                    document.removeEventListener("keydown", escHandler);
                }
                function escHandler(e) { if (e.key === "Escape") closeModal(); }
                overlay?.addEventListener("click", (e) => { if (e.target === overlay) closeModal(); });
                closeBtn?.addEventListener("click", closeModal);
                document.addEventListener("keydown", escHandler);
            })
            .catch(() => showPlayerAlert("Ошибка при загрузке текста 😢"));
    });

    // init modal attachers on load (if modal already exists)
    setTimeout(() => {
        try {
            window.playerAPI.attachModalButtons && window.playerAPI.attachModalButtons();
            window.playerAPI.attachMainCoverPlay && window.playerAPI.attachMainCoverPlay();
            window.playerAPI.syncModalButtons && window.playerAPI.syncModalButtons();
            window.playerAPI.syncAlbumButtons && window.playerAPI.syncAlbumButtons();
        } catch (err) {
            console.warn('playerAPI init error', err);
        }
    }, 80);

    window.playerAPI.updateAlbumGlow = function () {
        const albumId = this.currentAlbumId;
        const audio = this.audio;

        // убрать glow у всех
        document.querySelectorAll(".album-cover img").forEach(img => img.classList.remove("glow"));

        // если ничего не играет → никакого glow
        if (!albumId || audio.paused) return;

        // назначить glow правильному альбому
        const img = document.querySelector(`.album-item[data-album-id="${albumId}"] .album-cover img`);
        if (img) img.classList.add("glow");
    };

    /* ============================================================
   MINI-BAR SYSTEM — NEW VERSION (NO LAGS)
   ============================================================ */

    // глобальная функция, чтобы всегда знать текущий ID трека
    function getCurrentTrackId() {
        const btn = playerAPI.currentButton;
        if (!btn) return null;
        return btn.dataset.id || null;
    }

    // обновляем мини-бары ТОЛЬКО внутри timeupdate
    audio.addEventListener("timeupdate", () => {
        const curId = getCurrentTrackId();
        if (!curId) return;

        document.querySelectorAll('.mini-progress, .modal-mini-progress').forEach(box => {
            const btn = box.closest('.track-item, .song-play-area')?.querySelector('.track-play, .modal-track-play');
            if (!btn) return;

            const thisId = btn.dataset.id;
            const bar = box.querySelector('.mini-bar');
            const cur = box.querySelector('.mini-current');
            const dur = box.querySelector('.mini-duration');

            if (thisId === curId) {
                if (audio.duration) {
                    const percent = (audio.currentTime / audio.duration) * 100;
                    if (bar) bar.value = percent;
                    if (cur) cur.textContent = formatTime(audio.currentTime);
                    if (dur) dur.textContent = formatTime(audio.duration);
                }
            } else {
                if (bar) bar.value = 0;
                if (cur) cur.textContent = "0:00";

                // ← НЕ СБРАСЫВАЕМ duration!!! Берём исходное:
                if (dur && dur.dataset.full) dur.textContent = dur.dataset.full;
            }
        });
    });

    // ручное перематывание — разрешено только активному треку
    document.addEventListener("input", e => {
        if (!e.target.classList.contains("mini-bar")) return;

        const bar = e.target;
        const box = bar.closest('.mini-progress, .modal-mini-progress');
        const btn = box.closest('.track-item, .song-play-area')?.querySelector('.track-play, .modal-track-play');
        if (!btn) return;

        const thisId = btn.dataset.id;
        const curId = getCurrentTrackId();

        if (thisId !== curId) return;
        if (!audio.duration) return;

        const percent = Number(bar.value);
        audio.currentTime = (percent / 100) * audio.duration;
    });

    // красивое форматирование времени
    function formatTime(sec) {
        if (!sec || isNaN(sec)) return "0:00";
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return `${m.toString().padStart(2, "0")}:${s.toString().padStart(2, "0")}`;
    }

    /* ======================================================
       ПОСЛЕ ВСТАВКИ РЕЗУЛЬТАТОВ ПОИСКА — СИНХРОНИЗАЦИЯ
       ====================================================== */

    async function syncSearchFavorites() {
        document.querySelectorAll(".search-track-item").forEach(async (item) => {
            const id = item.dataset.trackId;
            const icon = item.querySelector(".track-like-btn i");
            if (!id || !icon) return;

            try {
                const res = await fetch("/actions/check_favorite.php?track_id=" + id);
                const data = await res.json();

                if (data.isFavorite) {
                    icon.classList.remove("fa-heart-o");
                    icon.classList.add("fa-heart");
                } else {
                    icon.classList.remove("fa-heart");
                    icon.classList.add("fa-heart-o");
                }
            } catch { }
        });
    }

    /* ======================================================
   FAVORITE FROM SEARCH — ЕДИНЫЙ ОБРАБОТЧИК
   ====================================================== */
    document.addEventListener("click", async (e) => {
        const btn = e.target.closest(".track-like-btn");
        if (!btn) return;

        const id = btn.dataset.trackId;
        const icon = btn.querySelector("i");
        if (!id || !icon) return;

        try {
            const res = await fetch("/actions/favorite_track.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "track_id=" + encodeURIComponent(id)
            });

            if (!res.ok) throw new Error("HTTP " + res.status);
            const data = await res.json();

            if (data.status === "added") {
                updateAllLikeButtons(id, true);
                showPlayerAlert(data.message || "❤️ Добавлено в избранное");
            } else if (data.status === "removed") {
                updateAllLikeButtons(id, false);
                showPlayerAlert(data.message || "💔 Удалено из избранного");
            } else {
                // тут сервер говорит, что нужна авторизация и т.п.
                showPlayerAlert(data.message || "❤️ Войдите в аккаунт, чтобы добавить в избранное");
            }

            // если сейчас играет этот же трек — обновим кнопку в плеере
            if (window.currentTrack?.id == id) {
                updateLikeState(id);
            }
        } catch (err) {
            console.warn("favorite_search_error:", err);
            showPlayerAlert("Ошибка при работе избранного 😢");
        }
    });

    // вызывается сразу после AJAX-поиска
    document.addEventListener("search-results-loaded", () => {
        // гарантируем что новый HTML знает авторизацию
        window.USER_AUTH = window.USER_AUTH;

        syncSearchFavorites();

        // реинициализация кнопок
        window.initPlayerButtons?.();

        // 🔥 ДОБАВИТЬ ЭТО
        if (window.syncLikesOnLoad) window.syncLikesOnLoad();

        // 🔥 ДОБАВИТЬ ЭТИ ТРИ СТРОКИ
        window.playerAPI.syncModalButtons?.();
        window.playerAPI.syncAlbumButtons?.();
        window.playerAPI.syncSearchButtons?.();   // новую функцию создаём
        window.playerAPI.syncSearchThumbButtons?.();
        restoreMiniDurations();
    });

    document.addEventListener("album-modal-opened", () => {
        window.playerAPI.attachModalButtons?.();
        window.playerAPI.syncModalButtons?.();
        window.playerAPI.syncAlbumButtons?.();
        restoreMiniDurations();
    });

    window.playerAPI.forceActivateButton = function (btn) {
        if (!btn) return;
        this.currentButton = btn;
    };

    // ==== Проверка лайков при загрузке страницы ====
    window.syncLikesOnLoad = async function () {
        if (!window.USER_AUTH) return;

        // Собираем все ID треков, у которых есть like-иконки
        const ids = new Set();
        document.querySelectorAll("[data-track-id]").forEach(el => {
            const id = el.dataset.trackId;
            if (id) ids.add(id);
        });

        if (ids.size === 0) return;

        // Отправляем один запрос, чтобы сервер вернул ВСЕ лайки пользователя
        const res = await fetch("/actions/check_favorite.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "ids=" + encodeURIComponent([...ids].join(","))
        });

        let data = await res.json();

        if (!data || !data.liked) return;

        const likedList = data.liked;

        // Проставляем состояние всем трекам
        likedList.forEach(id => updateAllLikeButtons(id, true));
    };

    window.playerAPI.syncSearchButtons = function () {
        const audio = this.audio;
        const currentBtn = this.currentButton;

        const currentSrc = currentBtn?.dataset?.src
            ? normalizeSrc(currentBtn.dataset.src)
            : null;

        document.querySelectorAll(".search-track-item .track-play").forEach(btn => {
            const icon = btn.querySelector("i");
            if (!icon) return;

            const btnSrc = normalizeSrc(btn.dataset.src || "");
            const isCurrent = currentSrc && (btnSrc === currentSrc);

            if (isCurrent) {
                if (audio.paused) icon.className = "fa fa-play";
                else icon.className = "fa fa-pause";

                btn.classList.add("playing");
            } else {
                icon.className = "fa fa-play";
                btn.classList.remove("playing");
            }
        });
    };

    window.playerAPI.syncSearchThumbButtons = function () {
        const audio = this.audio;
        const currentBtn = this.currentButton;

        const currentSrc = currentBtn?.dataset?.src
            ? normalizeSrc(currentBtn.dataset.src)
            : null;

        document.querySelectorAll(".search-track-thumb .thumb-play-btn").forEach(btn => {
            const icon = btn.querySelector("i");
            if (!icon) return;

            const btnSrc = normalizeSrc(btn.dataset.src || "");
            const isCurrent = currentSrc && (btnSrc === currentSrc);

            if (isCurrent) {
                if (audio.paused) icon.className = "fa fa-play";
                else icon.className = "fa fa-pause";

                btn.classList.add("playing");
            } else {
                icon.className = "fa fa-play";
                btn.classList.remove("playing");
            }
        });
    };

});