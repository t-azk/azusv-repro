import axios from 'axios';

const app = document.querySelector('#app');
axios.get('/api/hello').then((res) => { app.textContent = JSON.stringify(res.data); }).catch((e) => { app.textContent = String(e); });
