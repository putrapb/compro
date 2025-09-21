import axios from 'axios';
window.axios = axios;
import * as mdb from 'mdb-ui-kit'; // lib
window.mdb = mdb;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
