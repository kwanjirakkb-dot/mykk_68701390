<template>
  <div class="container mt-5" style="max-width:400px;">
    <h3 class="text-center mb-4">🔐 เข้าสู่ระบบลางานออนไลน์</h3>


    <div class="card p-4 shadow">
      <div class="mb-3">
        <label class="form-label">ชื่อผู้ใช้</label>
        <input v-model="username" type="text" class="form-control" @keyup.enter="login" />
      </div>

      <div class="mb-3">
        <label class="form-label">รหัสผ่าน</label>
        <input v-model="password" type="password" class="form-control" @keyup.enter="login" />
      </div>

      <button @click="login" class="btn btn-primary w-100">เข้าสู่ระบบ</button>

      <div class="text-center mt-3">
  <router-link to="/register" class="text-decoration-none">ยังไม่มีบัญชี? สมัครสมาชิกที่นี่</router-link>
</div>


      <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      username: "",
      password: "",
      error: "",
    };
  },
  methods: {
    async login() {
      this.error = "";
      try {
        const res = await axios.post("http://localhost/mykk_68701390/php_api/login.php", {
          username: this.username,
          password: this.password,
        });

        if (res.data.status === "success") {
          // เก็บข้อมูลผู้ใช้ลง localStorage เพื่อเอาไปเช็กสิทธิ์และแสดงชื่อใน App.vue
          localStorage.setItem("user", JSON.stringify(res.data.user));
          window.dispatchEvent(new Event("storage"));

          // แยกหน้าตามสิทธิ์ (admin ไปหน้าอนุมัติ / user ไปหน้าแจ้งลา)
          if (res.data.user.role === "admin") {
            this.$router.push("/admin");
          } else {
            this.$router.push("/leave");
          }
        } else {
          this.error = res.data.message;
        }
      } catch (err) {
        this.error = "เกิดข้อผิดพลาดในการเชื่อมต่อ";
      }
    },
  },
};
</script>