<template>
  <div>
    <!-- แถบเมนูด้านบน แสดงเฉพาะเมื่อล็อกอินแล้ว -->
    <nav v-if="currentUser" class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
      <a class="navbar-brand" href="#">ระบบลางานออนไลน์</a>
      <div class="ms-auto d-flex align-items-center text-white">
        <span class="me-3">สวัสดี, {{ currentUser.fullname }} ({{ currentUser.role }})</span>
        <button @click="logout" class="btn btn-outline-light btn-sm">ออกจากระบบ</button>
      </div>
    </nav>

    <!-- พื้นที่แสดงผลหน้าต่างๆ จาก Router -->
    <router-view />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const currentUser = ref(null);
const router = useRouter();

const checkUser = () => {
  const userStr = localStorage.getItem('user');
  currentUser.value = userStr ? JSON.parse(userStr) : null;
};

const logout = () => {
  localStorage.removeItem('user');
  currentUser.value = null;
  router.push('/');
};

onMounted(() => {
  checkUser();
  window.addEventListener('storage', checkUser);
});
</script>