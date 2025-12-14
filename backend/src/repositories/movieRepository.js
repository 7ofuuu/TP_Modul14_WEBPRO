const { query } = require('../config/db');
const MovieRepository = {
  // READ ALL
  findAll: async () => {
    const sql = 'SELECT * FROM movies ORDER BY id ASC';
    return await query(sql);
  },
  // CREATE
  create: async movie => {
    const { nama, deskripsi, tanggal_rilis, rating } = movie;
    const sql = 'INSERT INTO movies (nama, deskripsi, tanggal_rilis, rating) VALUES (?, ?, ?, ?)';
    const result = await query(sql, [nama, deskripsi, tanggal_rilis, rating]);
    return result.insertId;
  },
  // READ ID
  findById: async id => {
    const sql = 'SELECT * FROM movies WHERE id = ?';
    return await query(sql, [id]);
  },
  // UPDATE
  update: async (id, movie) => {
    const { nama, deskripsi, tanggal_rilis, rating } = movie;
    const sql = 'UPDATE movies SET nama = ?, deskripsi = ?, tanggal_rilis =?, rating = ? WHERE id = ?';
    const result = await query(sql, [nama, deskripsi, tanggal_rilis, rating, id]);
    return result.affectedRows;
  },
  // DELETE
  delete: async id => {
    const sql = 'DELETE FROM movies WHERE id = ?';
    const result = await query(sql, [id]);
    return result.affectedRows;
  },
};
module.exports = MovieRepository;
