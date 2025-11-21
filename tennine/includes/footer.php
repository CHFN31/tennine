<?php
session_start(); // обязательно!
if (defined('TE_NN_FOOTER_INCLUDED')) {
    return;
}
define('TE_NN_FOOTER_INCLUDED', true);
?>

<footer class="footer-area">
    <div class="container">
        <div class="row d-flex flex-wrap align-items-start">
            <div class="col-12 col-md-4 mb-3">
                <a href="#"><img src="/img/core-img/logo.png" alt="" style="max-height: 40px;"></a>
                <p class="mt-2">
                    ©
                    <script>document.write(new Date().getFullYear());</script> TeNNine. Все права защищены.
                </p>
                <p>Музыка твоей души 💿</p>
            </div>

            <div class="col-12 col-md-4 mb-3">
                <h6>Связаться с нами</h6>
                <p><i class="fa fa-envelope"></i> cupportTeNNine@yandex.ru</p>
                <div class="social-links mt-2">
                    <a href="https://vk.com/tenniner" target="_blank"><i class="fa fa-vk"></i></a>
                    <a href="https://t.me/TeNNineR" target="_blank"><i class="fa fa-telegram"></i></a>
                    <a href="https://youtube.com/@tennine" target="_blank"><i class="fa fa-youtube"></i></a>
                    <a href="https://instagram.com/tennine" target="_blank"><i class="fa fa-instagram"></i></a>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-3">
                <h6>Поддержка</h6>
                <form id="subscribeForm" class="footer-form" action="send_mail.php" method="POST">
                    <input type="email" name="email" id="footerEmail" placeholder="Ваш e-mail" required>
                    <button type="submit"><i class="fa fa-paper-plane"></i></button>
                </form>
                <p class="mt-2">Подпишись, чтобы быть в курсе новых релизов</p>
            </div>
        </div>
    </div>
</footer>

<!-- ======= Global Player ======= -->
<div id="globalPlayerContainer" class="player-hidden">
    <audio id="globalPlayer" preload="metadata"></audio>
    <div class="global-player">
        <div class="player-left">
            <img id="playerCover" src="/img/bg-img/wt1.jpg" alt="cover" class="player-cover">
            <div class="track-info">
                <h5 id="playerTitle">Название трека</h5>
                <p id="playerArtist">артист</p>
            </div>
        </div>

        <div class="player-center">
            <div class="controls">
                <button id="playerPrev"><i class="fa fa-step-backward"></i></button>
                <button id="playerPlayBtn"><i class="fa fa-play"></i></button>
                <button id="playerNext"><i class="fa fa-step-forward"></i></button>
            </div>

            <div class="progress-area">
                <span id="currentTime">0:00</span>
                <input type="range" id="progressBar" value="0" min="0" max="100">
                <span id="duration">0:00</span>
            </div>
        </div>

        <div class="player-right">
            <button id="playerLike"><i class="fa fa-heart"></i></button>
            <button id="playerLyrics"><i class="fa fa-align-left"></i></button>
            <div class="volume-control">
                <i class="fa fa-volume-up"></i>
                <input type="range" id="volumeBar" min="0" max="1" step="0.01" value="1">
            </div>
            <button id="playerClose"><i class="fa fa-times"></i></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.syncLikesOnLoad) window.syncLikesOnLoad();
    });
</script>

<!-- JS -->
<script src="/js/jquery/jquery-2.2.4.min.js"></script>
<script src="/js/bootstrap/popper.min.js"></script>
<script src="/js/bootstrap/bootstrap.min.js"></script>
<script src="/js/plugins/plugins.js"></script>
<script src="/js/active.js"></script>
<script src="/js/player.js"></script>
<script src="/js/products-modal.js"></script>
<script src="/js/event.js"></script>