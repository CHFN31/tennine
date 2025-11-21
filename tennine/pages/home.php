<?php
session_start();
?>

<section class="hero-area">
    <div class="hero-slides owl-carousel">
        <!-- Single Hero Slide -->
        <div class="single-hero-slide d-flex align-items-center justify-content-center">
            <!-- Slide Img -->
            <div class="slide-img bg-img" style="background-image: url(img/bg-img/bg-1.jpg);"></div>
            <!-- Slide Content -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="hero-slides-content text-center">
                            <h6 data-animation="fadeInUp" data-delay="100ms">Недавний альбом</h6>
                            <h2 data-animation="fadeInUp" data-delay="300ms">STEP FOR FAME <span>STEP FOR
                                    FAME</span></h2>
                            <a data-animation="fadeInUp" data-delay="500ms" target="_blank"
                                href="https://vk.com/music/playlist/-192788572_10_165ad153a75eaec1db"
                                class="btn oneMusic-btn mt-50">Слушать <i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Hero Slide -->
        <div class="single-hero-slide d-flex align-items-center justify-content-center">
            <!-- Slide Img -->
            <div class="slide-img bg-img" style="background-image: url(img/bg-img/bg-2.jpg);"></div>
            <!-- Slide Content -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="hero-slides-content text-center">
                            <h6 data-animation="fadeInUp" data-delay="100ms">Недавний альбом</h6>
                            <h2 data-animation="fadeInUp" data-delay="300ms">FANGS OF FATE <span>FANGS OF
                                    FATE</span></h2>
                            <a data-animation="fadeInUp" data-delay="500ms" target="_blank"
                                href="https://vk.com/music/playlist/479782102_22_9a7cedad3e46e8b047"
                                class="btn oneMusic-btn mt-50">Слушать <i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Hero Area End ##### -->

<!-- ##### Artists Area Start ##### -->
<section class="artists-area section-padding-100 bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <p>Наша команда</p>
                    <h2>Артисты TeNNine</h2>
                </div>
            </div>
        </div>

        <div class="artists-slideshow owl-carousel">
            <!-- Artist 1 -->
            <div class="single-artist" data-artist="effort">
                <img src="/img/artists/effort-bw.png" class="artist-photo bw" alt="effort">
                <img src="/img/artists/effort-color.png" class="artist-photo color" alt="effort">
                <h5>effort</h5>
            </div>

            <!-- Artist 2 -->
            <div class="single-artist" data-artist="seekerjustice">
                <img src="/img/artists/sj-bw.png" class="artist-photo bw" alt="SeekerJustice">
                <img src="/img/artists/sj-color.png" class="artist-photo color" alt="SeekerJustice">
                <h5>SeekerJustice</h5>
            </div>

            <!-- Artist 3 -->
            <div class="single-artist" data-artist="whataru">
                <img src="/img/artists/whataru-bw.png" class="artist-photo bw" alt="WHATarU?">
                <img src="/img/artists/whataru-color.png" class="artist-photo color" alt="WHATarU?">
                <h5>WHATarU?</h5>
            </div>
        </div>
    </div>
</section>
<!-- ##### Artists Area End ##### -->

<!-- ===== Artist Modals ===== -->
<div id="artistModal" class="artist-modal">
    <div class="artist-modal-content">
        <span class="close-modal">&times;</span>
        <div id="artistModalInner"></div>
    </div>
</div>

