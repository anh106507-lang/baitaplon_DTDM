<?php
require_once 'config.php';

// Xử lý lưu lịch hẹn vào Database khi người dùng gửi form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_submit'])) {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['msg'] = "Vui lòng đăng nhập để đặt lịch hẹn!";
        header("Location: index.php");
        exit;
    }

    $uid     = $_SESSION['user_id'];
    $name    = trim($_POST['cust_name']);
    $phone   = trim($_POST['cust_phone']);
    $service = trim($_POST['cust_service']);
    $date    = $_POST['cust_date'];
    $time    = $_POST['cust_time'];

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, customer_name, phone, service_name, booking_date, booking_time) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $uid, $name, $phone, $service, $date, $time);
    $stmt->execute();

    $_SESSION['msg'] = "Đặt lịch hẹn thành công và đã lưu vào hệ thống!";
    header("Location: index.php#bookings");
    exit;
}

// Xử lý hủy lịch hẹn (chỉ xóa được lịch của chính user đó)
if (isset($_GET['cancel_id']) && isset($_SESSION['user_id'])) {
    $cid = intval($_GET['cancel_id']);
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cid, $uid);
    $stmt->execute();
    header("Location: index.php#bookings");
    exit;
}

// Lấy danh sách lịch hẹn RIÊNG của khách hàng đang đăng nhập
$my_bookings = [];
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $my_bookings[] = $row;
    }
}

