const MovieRepository = require('../repositories/movieRepository');
const MovieService = {
  // READ ALL
  getAllMovies: async () => {
    return await MovieRepository.findAll();
  },
  // READ ID
  getMovieById: async id => {
    const movie = await MovieRepository.findById(id);
    if (movie.length === 0) {
      throw new Error('Movie tidak ditemukan (404)');
    }
    return movie[0];
  },
  // CREATE
  createMovie: async movieData => {
    if (!movieData.nama || !movieData.rating) {
      throw new Error('Nama dan rating movie harus diisi (400)');
    }
    return await MovieRepository.create(movieData);
  },
  // UPDATE
  updateMovie: async (id, movieData) => {
    const affectedRows = await MovieRepository.update(id, movieData);
    if (affectedRows === 0) {
      throw new Error('Gagal memperbarui. Movie tidak ditemukan (404)');
    }
    return affectedRows;
  },
  // DELETE
  deleteMovie: async id => {
    const affectedRows = await MovieRepository.delete(id);
    if (affectedRows === 0) {
      throw new Error('Gagal menghapus. Movie tidak ditemukan (404)');
    }
    return affectedRows;
  },
};
module.exports = MovieService;