<!-- ##### Latest Albums Area Start ##### -->
<section class="latest-albums-area section-padding-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <p>Что нового?</p>
                    <h2>Последние релизы</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="ablums-text text-center mb-70">
                    <p>Музыка не стоит на месте - и мы тоже. На платформе появились новые релизы от участников
                        объединения <b>TeNNine:</b> свежие треки, альбомы и EP, в которых каждая строчка и каждый
                        бит пропитаны настоящим вайбом.</p>

                    <p>Залетай на сайт, слушай новое, поддерживай артистов и следи за обновлениями - впереди ещё
                        много громких премьер.</p>

                    <p>#TeNNine #NewRelease #Музыка</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="albums-slideshow owl-carousel">
                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a1.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank" href="https://vk.com/music/playlist/-192788572_10_165ad153a75eaec1db">
                                <h5>STEP FOR FAME</h5>
                            </a>
                            <p>Альбом • 2025</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a2.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank" href="https://vk.com/music/playlist/479782102_22_9a7cedad3e46e8b047">
                                <h5>FANGS OF FATE</h5>
                            </a>
                            <p>Альбом • 2025</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a3.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank"
                                href="https://music.yandex.ru/album/35631607?utm_source=web&utm_medium=copy_link">
                                <h5>Confession</h5>
                            </a>
                            <p>Сингл • 2025</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a4.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank"
                                href="https://soundcloud.com/effort-167085663/sets/vision?si=6e4853c99d494611b014bcc399c3d86b&utm_source=clipboard&utm_medium=text&utm_campaign=social_sharing">
                                <h5>Vision</h5>
                            </a>
                            <p>EP • 2025</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a5.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank"
                                href="https://soundcloud.com/effort-167085663/paranormal-syndrome?si=5cd648a3802e4d8faadcf39e811dbbfc&utm_source=clipboard&utm_medium=text&utm_campaign=social_sharing">
                                <h5>PARANORMAL SYNDROME</h5>
                            </a>
                            <p>Сингл • 2025</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a6.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank" href="https://vk.com/wall-201321927_182">
                                <h5>Последствия</h5>
                            </a>
                            <p>Сингл • 2024</p>
                        </div>
                    </div>

                    <!-- Single Album -->
                    <div class="single-album">
                        <img src="/img/bg-img/a7.jpg" alt="">
                        <div class="album-info">
                            <a target="_blank" href="https://vk.com/wall-201321927_173">
                                <h5>One Million Ways To Wanna Me Die</h5>
                            </a>
                            <p>Сингл • 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Latest Albums Area End ##### -->

<!-- ##### Buy Now Area Start ##### -->
<section class="oneMusic-buy-now-area has-fluid bg-gray section-padding-100">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <p>Наши фирменные товары</p>
                    <h1>Скоро в продаже...</h1>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Buy Now Area End ##### -->

<!-- ##### Featured Artist Area Start ##### -->
<section class="featured-artist-area section-padding-100 bg-img bg-overlay bg-fixed"
    style="background-image: url(/img/bg-img/bg-4.jpg);">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="featured-artist-thumb">
                    <img src="/img/bg-img/fa.jpg" alt="">
                </div>
            </div>
            <div class="col-12 col-md-7 col-lg-8">
                <div class="featured-artist-content">
                    <!-- Section Heading -->
                    <div class="section-heading white text-left mb-30">
                        <p>Релизы</p>
                        <h2>Недавний релиз</h2>
                    </div>
                    <p>Биты качают - слова будто заклинания. Атмосфера на грани сна и безумия, где флекс - это не
                        просто стиль, а состояние. Каждый звук бьёт в сердце, автотюн плавает в пространстве, а
                        энергия - чистый MACINTOCH MODE. Этот альбом - для тех, кто живёт ночью и не ищет смысла, он
                        сам им становится.</p>
                    <div class="song-play-area">
                        <div class="song-name">
                            <p><b>STEP FOR FAME - FULL ALBUM (2025)</b></p>
                            <p>effort, SeekerJustice</p>
                        </div>
                        <div class="track-controls">
                            <button class="track-play" data-id="8" data-src="audio/step-for-fame/MIXXX TAPE. FULL ALBUM. STEP FOR FAME.mp3"
                                data-title="STEP FOR FAME - FULL ALBUM (2025)" data-artist="effort, SeekerJustice"
                                data-cover="/img/bg-img/fa.jpg">
                                <i class="fa fa-play"></i>
                            </button>
                            <div class="mini-progress">
                                <span class="mini-current">0:00</span>
                                <input type="range" class="mini-bar" value="0" min="0" max="100">
                                <span class="mini-duration">0:00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Featured Artist Area End ##### -->

