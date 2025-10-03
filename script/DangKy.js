const express = require('express');
const bcrypt = require('bcrypt');
const path = require('path');
const { sql, poolPromise } = require('./KetNoi'); // sửa: import thêm sql
const app = express();

app.use(express.json());
app.use(express.static(path.join(__dirname, '..')));

app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, '../html/dangky.html'));
});

app.post('/api/dangky', async (req, res) => {
  try {
    const { hoten, email, matkhau } = req.body;
    if (!hoten || !email || !matkhau) {
      return res.status(400).json({ message: 'Thiếu dữ liệu' });
    }

    const pool = await poolPromise;

    const checkUser = await pool.request()
      .input('email', sql.NVarChar, email)
      .query('SELECT * FROM Users WHERE email = @email');

    if (checkUser.recordset.length > 0) {
      return res.status(400).json({ message: 'Email đã tồn tại' });
    }

    const hashedPassword = await bcrypt.hash(matkhau, 10);

    await pool.request()
      .input('fullname', sql.NVarChar, hoten)
      .input('email', sql.NVarChar, email)
      .input('password', sql.NVarChar, hashedPassword)
      .query('INSERT INTO Users (fullname, email, password) VALUES (@fullname, @email, @password)');

    res.json({ message: 'Đăng ký thành công' });
  } catch (err) {
    console.error('🔥 Lỗi server:', err);
    res.status(500).json({ message: 'Lỗi server: ' + err.message });
  }
});

app.listen(3000, () => {
  console.log('🚀 Server chạy tại http://localhost:3000');
});
