<!-- ======= Product Modal (Dynamic) ======= -->
<div id="productModal" class="product-modal">
    <div class="modal-content large">
        <span class="close-modal">&times;</span>
        <div class="modal-body">
            <div class="modal-left">
                <div class="main-image-wrapper">
                    <button class="slide-btn prev"><i class="fa fa-chevron-left"></i></button>
                    <img id="modalImg" src="" alt="Товар">
                    <button class="slide-btn next"><i class="fa fa-chevron-right"></i></button>
                </div>
                <div class="thumb-gallery" id="thumbGallery"></div>
            </div>

            <div class="modal-right">
                <h3 id="modalTitle">Название товара</h3>
                <p id="modalPrice">Цена: 0₽</p>

                <!-- Количество на складе -->
                <p id="modalQuantity" class="product-quantity-info"></p>

                <div class="size-select">
                    <p>Размер:</p>
                    <div class="sizes">
                        <button>S</button>
                        <button>M</button>
                        <button>L</button>
                        <button>XL</button>
                        <button>XXL</button>
                    </div>
                </div>

                <p id="modalDesc">Описание товара</p>

                <div class="quantity-area">
                    <p>Количество:</p>
                    <div class="quantity-control">
                        <button id="minusBtn">−</button>
                        <span id="quantityValue">1</span>
                        <button id="plusBtn">+</button>
                    </div>
                </div>

                <div class="modal-actions">
                    <button id="buyButton" class="btn oneMusic-btn">Купить</button>
                    <button id="cartButton" class="cart-btn"><i class="fa fa-shopping-cart"></i></button>
                </div>

                <p id="modalStock" class="stock-status"></p>

                <div class="info-links">
                    <p class="info-toggle" id="deliveryToggle">Информация о сроках доставки</p>
                    <div id="deliveryInfo" class="info-text" style="display: none;">
                        <p>Доставка осуществляется в течение 7 рабочих дней после оплаты заказа.</p>
                    </div>

                    <p class="info-toggle" id="sizeGuideToggle">Размерная сетка</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======= Size Guide Modal ======= -->
<div id="sizeGuideModal" class="product-modal">
    <div class="modal-content small">
        <span class="close-modal">&times;</span>
        <div class="size-guide-img">
            <img src="img/bg-img/size-guide.jpg" alt="Размерная сетка" id="sizeGuideImg">
        </div>
        <table class="size-table">
            <tr>
                <th>Размер</th>
                <th>Грудь (см)</th>
                <th>Длина (см)</th>
            </tr>
            <tr>
                <td>S</td>
                <td>90–94</td>
                <td>66</td>
            </tr>
            <tr>
                <td>M</td>
                <td>95–100</td>
                <td>68</td>
            </tr>
            <tr>
                <td>L</td>
                <td>101–106</td>
                <td>70</td>
            </tr>
            <tr>
                <td>XL</td>
                <td>107–112</td>
                <td>72</td>
            </tr>
            <tr>
                <td>XXL</td>
                <td>113–118</td>
                <td>74</td>
            </tr>
        </table>
    </div>
</div>

<!-- ======= Zoom Modal ======= -->
<div id="zoomModal" class="product-modal">
    <div class="modal-content zoom">
        <span class="close-modal">&times;</span>
        <img id="zoomedImg" src="" alt="Увеличенное изображение">
    </div>
</div>