<!DOCTYPE html>
<html lang="vi">
<head>
<style>
:root {
  /* Màu sắc chủ đề Steam */
  --dark: #311b05;
  --darker: #46280a;
  --blue: #1b2838;
  --light-blue: #66c0f4;
  --highlight: #66c0f4;
  --green: #5c7e10;
  --gray: #acb2b8;
  --light-gray: #311b05;
  --border: #f6e7d8;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Motiva Sans", sans-serif;
}

body {
  background: var(--darker);
  color: var(--light-gray);
  line-height: 1.5;
}

.page-wrapper {
  /* Nền chính của trang */
  background: #eccdaa;
  min-height: 100vh;
  padding: 20px 0;
}

.container {
  /* Khung chứa nội dung chính */
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}

/* ================== HEADER ================== */
.header {
  background: var(--dark);
  border-bottom: 1px solid var(--border);
  padding: 15px 0;
  margin-bottom: 20px;
}

.header-content {
  /* Flex để căn logo và phần còn lại */
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 40px;
  overflow: visible;
  position: relative;
}

.logo {
  /* Logo to hơn phần header nhưng không kéo header to theo */
  height: 60px;
  width: auto;
  position: relative;
  top: 5px;
}

/* ================== LINK QUAY VỀ ================== */
.back-link {
  color: var(--light-blue);
  text-decoration: none;
  font-size: 14px;
  margin-bottom: 20px;
  display: inline-block;
  transition: color 0.2s;
}

.back-link:hover {
  color: #f1b98a;
}

/* ================== TIÊU ĐỀ ================== */
h2 {
  color: #5a3e36;
  font-size: 26px;
  font-weight: 300;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--border);
  padding-bottom: 10px;
}

/* ================== PHẦN GIỎ HÀNG ================== */
.cart-section {
  background: #f5dec5;
  border-radius: 3px;
  border: 1px solid var(--border);
  overflow: hidden;
  margin-bottom: 20px;
}

.cart-header {
  /* Tiêu đề của mục giỏ hàng */
  background: #d8a47f;
  padding: 12px 20px;
  font-size: 16px;
  color: #fff;
  font-weight: 500;
}

#cart-items {
  list-style: none;
}

#cart-items li {
  /* Một dòng trong danh sách giỏ hàng */
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 20px;
  min-height: 75px;
  border-bottom: 1px solid var(--border);
  transition: background-color 0.2s;
}

#cart-items li:hover {
  background-color: #f5dec5;
}

#cart-items li:last-child {
  border-bottom: none;
}

.game-info {
  /* Cột thông tin game (ảnh + tên) */
  display: flex;
  align-items: center;
  gap: 15px;
  flex: 1;
}

.game-img {
  width: 120px;
  height: 45px;
  background-color: var(--blue);
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 2px;
  overflow: hidden;
  border: 1px solid var(--border);
  flex-shrink: 0;
}

.game-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.2s;
}

.game-img:hover img {
  transform: scale(1.05);
}

.game-img i {
  font-size: 16px;
  color: var(--gray);
}

.game-title {
  color: #fff;
  font-weight: 400;
  flex: 1;
}

.game-price {
  /* Giá tiền từng game */
  color: var(--gray);
  font-size: 14px;
  min-width: 100px;
  text-align: right;
  margin-right: 15px;
}

.remove-btn {
  /* Nút xóa sản phẩm */
  background: none;
  border: none;
  color: var(--gray);
  cursor: pointer;
  font-size: 14px;
  padding: 8px 12px;
  border-radius: 2px;
  flex-shrink: 0;
  transition: color 0.2s;
}

.remove-btn:hover {
  color: var(--light-blue);
  background-color: rgba(102, 192, 244, 0.1);
}

/* ================== TỔNG KẾT GIỎ HÀNG ================== */
.cart-summary {
  background: #f5dec5;
  border: 1px solid var(--border);
  border-radius: 3px;
  padding: 20px;
  margin-top: 30px;
}

#empty-msg {
  /* Hiện khi giỏ hàng rỗng */
  padding: 40px 20px;
  text-align: center;
  font-size: 18px;
  color: #f8f1e4;
}

#total-price {
  /* Dòng tổng tiền */
  text-align: right;
  font-size: 16px;
  color: #fff;
  padding: 15px 0;
  margin-top: 10px;
  border-top: 1px solid var(--border);
}

.btn-container {
  /* Vùng chứa nút thanh toán */
  display: flex;
  justify-content: flex-end;
  margin-top: 15px;
}

#confirm-btn {
  /* Nút xác nhận thanh toán */
  background: linear-gradient(to right, #75b022, #588a1b);
  color: #fff;
  border: none;
  border-radius: 2px;
  padding: 10px 20px;
  font-size: 16px;
  cursor: pointer;
  min-width: 200px;
  transition: background 0.2s;
}

#confirm-btn:hover {
  background: linear-gradient(to right, #8ed629, #6baa1f);
}

.cart-info {
  /* Ghi chú thời gian giữ giỏ hàng */
  color: var(--gray);
  font-size: 14px;
  margin-top: 10px;
  line-height: 1.6;
}

</style>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Giỏ hàng </title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

