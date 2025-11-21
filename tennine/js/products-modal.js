document.addEventListener("DOMContentLoaded", () => {
    const modal = document.querySelector("#productModal");
    if (!modal) return; // safety

    const modalImg = modal.querySelector("#modalImg");
    const modalTitle = modal.querySelector("#modalTitle");
    const modalPrice = modal.querySelector("#modalPrice");
    const modalDesc = modal.querySelector("#modalDesc");
    const modalQuantity = modal.querySelector("#modalQuantity");
    const modalStock = modal.querySelector("#modalStock");
    const buyButton = modal.querySelector("#buyButton");
    const cartButton = modal.querySelector("#cartButton");
    const minusBtn = modal.querySelector("#minusBtn");
    const plusBtn = modal.querySelector("#plusBtn");
    const quantityValue = modal.querySelector("#quantityValue");
    const thumbGallery = modal.querySelector("#thumbGallery");
    const prevBtn = modal.querySelector(".slide-btn.prev");
    const nextBtn = modal.querySelector(".slide-btn.next");
    const closeModal = modal.querySelector(".close-modal");

    const deliveryToggle = modal.querySelector("#deliveryToggle");
    const deliveryInfo = modal.querySelector("#deliveryInfo");
    const sizeGuideToggle = modal.querySelector("#sizeGuideToggle");
    const sizeGuideModal = document.getElementById("sizeGuideModal");

    const zoomModal = document.getElementById("zoomModal");
    const zoomedImg = document.getElementById("zoomedImg");
    const zoomClose = zoomModal?.querySelector(".close-modal");

    let currentImages = [];
    let currentIndex = 0;
    let quantity = 1;
    let isBuying = false;

    // === Удобная обёртка вокруг нашего глобального алерта ===
    function show(msg, icon = "💬") {
        const baseBox = document.getElementById("alertBox");
        if (!baseBox) return console.log(`${icon} ${msg}`);

        const alert = baseBox.cloneNode(true);
        alert.id = "";
        alert.innerHTML = `${icon} ${msg}`;
        alert.style.display = "block";
        alert.classList.remove("show");
        document.body.appendChild(alert);

        // Вычисляем, сколько alert'ов уже есть на экране
        const alerts = Array.from(document.querySelectorAll(".custom-alert.show"));
        const offset = 500 + alerts.length * 60;

        alert.style.top = `${offset}px`;
        alert.style.left = "50%";
        alert.style.transform = "translate(-50%, -50%)";

        setTimeout(() => alert.classList.add("show"), 10);

        // Автоматическое скрытие
        setTimeout(() => {
            alert.classList.remove("show");
            setTimeout(() => alert.remove(), 400);
        }, 3000);

        // Если на экране больше 3, удаляем старый
        if (alerts.length > 3) {
            alerts[0].classList.remove("show");
            setTimeout(() => alerts[0].remove(), 400);
        }
    }

    // ======= ПОКУПКА =======
    buyButton.addEventListener("click", () => handleAction("buy"));
    cartButton.addEventListener("click", () => handleAction("cart"));

    function handleAction(type) {
        if (isBuying) return;
        isBuying = true;

        const pid = modal.dataset.productId;
        const qty = quantity;
        const hasSizeGuide = modal.querySelector("#sizeGuideToggle").style.display !== "none";
        const selectedSize = modal.querySelector(".sizes button.active");

        // 1️⃣ Если пользователь не авторизован
        if (!window.USER_AUTH) {
            // Если не выбран размер — два сообщения
            if (hasSizeGuide && !selectedSize) {
                show("Пожалуйста, выберите размер перед покупкой 👕", "⚠️");
                setTimeout(() => {
                    show("Чтобы " + (type === "buy" ? "купить товар" : "добавить в корзину") + ", авторизуйтесь.", "⚠️");
                }, 900);
            } else {
                // Только одно сообщение
                show("Чтобы " + (type === "buy" ? "купить товар" : "добавить в корзину") + ", авторизуйтесь.", "⚠️");
            }
            isBuying = false;
            return;
        }

        // 2️⃣ Если размер обязателен, но не выбран
        if (hasSizeGuide && !selectedSize) {
            show("Пожалуйста, выберите размер перед покупкой 👕", "⚠️");
            isBuying = false;
            return;
        }

        // 3️⃣ Всё ок — выполняем покупку
        fetch("buy.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `product_id=${encodeURIComponent(pid)}&quantity=${encodeURIComponent(qty)}`
        })
            .then(res => res.json())
            .then(data => {
                if (!data) {
                    show("Ошибка соединения", "⚠️");
                    return;
                }

                show(data.message, data.status === "success" ? "✅" : "⚠️");

                if (data.status === "success") {
                    const newStock = parseInt(data.new_stock ?? -1, 10);
                    modalQuantity.textContent = `В наличии: ${newStock} шт.`;
                    modalStock.textContent = newStock > 0 ? "✅ В наличии" : "❌ Нет в наличии";
                    if (newStock <= 0)
                        [buyButton, cartButton, minusBtn, plusBtn].forEach(b => b.disabled = true);
                }
            })
            .catch(() => show("Ошибка сети. Попробуйте позже.", "⚠️"))
            .finally(() => (isBuying = false));
    }

    // открыть модалку по клику на карточку
    document.querySelectorAll(".product-item").forEach(card => {
        card.style.cursor = "pointer";
        card.addEventListener("click", () => {
            const stock = parseInt(card.dataset.stock || "0", 10);
            modal.dataset.productId = card.dataset.productId;
            modal.dataset.productName = card.dataset.name;

            modalTitle.textContent = card.dataset.name || "Товар";
            modalPrice.textContent = `Цена: ${card.dataset.price || 0}₽`;
            modalDesc.textContent = card.dataset.desc || "Описание отсутствует";

            // показать или скрыть кнопку "Размерная сетка"
            const hasSizeGuide = card.dataset.sizeGuide === "true";
            const sizeGuideBlock = modal.querySelector("#sizeGuideToggle");
            if (hasSizeGuide) {
                sizeGuideBlock.style.display = "block";
            } else {
                sizeGuideBlock.style.display = "none";
            }

            const sizeGuideImg = document.querySelector("#sizeGuideImg");
            if (sizeGuideImg) {
                const name = (card.dataset.name || "").toLowerCase();
                let guideSrc = "img/bg-img/size-guide.jpg";
                if (name.includes("толстовка") || name.includes("худи"))
                    guideSrc = "img/bg-img/tees2.jpg";
                else if (name.includes("футболка"))
                    guideSrc = "img/bg-img/tees.jpg";
                else if (name.includes("брюки") || name.includes("штаны"))
                    guideSrc = "img/bg-img/pants-guide.jpg";
                sizeGuideImg.src = guideSrc;
            }

            // images поле может быть data-images или data-image
            const raw = card.dataset.images && card.dataset.images.trim()
                ? card.dataset.images
                : (card.dataset.image || "");
            currentImages = raw.split(",").map(s => s.trim()).filter(Boolean);
            if (currentImages.length === 0) currentImages = ["img/bg-img/default-product.jpg"];
            currentIndex = 0;
            modalImg.src = currentImages[0];

            // миниатюры
            thumbGallery.innerHTML = "";
            currentImages.forEach((src, i) => {
                const img = document.createElement("img");
                img.src = src;
                if (i === 0) img.classList.add("active");
                img.addEventListener("click", () => {
                    currentIndex = i;
                    modalImg.src = src;
                    thumbGallery.querySelectorAll("img").forEach(t => t.classList.remove("active"));
                    img.classList.add("active");
                });
                thumbGallery.appendChild(img);
            });

            // Управление стрелками через класс .has-arrows
            if (currentImages.length > 1) modal.classList.add("has-arrows");
            else modal.classList.remove("has-arrows");

            // показать количество на складе
            modalQuantity.textContent = stock > 0 ? `В наличии: ${stock} шт.` : `В наличии: 0 шт.`;
            modalStock.textContent = stock > 0 ? "✅ В наличии" : "❌ Нет в наличии";

            // заблокировать элементы, если нет в наличии
            [buyButton, cartButton, minusBtn, plusBtn].forEach(b => b.disabled = stock <= 0);

            // сброс состояния выбора размера — но локально, только для модалки:
            modal.querySelectorAll(".sizes button").forEach(b => b.classList.remove("active"));

            // сброс количества
            quantity = 1;
            quantityValue.textContent = quantity;

            // show modal
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add("visible"), 10);
        });
    });

    // стрелки
    prevBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (currentImages.length < 2) return;
        currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
        modalImg.src = currentImages[currentIndex];
        updateThumbActive();
    });
    nextBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (currentImages.length < 2) return;
        currentIndex = (currentIndex + 1) % currentImages.length;
        modalImg.src = currentImages[currentIndex];
        updateThumbActive();
    });
    function updateThumbActive() {
        thumbGallery.querySelectorAll("img").forEach((t, i) => t.classList.toggle("active", i === currentIndex));
    }

    // количество
    minusBtn.addEventListener("click", () => {
        if (quantity > 1) quantity--;
        quantityValue.textContent = quantity;
    });
    plusBtn.addEventListener("click", () => {
        quantity++;
        quantityValue.textContent = quantity;
    });

    // размеры — локальные обработчики (только внутри модалки)
    modal.querySelectorAll(".sizes button").forEach(btn => {
        btn.addEventListener("click", (e) => {
            modal.querySelectorAll(".sizes button").forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
        });
    });

    // Info о доставке (в модалке)
    if (deliveryToggle && deliveryInfo) {
        deliveryToggle.addEventListener("click", () => {
            deliveryInfo.classList.toggle("visible");
            // можно управлять стилем через css: .info-text { display:none } .info-text.visible { display:block }
            if (deliveryInfo.classList.contains("visible")) deliveryInfo.style.display = "block";
            else deliveryInfo.style.display = "none";
        });
    }

    // Размерная сетка — открываем отдельную модалку
    if (sizeGuideToggle && sizeGuideModal) {
        sizeGuideToggle.addEventListener("click", () => sizeGuideModal.style.display = "flex");
    }

    // зум (клик по главной картинке)
    if (modalImg) {
        modalImg.addEventListener("click", () => {
            zoomedImg.src = currentImages[currentIndex];
            zoomModal.style.display = "flex";
        });
    }
    if (zoomClose) zoomClose.addEventListener("click", () => zoomModal.style.display = "none");
    if (zoomModal) zoomModal.addEventListener("click", e => { if (e.target === zoomModal) zoomModal.style.display = "none"; });

    // закрытие модалки
    closeModal.addEventListener("click", () => closeProductModal());
    modal.addEventListener("click", (e) => { if (e.target === modal) closeProductModal(); });

    function closeProductModal() {
        modal.classList.remove("visible");
        setTimeout(() => modal.style.display = "none", 220);
        // сброс размеров локально
        modal.querySelectorAll(".sizes button").forEach(b => b.classList.remove("active"));
    }

    // Закрытие модалки размерной сетки
    if (sizeGuideModal) {
        const sizeGuideClose = sizeGuideModal.querySelector(".close-modal");
        sizeGuideClose.addEventListener("click", () => sizeGuideModal.style.display = "none");
        sizeGuideModal.addEventListener("click", (e) => {
            if (e.target === sizeGuideModal) sizeGuideModal.style.display = "none";
        });
    }

});