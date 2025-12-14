const MovieService = require('../services/movieService');
const MovieController = {
  // READ ALL
  getAllMovies: async (req, res) => {
    try {
      const movies = await MovieService.getAllMovies();
      res.status(200).json({ status: 'success', data: movies });
    } catch (err) {
      res.status(500).json({ status: 'error', message: err.message });
    }
  },
  // READ ID
  getMovieById: async (req, res) => {
    try {
      const movie = await MovieService.getMovieById(req.params.id);
      res.status(200).json({ status: 'success', data: movie });
    } catch (err) {
      const statusCode = err.message.includes('(404)') ? 404 : 500;
      res.status(statusCode).json({ status: 'error', message: err.message });
    }
  },
  // CREATE (POST)
  createMovie: async (req, res) => {
    try {
      const newId = await MovieService.createMovie(req.body);
      res.status(201).json({ status: 'success', message: 'Movie berhasil ditambahkan.', id: newId });
    } catch (err) {
      const statusCode = err.message.includes('(400)') ? 400 : 500;
      res.status(statusCode).json({ status: 'error', message: err.message });
    }
  },
  // UPDATE (PUT)
  updateMovie: async (req, res) => {
    try {
      await MovieService.updateMovie(req.params.id, req.body);
      res.status(200).json({ status: 'success', message: 'Movie berhasil diperbarui.' });
    } catch (err) {
      const statusCode = err.message.includes('(404)') ? 404 : 500;
      res.status(statusCode).json({ status: 'error', message: err.message });
    }
  },
  // DELETE
  deleteMovie: async (req, res) => {
    try {
      await MovieService.deleteMovie(req.params.id);
      res.status(200).json({ status: 'success', message: 'Movie berhasil dihapus.' });
    } catch (err) {
      const statusCode = err.message.includes('(404)') ? 404 : 500;
      res.status(statusCode).json({ status: 'error', message: err.message });
    }
  },
};
module.exports = MovieController;