<!-- ##### Miscellaneous Area Start ##### -->
<section class="miscellaneous-area section-padding-100-0">
    <div class="container">
        <div class="row">
            <!-- ***** Weeks Top ***** -->
            <div class="col-12 col-lg-4">
                <div class="weeks-top-area mb-100">
                    <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                        <p>Новинки</p>
                        <h2>Топ этой недели</h2>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="100ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt1.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>YACHTS</h6>
                            <p>SeekerJustice</p>
                        </div>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="150ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt1.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>I Want You To Say</h6>
                            <p>effort, SeekerJustice</p>
                        </div>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="200ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt1.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>SLIDING!</h6>
                            <p>SeekerJustice</p>
                        </div>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="250ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt2.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>My Relation</h6>
                            <p>effort</p>
                        </div>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="300ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt2.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>Бумер</h6>
                            <p>effort, SeekerJustice, gelis</p>
                        </div>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="350ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/wt3.jpg" alt="">
                        </div>
                        <div class="content-">
                            <h6>HighLight</h6>
                            <p>effort, WHATarU?, Gream</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ***** New Hits Songs ***** -->
            <div class="col-12 col-lg-4">
                <div class="new-hits-area mb-100">
                    <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                        <p>Новинки</p>
                        <h2>Новые хиты</h2>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="100ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Catch Up</h6>
                                <p>SeekerJustice</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="1" data-src="/audio/step-for-fame/5-SeekerJustice - Catch Up.mp3" data-title="Catch Up"
                            data-artist="SeekerJustice" data-cover="/img/bg-img/wt1.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="150ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>EMPIRE</h6>
                                <p>SeekerJustice</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="2" data-src="/audio/step-for-fame/6-SeekerJustice - Empire.mp3" data-title="EMPIRE"
                            data-artist="SeekerJustice" data-cover="/img/bg-img/wt1.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="200ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt2.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Слова</h6>
                                <p>effort</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="3" data-src="/audio/step-for-fame/14-effort-Slova.mp3" data-title="Слова"
                            data-artist="effort" data-cover="/img/bg-img/wt2.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="250ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Good Time</h6>
                                <p>SeekerJustice</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="4" data-src="/audio/step-for-fame/21-SeekerJustice - Good Time.mp3" data-title="Good Time"
                            data-artist="SeekerJustice" data-cover="/img/bg-img/wt1.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="300ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>STRUCTURE 109</h6>
                                <p>effort</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="5" data-src="/audio/step-for-fame/18-effort - SOSTAV.mp3" data-title="STRUCTURE 109"
                            data-artist="effort" data-cover="/img/bg-img/wt1.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>

                    <!-- Single Top Item -->
                    <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp"
                        data-wow-delay="350ms">
                        <div class="first-part d-flex align-items-center">
                            <div class="thumbnail">
                                <img src="/img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>LONDON</h6>
                                <p>effort, SeekerJustice</p>
                            </div>
                        </div>
                        <button class="track-play" data-id="6" data-src="/audio/step-for-fame/20-London effort & SJ.mp3" data-title="LONDON"
                            data-artist="effort, SeekerJustice" data-cover="/img/bg-img/wt1.jpg">
                            <i class="fa fa-play"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ***** Popular Artists ***** -->
            <div class="col-12 col-lg-4">
                <div class="popular-artists-area mb-100">
                    <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                        <p>Топ артисты</p>
                        <h2>Популярные артисты</h2>
                    </div>

                    <!-- Single Artist -->
                    <div class="single-artists d-flex align-items-center wow fadeInUp" target="_blank"
                        data-link="https://vk.com/artist/effort" data-wow-delay="100ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/pa1.jpg" alt="">
                        </div>
                        <div class="content-">
                            <p>effort</p>
                        </div>
                    </div>

                    <!-- Single Artist -->
                    <div class="single-artists d-flex align-items-center wow fadeInUp" target="_blank"
                        data-link="https://vk.com/artist/seekerjustice" data-wow-delay="150ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/pa2.jpg" alt="">
                        </div>
                        <div class="content-">
                            <p>SeekerJustice</p>
                        </div>
                    </div>

                    <!-- Single Artist -->
                    <div class="single-artists d-flex align-items-center wow fadeInUp" target="_blank"
                        data-link="https://vk.com/artist/whataru_" data-wow-delay="200ms">
                        <div class="thumbnail">
                            <img src="/img/bg-img/pa3.jpg" alt="">
                        </div>
                        <div class="content-">
                            <p>WHATarU?</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ##### Miscellaneous Area End ##### -->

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
                    <form id="contactForm" action="send_mail.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="100ms">
                                    <input type="text" class="form-control" name="name" placeholder="Ваше Имя" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="200ms">
                                    <input type="email" class="form-control" name="email" placeholder="E-mail" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="300ms">
                                    <input type="text" class="form-control" name="subject" placeholder="Тема вопроса"
                                        required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group wow fadeInUp" data-wow-delay="400ms">
                                    <textarea name="message" class="form-control" cols="30" rows="10"
                                        placeholder="Сообщение" required></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center wow fadeInUp" data-wow-delay="500ms">
                                <button class="btn oneMusic-btn mt-30" type="submit">Отправить <i
                                        class="fa fa-angle-double-right"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Alert Box для уведомлений ======= -->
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

    // === ПОЛНОСТЬЮ ПЕРЕОПРЕДЕЛЯЕМ alert() ===
    window.alert = function (message) {
        // Теперь обычный alert всегда покажет красивый снизу
    };
</script>