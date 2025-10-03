function toggleMenu() {
  const menu = document.getElementById("dropdownMenu");
  menu.classList.toggle("open");
}


document.addEventListener("DOMContentLoaded", function () {
    const user = JSON.parse(localStorage.getItem("user"));

    if (user && user.hoten) {
        // Nếu đã đăng nhập, hiển thị tên và nút đăng xuất
        document.getElementById("userInfo").style.display = "block";
        document.getElementById("userName").textContent = `Xin chào, ${user.hoten}`;
        document.getElementById("dropdownMenu").style.display = "none"; // Ẩn menu đăng nhập nếu muốn
    } else {
        // Nếu chưa đăng nhập, ẩn thông tin người dùng
        document.getElementById("userInfo").style.display = "none";
        document.getElementById("dropdownMenu").style.display = "block";
    }
});

function logout() {
    localStorage.removeItem("user");
    location.reload(); // Tải lại trang để cập nhật giao diện
}


