document.addEventListener("DOMContentLoaded", () => {

    const container = document.getElementById("eventsContainer");
    const loading = document.getElementById("eventsLoading");
    const empty = document.getElementById("eventsEmpty");

    let eventsList = [];

    /* ====== Загрузка событий ====== */
    fetch("/api/getEvents.php")
        .then(r => r.json())
        .then(data => {
            loading.style.display = "none";

            if (!data.success || !data.events.length) {
                empty.style.display = "block";
                return;
            }

            eventsList = data.events;
            render(eventsList);
        })
        .catch(() => loading.textContent = "Ошибка загрузки событий.");

    /* ====== Парсинг даты ====== */
    function parseDate(str) {
        if (!str) return null;
        const [d, t] = str.split(" ");
        const [y, m, da] = d.split("-");
        const [h = 0, mi = 0, s = 0] = (t || "").split(":");
        return new Date(y, m - 1, da, h, mi, s);
    }

    function formatDate(str) {
        const d = parseDate(str);
        if (!d) return "Дата неизвестна";

        return (
            d.toLocaleDateString("ru-RU", { day: "2-digit", month: "long", year: "numeric" }) +
            " / " +
            d.toLocaleTimeString("ru-RU", { hour: "2-digit", minute: "2-digit" })
        );
    }

    /* ====== Рендер ====== */
    function render(list) {
        container.innerHTML = "";

        if (!list.length) {
            empty.style.display = "block";
            return;
        }

        empty.style.display = "none";

        list.forEach(ev => {
            const dateStr = formatDate(ev.date);
            const d = parseDate(ev.date);
            const now = new Date();

            const col = document.createElement("div");
            col.className = `col-12 col-md-6 col-lg-4 event-card`;
            col.dataset.type = ev.type;
            col.dataset.date = ev.date;
            col.dataset.status = ev.status;
            col.dataset.id = ev.id;

            /* Перевод статуса */
            let status = "БИЛЕТЫ";
            if (ev.status === "soldout") status = "SOLD OUT";
            if (ev.status === "fan") status = "Для фанатов";
            if (ev.status === "secret") status = "Секретно";

            col.innerHTML = `
                <div class="single-event-area mb-30">
                    <div class="event-thumbnail">
                        <img src="${ev.image}" alt="">
                    </div>

                    <div class="event-text">
                        <h4>${ev.title}</h4>

                        <div class="event-meta-data">
                            <a class="event-place">${ev.city} - ${ev.place}</a>
                            <a class="event-date">${dateStr}</a>
                        </div>

                        <div class="event-buttons">
                            <a href="${ev.ticket_link || '#'}" class="btn see-more-btn">${status}</a>
                            <a href="/index.php?page=event_view&id=${ev.id}" class="btn see-more-btn event-more-btn">Подробнее</a>
                        </div>
                    </div>
                </div>
            `;

            container.appendChild(col);

            setTimeout(() => col.classList.add("show"), 10);
        });
    }

    /* ====== Фильтры ====== */

    const typeBtns = document.querySelectorAll("#typeFilters .filter-btn");
    const timeBtns = document.querySelectorAll("#timeFilters .filter-btn");

    let selectedType = "all";
    let selectedTime = "all";

    function applyFilters() {
        const now = new Date();

        const filtered = eventsList.filter(ev => {
            const d = parseDate(ev.date);

            const typeOk = (selectedType === "all" || ev.type === selectedType);

            let timeOk = true;
            if (selectedTime === "future") timeOk = d >= now;
            if (selectedTime === "past") timeOk = d < now;

            return typeOk && timeOk;
        });

        render(filtered);
    }

    /* обработчики */
    typeBtns.forEach(b =>
        b.addEventListener("click", () => {
            typeBtns.forEach(btn => btn.classList.remove("active"));
            b.classList.add("active");
            selectedType = b.dataset.type;
            applyFilters();
        })
    );

    timeBtns.forEach(b =>
        b.addEventListener("click", () => {
            timeBtns.forEach(btn => btn.classList.remove("active"));
            b.classList.add("active");
            selectedTime = b.dataset.time;
            applyFilters();
        })
    );
});