</head>
<body>
  <!-- Header chứa logo -->
  <div class="header">
    <div class="header-content">
      <a href="index.html">
      </a>
    </div>
  </div>

  <div class="page-wrapper">
    <div class="container">
      <!-- Link quay về trang cửa hàng -->
      <a href="trangchu.php" class="back-link"><i class="fas fa-arrow-left"></i> Quay về cửa hàng</a>
      <h2><img src="https://upload.wikimedia.org/wikipedia/vi/6/65/Logo_HUBT.jpg?20200725031949" alt="COSU Logo" class="logo"> Giỏ hàng của bạn</h2>


      <!-- Phần hiển thị giỏ hàng -->
      <div class="cart-section">
        <div class="cart-header">
          <i class="fas fa-shopping-cart"></i> Sản phẩm trong giỏ hàng
        </div>
        <ul id="cart-items"></ul>

        <!-- Thông báo giỏ hàng trống -->
        <p id="empty-msg" style="display:none;">
          <i class="fas fa-shopping-cart fa-2x" style="margin-bottom: 15px; opacity: 0.7;"></i><br>
          Giỏ hàng của bạn đang trống.
        </p>
      </div>

      <!-- Tổng tiền và nút thanh toán -->
      <div class="cart-summary">
        <p id="total-price">Tổng tiền: 0 ₫</p>
        <div class="btn-container">
    <form 
		  action="tt.php" method="post">
		      <button id="confirm-btn">THANH TOÁN</button></a>
			  </form>
        </div>
        <p class="cart-info">
          <i class="fas fa-info-circle"></i> Giỏ hàng sẽ được lưu trong vòng 60 phút. Sau thời gian này, các mặt hàng sẽ được xóa khỏi giỏ.
        </p>
      </div>
    </div>
  </div>

  <script>
    // Lấy phần tử DOM
    const cartItemsList = document.getElementById('cart-items');
    const totalPriceEl = document.getElementById('total-price');
    const emptyMsg = document.getElementById('empty-msg');
    const confirmBtn = document.getElementById('confirm-btn');
    const cartInfo = document.querySelector('.cart-info');

    // Lấy dữ liệu giỏ hàng từ localStorage
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const savedTime = localStorage.getItem('cartSavedTime');

    // Định dạng giá tiền
    function formatPrice(price) {
      return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' ₫';
    }

    // Kiểm tra hết hạn giỏ hàng
    function checkCartTimeout() {
      if (!savedTime) return;
      const now = Date.now();
      const timeout = 6 * 1000;
      if (now - parseInt(savedTime) > timeout) {
        localStorage.removeItem('cart');
        localStorage.removeItem('cartSavedTime');
        cart = [];
      }
    }

    // Cập nhật thời gian lưu giỏ
    function saveCartTime() {
      localStorage.setItem('cartSavedTime', Date.now());
    }

    // Hiển thị giỏ hàng
    function renderCart() {
      cartItemsList.innerHTML = '';

      if (cart.length === 0) {
        emptyMsg.style.display = 'block';
        totalPriceEl.style.display = 'none';
        confirmBtn.style.display = 'none';
        cartInfo.style.display = 'none';
        return;
      }

      emptyMsg.style.display = 'none';
      totalPriceEl.style.display = 'block';
      confirmBtn.style.display = 'block';
      cartInfo.style.display = 'block';

      let total = 0;

      cart.forEach((game, index) => {
        const li = document.createElement('li');
        const gameInfo = document.createElement('div');
        gameInfo.className = 'game-info';

        const gameImg = document.createElement('div');
        gameImg.className = 'game-img';

        // Thêm ảnh sản phẩm nếu có
        if (game.image) {
          const img = document.createElement('img');
          img.src = game.image;
          img.alt = game.title;
          img.style.width = '100%';
          img.style.height = '100%';
          img.style.objectFit = 'cover';
          img.onerror = function () {
            this.style.display = 'none';
            gameImg.innerHTML = '<i class="fas fa-gamepad"></i>';
          };
          gameImg.appendChild(img);
        } else {
          gameImg.innerHTML = '<i class="fas fa-gamepad"></i>';
        }

        const gameTitle = document.createElement('div');
        gameTitle.className = 'game-title';
        gameTitle.textContent = game.title;

        gameInfo.appendChild(gameImg);
        gameInfo.appendChild(gameTitle);

        const gamePrice = document.createElement('div');
        gamePrice.className = 'game-price';
        gamePrice.textContent = game.price;

        // Nút xóa sản phẩm
        const removeBtn = document.createElement('button');
        removeBtn.className = 'remove-btn';
        removeBtn.innerHTML = '<i class="fas fa-times"></i> Xóa';
        removeBtn.addEventListener('click', () => {
          cart.splice(index, 1);
          localStorage.setItem('cart', JSON.stringify(cart));
          saveCartTime();
          renderCart();
        });

        li.appendChild(gameInfo);
        li.appendChild(gamePrice);
        li.appendChild(removeBtn);
        cartItemsList.appendChild(li);

        total += parseInt(game.price.replace(/[^\d]/g, '')) || 0;
      });

      totalPriceEl.textContent = 'Tổng tiền: ' + formatPrice(total);
    }

    // Xử lý khi bấm nút thanh toán
    confirmBtn.addEventListener('click', () => {
      if (cart.length === 0) return alert('Giỏ hàng đang trống!');

      const cartData = JSON.stringify(cart);
      const totalPrice = cart.reduce((sum, item) => sum + parseInt(item.price.replace(/[^\d]/g, '')), 0);

      fetch('confirm_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `cart=${encodeURIComponent(cartData)}&total_price=${totalPrice}`
      })
        .then(response => response.text())
        .then(data => {
          if (data.includes("Đặt hàng thành công")) {
            cart = [];
            localStorage.removeItem('cart');
            localStorage.removeItem('cartSavedTime');
            renderCart();
            window.location.href = `thank-you.html?total=${totalPrice}`;
          }
        })
        .catch(error => alert('Lỗi: ' + error));
    });

    // Khởi tạo
    checkCartTimeout();
    renderCart();
    saveCartTime();
  </script>
</body>
</html>
