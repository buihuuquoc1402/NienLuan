document.getElementById('formDangKy').addEventListener('submit', function(e) {
  e.preventDefault(); // Ngăn form reload

  const formData = new FormData(this);

  fetch('php/xulydangky.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    const thongBao = document.getElementById('thongbao');
    thongBao.innerText = data.message;
    thongBao.style.color = data.status === 'success' ? 'green' : 'red';
  })
  .catch(error => {
    console.error('Lỗi fetch:', error);
    document.getElementById('thongbao').innerText = 'Lỗi kết nối đến server.';
  });
});
