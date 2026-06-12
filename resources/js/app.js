// 1. Muat konfigurasi Laravel bootstrap, Tailwind, dll.
import './bootstrap';
import axios from 'axios';

// 2. Axios sediakan cookie & base URL
axios.defaults.withCredentials = true;
axios.defaults.baseURL = '/';

// 3. Ambil CSRF cookie sebelum melakukan login
axios.get('/sanctum/csrf-cookie')
  .then(() => {
    // 4. Login → Laravel akan buat session, kirimkan cookie 'laravel_session'
    return axios.post('/api/login', {
      email: 'user@example.com',
      password: 'secret'
    });
  })
  .then(() => {
    // 5. Setelah login, panggil endpoint 'me'
    return axios.get('/api/me');
  })
  .then(res => {
    console.log('User:', res.data.user);
  })
  .catch(err => {
    console.error('Auth error:', err.response?.data || err.message);
  });
