// server.js
const express = require('express');
const path = require('path');
const bcrypt = require('bcryptjs');
const pool = require('./KnoiMySQL'); // kết nối MySQL
const bodyParser = require('body-parser');

const app = express();
const PORT = 3000;

// Middleware xử lý JSON (cho API)
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(bodyParser.urlencoded({ extended: true }));
app.use(bodyParser.json());

// ----------- Route test trang chủ -----------
app.get('/', (req, res) => {
  res.send('🚀 Server Node.js + MySQL đang chạy!');
});
// --------------------------------------------

// ----------- API đăng ký người dùng ---------
app.post('/dangky', async (req, res) => {
  const { hoten, email, matkhau } = req.body;

  try {
    const hashedPassword = await bcrypt.hash(matkhau, 10);

    const [result] = await pool.execute(
      'INSERT INTO nguoidung (ten, email, matkhau) VALUES (?, ?, ?)',
      [hoten, email, hashedPassword]
    );

    res.status(200).json({ message: 'Đăng ký thành công', userId: result.insertId });
  } catch (err) {
    console.error('❌ Lỗi khi đăng ký:', err);
    res.status(500).json({ error: 'Lỗi khi đăng ký' });
  }
});
// --------------------------------------------

// Hiển thị form đăng ký
app.get('/dangky', (req, res) => {
  res.sendFile(path.join(__dirname, 'html', 'index.html'));
});

// Khởi chạy server
app.listen(PORT, () => {
  console.log(`✅ Server đang chạy tại: http://localhost:${PORT}`);
});
