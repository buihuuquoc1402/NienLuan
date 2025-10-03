const sql = require('mssql');

const config = {
  user: 'sa',
  password: '123',
  server: 'localhost\\SQLEXPRESS',
  database: 'QLBanVe',
  options: {
    encrypt: false, // set to true if using Azure
    trustServerCertificate: true
  }
};

const poolPromise = new sql.ConnectionPool(config)
  .connect()
  .then(pool => {
    console.log('Kết nối CSDL thành công');
    return pool;
  })
  .catch(err => console.log('Kết nối CSDL thất bại', err));

module.exports = {
  sql, poolPromise
};
