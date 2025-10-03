// script/KnoiMySQL.js
const mysql = require('mysql2/promise');

// Tạo pool kết nối với MySQL
const pool = mysql.createPool({
  host: 'localhost',
  port: 3306,
  user: 'root',        // sửa nếu dùng tài khoản khác
  password: '123456',  // sửa theo mật khẩu bạn đặt
  database: 'qlbanve', // tên CSDL
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

// Export để dùng ở file khác
module.exports = pool;
