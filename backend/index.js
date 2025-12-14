const express = require('express');
require('dotenv').config();
const movieRoutes = require('./src/routes/movieRoutes');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Routes
app.use('/api/movies', movieRoutes);

// Root endpoint
app.get('/', (req, res) => {
  res.json({ message: 'Welcome to Movie API' });
});

// Start server
app.listen(PORT, () => {
  console.log(`Server is running on port ${PORT}`);
});