$flash_msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honey Nail & Spa - Premium Salon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">👑</div>
            <div class="logo-text">HONEY NAIL</div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-item active" onclick="switchPage('services-page', this)">
                <i class="fa-solid fa-gem"></i>
                <span>Dịch Vụ & Spa</span>
            </div>
            <div class="menu-item" onclick="switchPage('contact-page', this)">
                <i class="fa-regular fa-calendar-check"></i>
                <span>Đặt Lịch & Liên Hệ</span>
            </div>
            <div class="menu-item" onclick="switchPage('cart-page', this)">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Giỏ Hàng Dịch Vụ</span>
                <span class="badge" id="cart-count">0</span>
            </div>
            <div class="menu-item" onclick="switchPage('my-bookings-page', this)">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Lịch Hẹn Đã Đặt</span>
            </div>
            <div class="menu-item" onclick="switchPage('auth-page', this)">
                <i class="fa-solid fa-user-lock"></i>
                <span><?php echo isset($_SESSION['user_id']) ? 'Tài Khoản' : 'Đăng Nhập / ĐK'; ?></span>
            </div>
        </nav>

        <div class="sidebar-footer">
            <p><i class="fa-solid fa-phone"></i> 0988 123 456</p>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Tìm kiếm dịch vụ..." oninput="filterServices()">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="user-profile" onclick="switchPage('auth-page', document.querySelectorAll('.menu-item')[4])" style="cursor:pointer;">
                <i class="fa-solid fa-user-circle"></i>
                <span><?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Đăng nhập'; ?></span>
            </div>
        </header>

        <?php if ($flash_msg): ?>
            <div style="margin: 15px 30px 0; padding: 12px 18px; background: #1f2d1f; border: 1px solid #10b981; color: #a7f3d0; border-radius: 6px;">
                <?php echo htmlspecialchars($flash_msg); ?>
            </div>
        <?php endif; ?>

        <!-- TRANG 1: DỊCH VỤ -->
        <section id="services-page" class="page-content active">
            <div class="hero-section">
                <h1 class="main-title">NAIL, MI & SPA CARE</h1>
                <p class="subtitle">Trải nghiệm các dịch vụ chăm sóc sắc đẹp trong không gian chuẩn Salon Châu Âu</p>
            </div>
            <div class="services-grid-3">
                <div class="service-item" data-name="manicure chăm sóc móng tay" onclick="addToCart('MANICURE - Chăm sóc móng tay', 150000)">
                    <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?q=80&w=600&auto=format&fit=crop" alt="Manicure">
                    <div class="service-price">150.000đ</div>
                    <div class="service-label">MANICURE</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
                <div class="service-item" data-name="pedicure chăm sóc móng chân" onclick="addToCart('PEDICURE - Chăm sóc móng chân', 180000)">
                    <img src="https://images.unsplash.com/photo-1519014816548-bf5fe059798b?q=80&w=600&auto=format&fit=crop" alt="Pedicure">
                    <div class="service-price">180.000đ</div>
                    <div class="service-label">PEDICURE</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
                <div class="service-item" data-name="gel polish sơn gel cao cấp" onclick="addToCart('GEL POLISH - Sơn Gel cao cấp', 250000)">
                    <img src="https://images.unsplash.com/photo-1632345031435-8727f6897d53?q=80&w=600&auto=format&fit=crop" alt="Gel Polish">
                    <div class="service-price">250.000đ</div>
                    <div class="service-label">GEL POLISH</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
                <div class="service-item" data-name="nối mi volume châu âu" onclick="addToCart('NỐI MI VOLUME - Mi dày tự nhiên', 350000)">
                    <img src="https://images.unsplash.com/photo-1583001931096-959e9a1a6223?q=80&w=600&auto=format&fit=crop" alt="Nối mi Volume">
                    <div class="service-price">350.000đ</div>
                    <div class="service-label">NỐI MI VOLUME</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
                <div class="service-item" data-name="uốn mi collagen dưỡng mi" onclick="addToCart('UỐN MI COLLAGEN - Cong tự nhiên', 200000)">
                    <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?q=80&w=600&auto=format&fit=crop" alt="Uốn mi Collagen">
                    <div class="service-price">200.000đ</div>
                    <div class="service-label">UỐN MI COLLAGEN</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
                <div class="service-item" data-name="combo 4 in 1 trọn gói" onclick="addToCart('COMBO 4 IN 1 - Trọn gói chăm sóc', 550000)">
                    <img src="https://images.unsplash.com/photo-1560750588-73207b1ef5b8?q=80&w=600&auto=format&fit=crop" alt="Combo 4 in 1">
                    <div class="service-price">550.000đ</div>
                    <div class="service-label">COMBO 4 IN 1</div>
                    <div class="add-hover-btn">+ Lưu giỏ hàng</div>
                </div>
            </div>
        </section>

        <!-- TRANG 2: ĐẶT LỊCH -->
        <section id="contact-page" class="page-content">
            <div class="page-header">
                <h2>Đặt Lịch Hẹn & Thông Tin Liên Hệ</h2>
                <p>Lịch hẹn được lưu trực tiếp lên hệ thống cơ sở dữ liệu đám mây</p>
            </div>
            <div class="contact-grid">
                <div class="booking-card">
                    <h3><i class="fa-regular fa-calendar-plus"></i> Đăng Ký Lịch Hẹn</h3>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <p style="color:#aaa; margin-bottom:15px;">Bạn cần đăng nhập để đặt lịch và quản lý lịch hẹn riêng.</p>
                        <button class="btn-submit" onclick="switchPage('auth-page', document.querySelectorAll('.menu-item')[4])">ĐI TỚI ĐĂNG NHẬP</button>
                    <?php else: ?>
                        <form method="POST" action="index.php">
                            <div class="form-group">
                                <label>Họ và Tên</label>
                                <input type="text" name="cust_name" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Số Điện Thoại</label>
                                <input type="tel" name="cust_phone" placeholder="0901234567" required>
                            </div>
                            <div class="form-group">
                                <label>Chọn Dịch Vụ</label>
                                <select name="cust_service" id="cust-service" required>
                                    <option value="MANICURE - Chăm sóc móng tay">MANICURE - Chăm sóc móng tay (150.000đ)</option>
                                    <option value="PEDICURE - Chăm sóc móng chân">PEDICURE - Chăm sóc móng chân (180.000đ)</option>
                                    <option value="GEL POLISH - Sơn Gel cao cấp">GEL POLISH - Sơn Gel cao cấp (250.000đ)</option>
                                    <option value="NỐI MI VOLUME - Mi dày tự nhiên">NỐI MI VOLUME - Mi dày tự nhiên (350.000đ)</option>
                                    <option value="UỐN MI COLLAGEN - Cong tự nhiên">UỐN MI COLLAGEN - Cong tự nhiên (200.000đ)</option>
                                    <option value="COMBO 4 IN 1 - Trọn gói chăm sóc">COMBO 4 IN 1 - Trọn gói chăm sóc (550.000đ)</option>
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="form-group" style="flex:1;"><label>Ngày Đặt</label><input type="date" name="cust_date" required></div>
                                <div class="form-group" style="flex:1;"><label>Giờ Đặt</label><input type="time" name="cust_time" required></div>
                            </div>
                            <button type="submit" name="book_submit" class="btn-submit">XÁC NHẬN ĐẶT LỊCH</button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="info-card">
                    <h3><i class="fa-solid fa-location-dot"></i> Honey Nail & Spa Salon</h3>
                    <div class="info-item"><i class="fa-solid fa-map-pin"></i><p><strong>Địa chỉ:</strong> 123 Đường Lớn, Quận 1, TPHCM</p></div>
                    <div class="info-item"><i class="fa-solid fa-phone"></i><p><strong>Hotline:</strong> 0988 123 456</p></div>
                    <div class="info-item"><i class="fa-solid fa-clock"></i><p><strong>Giờ mở cửa:</strong> 09:00 - 20:30 (Hàng ngày)</p></div>
                    <div class="info-item"><i class="fa-solid fa-envelope"></i><p><strong>Email:</strong> booking@honeynailspa.vn</p></div>
                </div>
            </div>
        </section>

        <!-- TRANG 3: GIỎ HÀNG -->
        <section id="cart-page" class="page-content">
            <div class="page-header"><h2>Giỏ Hàng Dịch Vụ Của Bạn</h2></div>
            <div class="card-box" id="cart-list-container">
                <p style="color:#a0a0a0; text-align:center;">Giỏ hàng hiện tại đang trống.</p>
            </div>
        </section>

        <!-- TRANG 4: LỊCH HẸN ĐÃ ĐẶT (LẤY TỪ MYSQL) -->
        <section id="my-bookings-page" class="page-content">
            <div class="page-header"><h2>Danh Sách Lịch Hẹn Đã Đặt (Của Riêng Bạn)</h2></div>
            <div class="card-box" style="overflow-x:auto;">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p style="color:#aaa; text-align:center;">Vui lòng đăng nhập để xem lịch hẹn riêng của bạn.</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr><th>Khách Hàng</th><th>SĐT</th><th>Dịch Vụ</th><th>Thời Gian</th><th>Trạng Thái</th><th>Thao Tác</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($my_bookings)): ?>
                                <tr><td colspan="6" style="text-align:center; color:#888;">Chưa có lịch hẹn nào.</td></tr>
                            <?php else: foreach ($my_bookings as $b): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($b['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($b['service_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['booking_time'] . ' - ' . $b['booking_date']); ?></td>
                                    <td><span style="color:#10b981; font-weight:bold;"><?php echo htmlspecialchars($b['status']); ?></span></td>
                                    <td><a class="btn-remove" href="index.php?cancel_id=<?php echo $b['id']; ?>" onclick="return confirm('Hủy lịch hẹn này?')"><i class="fa-solid fa-xmark"></i></a></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>

        <!-- TRANG 5: ĐĂNG NHẬP / ĐĂNG KÝ -->
        <section id="auth-page" class="page-content">
            <div class="page-header"><h2>Tài Khoản Khách Hàng</h2></div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="card-box">
                    <p style="margin-bottom:15px;">Xin chào, <strong style="color:#d4af37;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! Dữ liệu lịch hẹn của bạn được tách biệt hoàn toàn với khách hàng khác.</p>
                    <a href="auth.php?action=logout" class="btn-danger" style="text-decoration:none; display:inline-block;">Đăng Xuất</a>
                </div>
            <?php else: ?>
                <div class="contact-grid">
                    <div class="booking-card">
                        <h3>Đăng Nhập</h3>
                        <form method="POST" action="auth.php">
                            <input type="hidden" name="action" value="login">
                            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                            <div class="form-group"><label>Mật khẩu</label><input type="password" name="password" required></div>
                            <button type="submit" class="btn-submit">ĐĂNG NHẬP</button>
                        </form>
                    </div>
                    <div class="booking-card">
                        <h3>Đăng Ký Tài Khoản Mới</h3>
                        <form method="POST" action="auth.php">
                            <input type="hidden" name="action" value="register">
                            <div class="form-group"><label>Họ và Tên</label><input type="text" name="full_name" required></div>
                            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
                            <div class="form-group"><label>Số điện thoại</label><input type="tel" name="phone" required></div>
                            <div class="form-group"><label>Mật khẩu</label><input type="password" name="password" required></div>
                            <button type="submit" class="btn-submit">ĐĂNG KÝ</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        let cartItems = JSON.parse(localStorage.getItem('honey_cart')) || [];
        window.onload = function() {
            renderCart();
            if (window.location.hash === '#bookings') {
                switchPage('my-bookings-page', document.querySelectorAll('.menu-item')[3]);
            }
        };
        function switchPage(pageId, menuItem) {
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
            if (menuItem) menuItem.classList.add('active');
        }
        function filterServices() {
            const kw = document.getElementById('search-input').value.toLowerCase().trim();
            document.querySelectorAll('.service-item').forEach(i => {
                i.style.display = i.getAttribute('data-name').toLowerCase().includes(kw) ? 'block' : 'none';
            });
            if (kw.length > 0) switchPage('services-page', document.querySelectorAll('.menu-item')[0]);
        }
        function addToCart(name, price) {
            cartItems.push({ name, price });
            localStorage.setItem('honey_cart', JSON.stringify(cartItems));
            renderCart();
            alert(`Đã thêm "${name}" vào giỏ hàng!`);
        }
        function removeFromCart(idx) {
            cartItems.splice(idx, 1);
            localStorage.setItem('honey_cart', JSON.stringify(cartItems));
            renderCart();
        }
        function renderCart() {
            document.getElementById('cart-count').innerText = cartItems.length;
            const box = document.getElementById('cart-list-container');
            if (cartItems.length === 0) {
                box.innerHTML = `<p style="color:#a0a0a0; text-align:center;">Giỏ hàng hiện tại đang trống.</p>`;
                return;
            }
            let total = 0, html = '<ul style="list-style:none; padding:0;">';
            cartItems.forEach((it, idx) => {
                total += it.price;
                html += `<li class="cart-row"><span>${it.name}</span><div class="cart-row-right"><span style="color:#d4af37; font-weight:bold;">${it.price.toLocaleString('vi-VN')} đ</span><button class="btn-remove" onclick="removeFromCart(${idx})"><i class="fa-solid fa-trash"></i></button></div></li>`;
            });
            html += `</ul><div class="cart-footer"><div class="cart-total">Tổng tiền: ${total.toLocaleString('vi-VN')} đ</div><button class="btn-submit" style="width:auto; padding:10px 24px;" onclick="switchPage('contact-page', document.querySelectorAll('.menu-item')[1])">ĐẶT LỊCH NGAY</button></div>`;
            box.innerHTML = html;
        }
    </script>
</body>
</html>
