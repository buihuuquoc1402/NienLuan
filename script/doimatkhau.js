document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    // Mật khẩu cũ đúng giả định (ví dụ: "123456")
    const MAT_KHAU_CU_DUNG = "123456";

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const email = form.querySelector('input[type="email"]').value.trim();
        const oldPassword = form.querySelector('input[placeholder="Mật khẩu cũ"]').value.trim();
        const newPassword = form.querySelector('input[placeholder="Mật khẩu mới"]').value.trim();

        // Kiểm tra định dạng email
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            alert("Vui lòng nhập đúng định dạng email.");
            return;
        }

        // Kiểm tra mật khẩu cũ đúng
        if (oldPassword !== MAT_KHAU_CU_DUNG) {
            alert("Mật khẩu cũ không đúng.");
            return;
        }

        // Mật khẩu mới ít nhất 6 ký tự
        if (newPassword.length < 6) {
            alert("Mật khẩu mới phải có ít nhất 6 ký tự.");
            return;
        }

        // Mật khẩu mới khác mật khẩu cũ
        if (newPassword === oldPassword) {
            alert("Mật khẩu mới phải khác mật khẩu cũ.");
            return;
        }

        alert("Đổi mật khẩu thành công!");
        form.reset();
    });
});
