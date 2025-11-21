<?php
// actions/search_albums.php
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: text/html; charset=utf-8');

$qRaw = $_GET['q'] ?? '';
$type = $_GET['type'] ?? '*';

$q = trim($qRaw);
if ($q === '') {
    echo '';
    exit;
}

$like = '%' . $q . '%';

// helpers
function h($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function hl($text, $query)
{
    $text = $text ?? '';
    if ($query === '') {
        return h($text);
    }
    $safe = h($text);
    $pattern = '/' . preg_quote($query, '/') . '/iu';
    return preg_replace($pattern, '<span class="hl">$0</span>', $safe);
}

// фильтр по типу альбома
$catSql = '';
$paramsAlbums = [
    ':q_like' => $like,
    ':q_exact' => $q,
];
$paramsTracks = [
    ':q_like' => $like,
    ':q_exact' => $q,
];

if ($type !== '*' && in_array($type, ['album', 'ep', 'single'], true)) {
    $catSql = ' AND a.category = :cat ';
    $paramsAlbums[':cat'] = $type;
    $paramsTracks[':cat'] = $type;
}

/* ===== 1. АЛЬБОМЫ =====
   — все «проблемные» поля в агрегатах MAX(), чтобы не ругался ONLY_FULL_GROUP_BY
*/

$sqlAlbums = "
SELECT 
    a.id,
    ANY_VALUE(a.title)       AS title,
    ANY_VALUE(a.artist)      AS artist,
    ANY_VALUE(a.cover_path)  AS cover_path,
    ANY_VALUE(a.release_date) AS release_date,
    ANY_VALUE(a.category)    AS category,
    GROUP_CONCAT(DISTINCT ar.name ORDER BY ar.name SEPARATOR ', ') AS real_artists,
    (
        MAX(CASE WHEN LOWER(a.title) = LOWER(:q_exact) THEN 50 ELSE 0 END) +
        MAX(CASE WHEN LOWER(a.title) LIKE LOWER(:q_like) THEN 30 ELSE 0 END) +
        MAX(CASE WHEN LOWER(t.title)  LIKE LOWER(:q_like) THEN 20 ELSE 0 END) +
        MAX(CASE WHEN LOWER(a.artist) LIKE LOWER(:q_like) THEN 10 ELSE 0 END) +
        MAX(CASE WHEN LOWER(ar.name)  LIKE LOWER(:q_like) THEN 10 ELSE 0 END)
    ) AS relevance
FROM albums a
LEFT JOIN album_artists aa ON aa.album_id = a.id
LEFT JOIN artists ar       ON ar.id = aa.artist_id
LEFT JOIN tracks t         ON t.album_id = a.id
WHERE (
    a.title  LIKE :q_like
    OR a.artist LIKE :q_like
    OR ar.name LIKE :q_like
    OR t.title LIKE :q_like
    OR t.artist LIKE :q_like
)
$catSql
GROUP BY a.id
HAVING relevance > 0
ORDER BY relevance DESC, ANY_VALUE(a.release_date) DESC
LIMIT 30
";

$stmt = $pdo->prepare($sqlAlbums);
$stmt->execute($paramsAlbums);
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===== 2. ТРЕКИ ===== */

$sqlTracks = "
SELECT 
    t.id,
    ANY_VALUE(t.title)      AS title,
    ANY_VALUE(t.artist)     AS artist,
    ANY_VALUE(t.duration)   AS duration,
    ANY_VALUE(t.file_path)  AS file_path,
    ANY_VALUE(t.cover_path) AS cover_path,
    ANY_VALUE(t.album_id)   AS album_id,
    ANY_VALUE(a.title)      AS album_title,
    ANY_VALUE(a.artist)     AS album_artist,
    (
        MAX(CASE WHEN LOWER(t.title) = LOWER(:q_exact) THEN 50 ELSE 0 END) +
        MAX(CASE WHEN LOWER(t.title) LIKE LOWER(:q_like) THEN 30 ELSE 0 END) +
        MAX(CASE WHEN LOWER(a.title) LIKE LOWER(:q_like) THEN 15 ELSE 0 END) +
        MAX(CASE WHEN LOWER(t.artist) LIKE LOWER(:q_like) THEN 10 ELSE 0 END) +
        MAX(CASE WHEN LOWER(ar.name)  LIKE LOWER(:q_like) THEN 10 ELSE 0 END)
    ) AS relevance
FROM tracks t
LEFT JOIN albums a       ON a.id = t.album_id
LEFT JOIN track_artists ta ON ta.track_id = t.id
LEFT JOIN artists ar        ON ar.id = ta.artist_id
WHERE (
    t.title  LIKE :q_like
    OR t.artist LIKE :q_like
    OR a.title LIKE :q_like
    OR ar.name LIKE :q_like
)
" . ($catSql ? " AND a.category = :cat " : "") . "
GROUP BY t.id
HAVING relevance > 0
ORDER BY relevance DESC
LIMIT 40
";

$stmt = $pdo->prepare($sqlTracks);
$stmt->execute($paramsTracks);
$tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===== 3. АРТИСТЫ ===== */

$sqlArtists = "
SELECT id, name, photo
FROM artists
WHERE name LIKE :q_like
ORDER BY 
    CASE WHEN LOWER(name) = LOWER(:q_exact) THEN 0 ELSE 1 END,
    name ASC
LIMIT 15
";

$stmt = $pdo->prepare($sqlArtists);
$stmt->execute([
    ':q_like' => $like,
    ':q_exact' => $q,
]);
$artists = $stmt->fetchAll(PDO::FETCH_ASSOC);

$hasAlbums = !empty($albums);
$hasTracks = !empty($tracks);
$hasArtists = !empty($artists);

// если вообще ничего не нашли — отдаем ПУСТОЙ ответ,
// а «Ничего не найдено» уже показывает JS через #searchEmpty
if (!$hasAlbums && !$hasTracks && !$hasArtists) {
    echo '';
    exit;
}

?>
<?php if ($hasAlbums): ?>
    <!-- служебная сетка альбомов для JS (в самой выдаче мы её скрываем через CSS) -->
    <div class="search-albums-grid search-albums-grid--internal">
        <?php
        $catMap = [
            'album' => 'АЛЬБОМ',
            'ep' => 'EP',
            'single' => 'СИНГЛ'
        ];
        foreach ($albums as $a):
            $cover = '/' . ltrim($a['cover_path'] ?? 'img/bg-img/a1.jpg', '/');
            $catKey = strtolower($a['category'] ?? '');
            $catLabel = $catMap[$catKey] ?? '';
            $year = '';
            if (!empty($a['release_date'])) {
                $year = date('Y', strtotime($a['release_date']));
            }
            $artistsStr = $a['real_artists'] ?: $a['artist'];
            ?>
            <article class="album-item" data-type="<?= h($a['category'] ?? '') ?>" data-album-id="<?= (int) $a['id'] ?>">
                <div class="album-link open-album" data-id="<?= (int) $a['id'] ?>" aria-label="<?= h($a['title']) ?>">
                    <div class="album-cover">
                        <img src="<?= h($cover) ?>" alt="<?= h($a['title']) ?>">
                        <button class="album-play-btn track-play" data-id="" data-album-id="<?= (int) $a['id'] ?>"
                            data-type="album" data-src="" data-title="<?= h($a['title']) ?>" data-artist="<?= h($artistsStr) ?>"
                            data-cover="<?= h($cover) ?>">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>
                    <div class="album-meta">
                        <h5 class="album-title"><?= hl($a['title'], $q) ?></h5>
                        <p class="album-artist"><?= hl($artistsStr, $q) ?></p>
                        <?php if ($catLabel): ?>
                            <p class="album-category"><?= $catLabel ?></p>
                        <?php endif; ?>
                        <?php if ($year): ?>
                            <p class="album-year"><?= (int) $year ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="search-bottom-row">
    <!-- ====== ТРЕКИ ====== -->
    <div class="search-tracks-col">
        <h3 class="search-block-title">Треки по запросу</h3>

        <?php if ($hasTracks): ?>
            <ul class="search-tracks-list">
                <?php foreach ($tracks as $t):
                    $cover = '/' . ltrim($t['cover_path'] ?? 'img/bg-img/a1.jpg', '/');
                    $artistName = $t['artist'] ?: $t['album_artist'];
                    ?>
                    <li class="search-track-item" data-track-id="<?= (int) $t['id'] ?>">
                        <div class="search-track-main">

                            <!-- обложка трека -->
                            <div class="search-track-cover">
                                <img src="<?= h($cover) ?>" alt="<?= h($t['title']) ?>">
                            </div>

                            <!-- play -->
                            <button class="track-play" data-id="<?= (int) $t['id'] ?>" data-src="<?= h($t['file_path']) ?>"
                                data-title="<?= h($t['title']) ?>" data-artist="<?= h($artistName) ?>"
                                data-cover="<?= h($cover) ?>" data-album-id="<?= (int) $t['album_id'] ?>">
                                <i class="fa fa-play"></i>
                            </button>

                            <!-- текст -->
                            <div class="search-track-text">
                                <div class="st-title"><?= hl($t['title'], $q) ?></div>
                                <div class="st-meta">
                                    <span class="st-artist"><?= hl($artistName, $q) ?></span>
                                    <?php if (!empty($t['album_title'])): ?>
                                        <span class="st-dot">•</span>
                                        <span class="st-album"><?= hl($t['album_title'], $q) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ⭐⭐ ДОБАВЛЯЕМ ЭТО (СПРАВА!) ⭐⭐ -->
                            <div class="search-track-actions">

                                <!-- избранное -->
                                <button class="track-like-btn <?= $isLiked ? 'liked' : '' ?>" data-track-id="<?= $t['id'] ?>">
                                    <i class="fa <?= $isLiked ? 'fa-heart' : 'fa-heart-o' ?>"></i>
                                </button>

                                <button class="track-lyrics-btn" data-track-id="<?= $t['id'] ?>">
                                    <i class="fa fa-align-left"></i>
                                </button>

                            </div>
                        </div>

                        <!-- мини плеер -->
                        <div class="mini-progress track-controls">
                            <span class="mini-current">0:00</span>
                            <input type="range" class="mini-bar" min="0" max="100" value="0">
                            <span class="mini-duration"><?= h($t['duration'] ?: "0:00") ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="search-empty-inline">Треки не найдены</p>
        <?php endif; ?>
    </div>

    <!-- ====== АРТИСТЫ ====== -->
    <div class="search-artists-col">
        <h3 class="search-block-title">Артисты</h3>

        <?php if ($hasArtists): ?>
            <ul class="search-artists-list">
                <?php foreach ($artists as $ar):
                    $photo = $ar['photo'] ? '/' . ltrim($ar['photo'], '/') : '/img/bg-img/pa1.jpg';
                    ?>
                    <li class="search-artist-item">
                        <a href="/artist.php?id=<?= (int) $ar['id'] ?>" class="search-artist-link">
                            <div class="search-artist-thumb">
                                <img src="<?= h($photo) ?>" alt="<?= h($ar['name']) ?>">
                            </div>
                            <div class="search-artist-name">
                                <?= hl($ar['name'], $q) ?>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="search-empty-inline">Артисты не найдены</p>
        <?php endif; ?>
    </div>
</div>