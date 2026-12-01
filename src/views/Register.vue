<template>
  <div class="container mt-5" style="max-width:450px;">
    <h3 class="text-center mb-4">📝 สมัครสมาชิก / เพิ่มผู้ใช้งาน</h3>

    <div class="card p-4 shadow">
      <form @submit.prevent="register">
        <div class="mb-3">
          <label class="form-label">ชื่อ-นามสกุล</label>
          <input v-model="form.fullname" type="text" class="form-control" required placeholder/>
        </div>

        <div class="mb-3">
          <label class="form-label">ชื่อผู้ใช้ (Username)</label>
          <input v-model="form.username" type="text" class="form-control" required placeholder="ภาษาอังกฤษหรือตัวเลข" />
        </div>

        <div class="mb-3">
          <label class="form-label">รหัสผ่าน (Password)</label>
          <input v-model="form.password" type="password" class="form-control" required />
        </div>

        <div class="mb-3">
          <label class="form-label">สิทธิ์การใช้งาน</label>
          <select v-model="form.role" class="form-select">
            <option value="user">พนักงานทั่วไป (User)</option>
            <option value="admin">ผู้ดูแลระบบ (Admin)</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success w-100 mb-2">บันทึกข้อมูล</button>
        <router-link to="/" class="btn btn-outline-secondary w-100">กลับหน้าเข้าสู่ระบบ</router-link>
      </form>

      <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      form: {
        fullname: "",
        username: "",
        password: "",
        role: "user",
      },
      error: "",
    };
  },
  methods: {
    async register() {
      this.error = "";
      try {
        const res = await axios.post("http://localhost/mykk_68701390/php_api/register.php", this.form);
        if (res.data.status === "success") {
          alert(res.data.message);
          this.$router.push("/");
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