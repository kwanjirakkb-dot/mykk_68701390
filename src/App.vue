<template>
  <nav class="navbar navbar-expand-lg" style="background-color: #86bfe7ff;">
    <div class="container">
      <router-link class="navbar-brand fw-bold text-white" to="/">ระบบลางานออนไลน์</router-link>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <!-- แสดงเฉพาะเมื่อเข้าสู่ระบบแล้ว -->
          <template v-if="isLoggedIn">
            <!-- เมนูสำหรับพนักงานทั่วไป (user) -->
            <li class="nav-item" v-if="userRole === 'user'">
              <router-link class="nav-link" to="/leave">แจ้งลา / ประวัติการลา</router-link>
            </li>

            <!-- เมนูสำหรับผู้ดูแลระบบ (admin) -->
            <li class="nav-item" v-if="userRole === 'admin'">
              <router-link class="nav-link" to="/admin">จัดการและอนุมัติใบลา</router-link>
            </li>

            <li class="nav-item">
              <a class="nav-link text-danger fw-bold" href="#" @click.prevent="logout">Logout</a>
            </li>
          </template>

          <!-- แสดงเฉพาะเมื่อยังไม่ได้เข้าสู่ระบบ -->
          <template v-else>
            <li class="nav-item">
              <router-link class="nav-link" to="/">Login</router-link>
            </li>
            <!-- ✅ เติมบรรทัดนี้เข้าไป -->
            <li class="nav-item">
              <router-link class="nav-link" to="/register">สมัครสมาชิก</router-link>
            </li>
          </template>
        </ul>

        

        <!-- แสดงชื่อผู้ใช้งานที่มุมขวาเมื่อล็อกอินแล้ว -->
        <div class="d-flex align-items-center text-white" v-if="isLoggedIn">
          <span class="me-2">👤 {{ fullname }} ({{ userRole }})</span>
        </div>
      </div>
    </div>
  </nav>

  <!-- แสดงหน้าต่างเนื้อหา -->
  <router-view />
</template>

<script>
export default {
  name: "Navbar",
  data() {
    return {
      isLoggedIn: false,
      userRole: "",
      fullname: "",
    };
  },
  mounted() {
    // ตรวจสอบสถานะเมื่อโหลดหน้า
    this.checkLogin();
  },
  methods: {
    checkLogin() {
      const userStr = localStorage.getItem("user");
      if (userStr) {
        const user = JSON.parse(userStr);
        this.isLoggedIn = true;
        this.userRole = user.role;
        this.fullname = user.fullname;
      } else {
        this.isLoggedIn = false;
        this.userRole = "";
        this.fullname = "";
      }
    },
    logout() {
      if (confirm("ต้องการออกจากระบบหรือไม่?")) {
        // เคลียร์ข้อมูลทั้งหมดที่เกี่ยวข้องกับการล็อกอิน
        localStorage.removeItem("user");
        this.isLoggedIn = false;
        this.userRole = "";
        this.fullname = "";

        // กลับไปหน้า Login
        this.$router.push("/");
      }
    },
  },
  watch: {
    // เมื่อเปลี่ยนเส้นทาง ให้ตรวจสอบสถานะการล็อกอินใหม่
    $route() {
      this.checkLogin();
    },
  },
};
</script>

<style scoped>
.navbar {
  background-color: #86bfe7ff !important;
}
.nav-link {
  color: white !important;
  font-weight: 500;
}
.nav-link:hover {
  text-decoration: underline;
}
</style>