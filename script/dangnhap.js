function validateLogin() {
  const username = document.getElementById("username").value.trim();
  const password = document.getElementById("password").value.trim();

  if (username === "" || password === "") {
    alert("Vui lòng nhập đầy đủ thông tin.");
    return false;
  }

  // Nếu cần kiểm tra thông tin đăng nhập mẫu (demo):
  if (username !== "admin" || password !== "123456") {
    alert("Tên đăng nhập hoặc mật khẩu không đúng!");
    return false;
  }

  alert("Đăng nhập thành công!");
  return true;
}
