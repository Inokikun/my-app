// file:///C:/Users/owner/Desktop/vue.js,TypeScript,Laravel,docker/reference_file/19.docx

import { createApp } from 'vue';
import ImageUpload from './pages/ImageUpload.vue';

//①vueをbladeへマウント:HTML属性で値を渡す
const el = document.getElementById('upload-app')

if (el) {
  const csrfToken = el.dataset.csrfToken || ''
  const logoutUrl = el.dataset.logoutUrl || ''

  createApp(ImageUpload, { csrfToken, logoutUrl }).mount(el)
}

//const app = createApp({});
//app.component('login-page', LoginPage);
//app.mount('#app');
