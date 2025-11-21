<?php
include __DIR__ . '/../includes/header.php';
?>

<!-- ##### Breadcumb Area Start ##### -->
<section class="breadcumb-area bg-img bg-overlay" style="background-image: url(/img/bg-img/breadcumb3.jpg);">
    <div class="bradcumbContent">
        <p>Что нового?</p>
        <h2>События</h2>
    </div>
</section>
<!-- ##### Breadcumb Area End ##### -->

<!-- ##### Events Area Start ##### -->
<section class="events-area section-padding-100">
    <div class="container">

        <!-- ===== ФИЛЬТРЫ ===== -->
        <div class="filters-group">
            <p class="filters-title">Тип события:</p>

            <div class="filter-buttons" id="typeFilters">
                <div class="filter-btn active" data-type="all">Все</div>
                <div class="filter-btn" data-type="concert">Концерты</div>
                <div class="filter-btn" data-type="online">Онлайн</div>
                <div class="filter-btn" data-type="inner">Внутренние</div>
            </div>

            <p class="filters-title">Время:</p>

            <div class="filter-buttons" id="timeFilters">
                <div class="filter-btn active" data-time="all">Все</div>
                <div class="filter-btn" data-time="future">Будущие</div>
                <div class="filter-btn" data-time="past">Прошедшие</div>
            </div>
        </div>

        <div class="row" id="eventsContainer"></div>

        <div class="row">
            <div class="col-12 text-center">
                <p id="eventsLoading" style="opacity:.6;">Загрузка событий…</p>
                <p id="eventsEmpty" style="display:none; opacity:.6;">Событий нет.</p>
            </div>
        </div>

    </div>
</section>
<!-- ##### Events Area End ##### -->

<!-- ##### Newsletter & Testimonials Area Start ##### -->
<section class="newsletter-testimonials-area">
    <div class="container">
        <div class="row">

            <!-- Newsletter Area -->
            <div class="col-12 col-lg-6">
                <div class="newsletter-area mb-100">
                    <div class="section-heading text-left mb-50">
                        <p>Уведомление</p>
                        <h2>Подпишитесь на рассылку</h2>
                    </div>
                    <div class="newsletter-form">
                        <form action="#">
                            <input type="search" name="search" id="newsletterSearch" placeholder="E-mail">
                            <button type="submit" class="btn oneMusic-btn">
                                Подписаться <i class="fa fa-angle-double-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Testimonials Area -->
            <div class="col-12 col-lg-6">
                <div class="testimonials-area mb-100 bg-img bg-overlay"
                    style="background-image: url(/img/bg-img/bg-3.jpg);">
                    <div class="section-heading white text-left mb-50">
                        <p>Отзывы посетителей</p>
                        <h2>Рекомендации</h2>
                    </div>
                    <div class="testimonials-slide owl-carousel">
                        <div class="single-slide">
                            <p>Были на концерте в Сове, всё супер. Взяли пивную тарелку и пиццу, всё было быстро и
                                вкусно! Выступающим ребятам отдельный респект!</p>
                            <div class="testimonial-info d-flex align-items-center">
                                <div class="testimonial-thumb">
                                    <img src="/img/bg-img/t1.jpg" alt="">
                                </div>
                                <p>София Богданова, Посетитель</p>
                            </div>
                        </div>

                        <div class="single-slide">
                            <p>Был на тусовке "31" FAMILY PARTY, по меркам Оскола клуб шикарный, но танцпол слегка
                                маловат, цены в баре приемлемые.</p>
                            <div class="testimonial-info d-flex align-items-center">
                                <div class="testimonial-thumb">
                                    <img src="/img/bg-img/t2.jpg" alt="">
                                </div>
                                <p>Admin Root, Посетитель</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ##### Newsletter & Testimonials Area End ##### -->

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
                <div class="contact-form-area">
                    <form action="#" method="post">
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="100ms">
                                    <input type="text" class="form-control" placeholder="Ваше Имя">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="200ms">
                                    <input type="email" class="form-control" placeholder="E-mail">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group wow fadeInUp" data-wow-delay="300ms">
                                    <input type="text" class="form-control" placeholder="Предложение">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group wow fadeInUp" data-wow-delay="400ms">
                                    <textarea class="form-control" cols="30" rows="10"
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

<?php
include __DIR__ . '/../includes/footer.php';
?>