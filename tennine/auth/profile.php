<?php
session_start();
require_once '../includes/db.php';

// Проверяем авторизацию
if (!isset($_SESSION['user'])) {
    header('Location: /auth/login.php');
    exit;
}

$user = $_SESSION['user'];

// Получаем заказы пользователя
$stmt = $pdo->prepare("
    SELECT o.id, p.name AS product_name, o.quantity, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.user_email = ?
    ORDER BY o.id DESC
");
$stmt->execute([$user['email']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$avatarPath = !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : null;
?>

<?php include_once '../includes/header.php'; ?>

<link rel="stylesheet" href="/css/profile.css">

<section class="profile-area section-padding-100" style="min-height:80vh;">
    <div class="container">
        <div class="profile-box"
            style="background:#f9f9f9; border-radius:15px; padding:30px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <h2 class="text-center mb-4" style="font-weight:700;">Мой профиль</h2>

            <div class="profile-header d-flex flex-wrap align-items-center justify-content-between">
                <div class="avatar-wrapper text-center" style="flex:0 0 200px;">
                    <div class="avatar-box"
                        style="position:relative; width:160px; height:160px; margin:auto; border-radius:50%; overflow:hidden; border:3px solid #ddd;">
                        <?php if ($avatarPath): ?>
                            <img src="<?= $avatarPath ?>" alt="Аватар" id="profileAvatar"
                                style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <div id="profileAvatar"
                                style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#777; font-weight:500; background:#eaeaea;">
                                Нет фотографии
                            </div>
                        <?php endif; ?>
                    </div>

                    <form id="avatarForm" enctype="multipart/form-data" method="POST" style="margin-top:10px;">
                        <label for="avatarUpload" class="btn btn-sm btn-dark" style="cursor:pointer;">Изменить
                            фото</label>
                        <input type="file" id="avatarUpload" name="avatar" accept="image/*" style="display:none;">
                    </form>
                </div>

                <div class="profile-info" style="flex:1; padding-left:30px;">
                    <h4 style="font-weight:600;">
                        Ваш Никнейм:
                        <span id="usernameDisplay"><?= htmlspecialchars($user['username']); ?></span>
                        <i class="fa fa-pencil edit-username" title="Изменить ник"
                            style="cursor:pointer; color:#333; margin-left:8px;"></i>
                    </h4>

                    <div id="usernameEdit" style="display:none; margin-top:10px;">
                        <input type="text" id="usernameInput" class="form-control mb-2" style="max-width:250px;"
                            value="<?= htmlspecialchars($user['username']); ?>">
                        <button id="saveUsernameBtn" class="btn btn-sm btn-dark">Сохранить</button>
                    </div>

                    <p><b>Ваш Email:</b> <?= htmlspecialchars($user['email']); ?></p>
                    <p><b>Дата регистрации:</b> <?= htmlspecialchars($user['created_at'] ?? '—'); ?></p>

                    <a href="/auth/logout.php" class="btn oneMusic-btn mt-3">Выйти</a>
                </div>
            </div>

            <hr class="divider">
            <h4 class="orders-title">❤️ Понравившиеся треки</h4>

            <div class="favorites-wrapper">
                <?php
                $stmt = $pdo->prepare("
                    SELECT t.id, t.title, t.artist, t.cover_path, t.file_path, t.duration
                    FROM favorites f
                    JOIN tracks t ON f.track_id = t.id
                    WHERE f.user_id = ?
                    ORDER BY f.added_at DESC
                ");
                $stmt->execute([$user['id']]);
                $favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($favorites):
                    foreach ($favorites as $track):
                        $cover = '/' . ltrim($track['cover_path'], '/');
                        $audio = '/' . ltrim($track['file_path'], '/');
                        $duration = trim($track['duration'] ?? '');
                        if ($duration === '') {
                            $duration = '0:00';
                        }
                        ?>
                        <div class="favorite-track track-item" data-track-id="<?= (int) $track['id']; ?>">
                            <div class="fav-left">
                                <img src="<?= htmlspecialchars($cover); ?>" alt="cover" class="fav-cover">
                                <div class="fav-meta">
                                    <h6 class="fav-title"><?= htmlspecialchars($track['title']); ?></h6>
                                    <p class="fav-artist"><?= htmlspecialchars($track['artist']); ?></p>

                                    <!-- мини-бар ПОД названием и артистом -->
                                    <div class="mini-progress">
                                        <span class="mini-current">0:00</span>
                                        <input type="range" class="mini-bar" min="0" max="100" value="0">
                                        <span class="mini-duration" data-full="<?= htmlspecialchars($duration); ?>">
                                            <?= htmlspecialchars($duration); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="fav-actions">
                                <!-- кнопка удаления из избранного -->
                                <button class="fav-remove-btn" data-track-id="<?= (int) $track['id']; ?>"
                                    title="Убрать из избранного">
                                    <i class="fa fa-heart"></i>
                                    <span class="fav-remove-slash"></span>
                                </button>

                                <!-- play-кнопка, обычная track-play, чтобы подцепился player.js -->
                                <button class="track-play fav-play-btn" data-id="<?= (int) $track['id']; ?>"
                                    data-src="<?= htmlspecialchars($audio); ?>"
                                    data-title="<?= htmlspecialchars($track['title']); ?>"
                                    data-artist="<?= htmlspecialchars($track['artist']); ?>"
                                    data-cover="<?= htmlspecialchars($cover); ?>">
                                    <i class="fa fa-play"></i>
                                </button>
                            </div>
                        </div>
                        <?php
                    endforeach;
                else: ?>
                    <p class="no-orders">У вас пока нет избранных треков 😢</p>
                <?php endif; ?>
            </div>

            <hr style="margin:30px 0;">

            <h4 style="font-weight:600;">📦 Мои заказы</h4>

            <div class="orders-table-wrapper mt-3">
                <?php if (count($orders) > 0): ?>
                    <table class="orders-table"
                        style="width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden;">
                        <thead style="background:#222; color:#fff;">
                            <tr>
                                <th style="padding:10px;">ID заказа</th>
                                <th>Товар</th>
                                <th>Количество</th>
                                <th>Дата заказа</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr style="border-bottom:1px solid #eee;">
                                    <td style="padding:10px;">#<?= $order['id']; ?></td>
                                    <td><?= htmlspecialchars($order['product_name']); ?></td>
                                    <td><?= $order['quantity']; ?></td>
                                    <td><?= date('d.m.Y H:i', strtotime($order['order_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-orders">Вы ещё ничего не заказывали 😅</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include_once '../includes/footer.php'; ?>

<!-- Alert Box -->
<div id="alertBox" class="custom-alert"></div>

<script>
    // === ЕДИНЫЙ ALERT ДЛЯ ВСЕГО САЙТА ===
    window.showAlert = function (message, icon = "") {
        const box = document.getElementById("alertBox");
        if (!box) return console.log(`${icon} ${message}`);

        box.innerHTML = `${icon} ${message}`;
        box.style.display = "block";
        setTimeout(() => box.classList.add("show"), 10);

        clearTimeout(window._alertTimeout);
        window._alertTimeout = setTimeout(() => {
            box.classList.remove("show");
            setTimeout(() => box.style.display = "none", 400);
        }, 3000);
    };

    // переопределяем alert, но показываем наш снизу
    window.alert = function (message) {
        window.showAlert(message);
    };

    // === ЗАГРУЗКА АВАТАРА ===
    document.getElementById('avatarUpload').addEventListener('change', function () {
        const formData = new FormData(document.getElementById('avatarForm'));

        fetch('/auth/update_avatar.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const newSrc = data.avatar + '?v=' + Date.now();

                    const profileAvatar = document.getElementById('profileAvatar');
                    if (profileAvatar) profileAvatar.src = newSrc;

                    const headerAvatar = document.querySelector('.profile-btn img');
                    if (headerAvatar) headerAvatar.src = newSrc;

                    showAlert("Фотография успешно обновлена ✅");
                } else {
                    showAlert(data.message, "⚠️");
                }
            })
            .catch(() => showAlert("Ошибка при загрузке фото", "⚠️"));
    });

    // === РЕДАКТИРОВАНИЕ НИКА ===
    document.querySelector('.edit-username').addEventListener('click', () => {
        document.getElementById('usernameDisplay').style.display = 'none';
        document.querySelector('.edit-username').style.display = 'none';
        document.getElementById('usernameEdit').style.display = 'block';
    });

    document.getElementById('saveUsernameBtn').addEventListener('click', () => {
        const newName = document.getElementById('usernameInput').value.trim();
        if (newName === '' || /[А-Яа-яЁё]/.test(newName)) {
            showAlert("❌ Никнейм не должен содержать русские буквы");
            return;
        }

        fetch('/auth/update_username.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'username=' + encodeURIComponent(newName)
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('usernameDisplay').textContent = newName;
                    document.getElementById('usernameDisplay').style.display = 'inline';
                    document.querySelector('.edit-username').style.display = 'inline';
                    document.getElementById('usernameEdit').style.display = 'none';

                    const headerName = document.querySelector('.profile-btn span');
                    if (headerName) headerName.textContent = newName;

                    showAlert("Никнейм успешно изменён ✅");
                } else {
                    showAlert(data.message, "⚠️");
                }
            })
            .catch(() => showAlert("Ошибка при сохранении ника", "⚠️"));
    });

    // === УДАЛЕНИЕ ИЗ ИЗБРАННОГО В ПРОФИЛЕ ===
    document.addEventListener("click", async e => {
        const btn = e.target.closest(".fav-remove-btn");
        if (!btn) return;

        const id = btn.dataset.trackId;

        try {
            const res = await fetch("/actions/favorite_track.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "track_id=" + encodeURIComponent(id)
            });

            const data = await res.json();

            if (data.status === "removed") {
                // синхронизируем лайки на всём сайте
                if (window.updateAllLikeButtons) {
                    window.updateAllLikeButtons(id, false);
                }

                const row = btn.closest(".favorite-track");
                if (row) {
                    row.style.opacity = "0";
                    row.style.transition = "opacity 0.25s";
                    setTimeout(() => row.remove(), 250);
                }

                showAlert("💔 Удалено из избранного");
            } else if (data.message) {
                showAlert(data.message, "⚠️");
            }
        } catch (err) {
            console.warn(err);
            showAlert("Ошибка удаления", "⚠️");
        }
    });
</script>

<style>
    /* ====== ПОНРАВИВШИЕСЯ ТРЕКИ — A1 STYLE ====== */

    .favorites-wrapper {
        margin-top: 15px;
    }

    .favorite-track {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px;
        border-radius: 10px;
        transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
        margin-bottom: 6px;
    }

    .favorite-track:hover {
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        transform: translateY(-1px);
    }

    .fav-left {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 0;
    }

    .fav-cover {
        width: 58px;
        height: 58px;
        border-radius: 7px;
        object-fit: cover;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
    }

    .fav-meta {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
        width: 100%;
    }

    .fav-title {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #111;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fav-artist {
        margin: 0;
        font-size: 13px;
        color: #777;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* мини-бар под названием */
    .mini-progress {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        font-size: 12px;
        color: #666;
    }

    .mini-progress .mini-current,
    .mini-progress .mini-duration {
        width: 36px;
        text-align: center;
        font-variant-numeric: tabular-nums;
    }

    .mini-progress .mini-bar {
        flex: 1;
        -webkit-appearance: none;
        appearance: none;
        height: 4px;
        border-radius: 999px;
        background: #e6e6e6;
        outline: none;
        cursor: pointer;
    }

    .mini-progress .mini-bar::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #ff6b6b;
        cursor: pointer;
        margin-top: -3px;
    }

    .mini-progress .mini-bar::-moz-range-thumb {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #ff6b6b;
        cursor: pointer;
        border: none;
    }

    .fav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: 16px;
    }

    /* кнопка удаления — чистое сердечко с диагональной чертой */
    .fav-remove-btn {
        left: 10px;
        position: relative;
        border-radius: 50%;
        border: none;
        outline: none;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.1s ease;
    }

    .fav-remove-btn i {
        color: #e74c3c;
        font-size: 17px;
    }

    .fav-remove-slash {
        position: absolute;
        width: 21px;
        height: 2px;
        background: #e74c3c;
        transform: rotate(-40deg);
        border-radius: 999px;
        pointer-events: none;
    }

    .fav-remove-btn:hover {
        background: rgba(231, 76, 60, 0.08);
        transform: translateY(-1px);
    }

    .fav-remove-btn:active {
        transform: translateY(0);
    }

    /* play-кнопка */
    .fav-play-btn {
        right: 770px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: #111;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        transition: transform 0.12s ease, box-shadow 0.12s ease, background 0.15s ease;
    }

    .fav-play-btn i {
        font-size: 15px;
        margin-left: 1px;
    }

    .fav-play-btn.playing,
    .fav-play-btn:hover {
        background: #ff6b6b;
        box-shadow: 0 6px 14px rgba(255, 107, 107, 0.55);
        transform: translateY(-1px);
    }

    .fav-play-btn:active {
        transform: translateY(0);
        box-shadow: 0 3px 7px rgba(0, 0, 0, 0.25);
    }

    /* общий alert */
    .custom-alert {
        position: fixed;
        /* ✅ фиксы для растяжения */
        max-width: 320px;
        /* ограничиваем ширину */
        text-align: center;
        /* выравнивание по центру */
        word-wrap: break-word;
        /* перенос длинных слов */
        white-space: normal;
        /* разрешаем перенос строк */
    }

    .custom-alert.show {
        display: block;
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
</style>