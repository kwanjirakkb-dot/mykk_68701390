<template>
  <div class="container mt-4 mb-5">
    <!-- ส่วนสรุปสถิติการลาของพนักงาน -->
    <div class="row mb-4">
      <div class="col-md-3 col-6 mb-2">
        <div class="card text-white bg-primary shadow-sm h-100">
          <div class="card-body text-center">
            <h6 class="card-title">ยื่นลาทั้งหมด</h6>
            <h3 class="mb-0">{{ leaves.length }} <small class="fs-6">ครั้ง</small></h3>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card text-white bg-success shadow-sm h-100">
          <div class="card-body text-center">
            <h6 class="card-title">อนุมัติแล้ว</h6>
            <h3 class="mb-0">{{ approvedDays }} <small class="fs-6">วัน</small></h3>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card text-dark bg-warning shadow-sm h-100">
          <div class="card-body text-center">
            <h6 class="card-title">รออนุมัติ</h6>
            <h3 class="mb-0">{{ pendingCount }} <small class="fs-6">รายการ</small></h3>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card text-white bg-danger shadow-sm h-100">
          <div class="card-body text-center">
            <h6 class="card-title">ไม่อนุมัติ</h6>
            <h3 class="mb-0">{{ rejectedCount }} <small class="fs-6">รายการ</small></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- ฟอร์มเขียนใบลา / แก้ไขใบลา -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header" :class="isEdit ? 'bg-warning text-dark' : 'bg-info text-white'">
        <h5 class="mb-0 fw-bold">
          {{ isEdit ? '✏️ แก้ไขข้อมูลใบลา' : '📝 แบบฟอร์มเขียนใบลาออนไลน์' }}
        </h5>
      </div>
      <div class="card-body">
        <form @submit.prevent="saveLeave">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label fw-bold">ประเภทการลา <span class="text-danger">*</span></label>
              <select v-model="form.leave_type" class="form-select" required>
                <option value="ลาป่วย">🤒 ลาป่วย (Sick Leave)</option>
                <option value="ลากิจ">📋 ลากิจ (Personal Leave)</option>
                <option value="ลาพักร้อน">🏖️ ลาพักร้อน (Annual Leave)</option>
                <option value="ลาคลอด">👶 ลาคลอดบุตร (Maternity Leave)</option>
                <option value="ลาบวช / พิธีทางศาสนา">🙏 ลาอุปสมบท / ประกอบพิธีทางศาสนา</option>
                <option value="ลาฝึกอบรม / สัมมนา">🎓 ลาฝึกอบรม / สอบ / สัมมนา</option>
              </select>
            </div>

            <div class="col-md-3 mb-3">
              <label class="form-label fw-bold">ตั้งแต่วันที่ <span class="text-danger">*</span></label>
              <input type="date" v-model="form.start_date" @change="calculateDays" class="form-control" required />
            </div>

            <div class="col-md-3 mb-3">
              <label class="form-label fw-bold">ถึงวันที่ <span class="text-danger">*</span></label>
              <input type="date" v-model="form.end_date" :min="form.start_date" @change="calculateDays" class="form-control" required />
            </div>

            <div class="col-md-2 mb-3">
              <label class="form-label fw-bold">จำนวนวันลา</label>
              <input type="text" :value="form.total_days + ' วัน'" class="form-control bg-light fw-bold text-center text-primary" readonly />
            </div>
          </div>

          <div class="row">
            <div class="col-md-7 mb-3">
              <label class="form-label fw-bold">เหตุผล / รายละเอียดการลา <span class="text-danger">*</span></label>
              <textarea
                v-model="form.reason"
                class="form-control"
                rows="2"
                placeholder="ระบุสาเหตุหรือรายละเอียดเพิ่มเติม..."
                required
              ></textarea>
            </div>

            <!-- ช่องแนบไฟล์หลักฐาน (ไม่บังคับ) -->
            <div class="col-md-5 mb-3">
              <label class="form-label fw-bold">
                📎 แนบไฟล์หลักฐาน <span class="text-muted fw-normal">(ถ้ามี)</span>
              </label>
              <input
                type="file"
                ref="fileInput"
                @change="handleFileUpload"
                accept="image/*,.pdf,.doc,.docx"
                class="form-control"
              />
              <small class="text-muted">รองรับรูปภาพ (JPG, PNG) หรือไฟล์ PDF (เช่น ใบรับรองแพทย์)</small>
              <div v-if="isEdit && form.evidence_file" class="mt-1">
                <small class="text-success">
                  * มีไฟล์เดิมอยู่แล้ว: 
                  <a :href="`${apiUrl}/uploads/${form.evidence_file}`" target="_blank">ดูไฟล์เดิม</a>
                </small>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn" :class="isEdit ? 'btn-warning' : 'btn-primary'">
              {{ isEdit ? 'บันทึกการแก้ไข' : 'ส่งใบลา' }}
            </button>
            <button v-if="isEdit" type="button" @click="cancelEdit" class="btn btn-secondary">
              ยกเลิกการแก้ไข
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ตารางประวัติการลาของฉัน -->
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📑 ประวัติการลาของฉัน</h5>
        <span class="badge bg-light text-dark">ทั้งหมด {{ leaves.length }} รายการ</span>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ประเภทการลา</th>
              <th>ตั้งแต่วันที่</th>
              <th>ถึงวันที่</th>
              <th class="text-center">จำนวนวัน</th>
              <th>เหตุผล</th>
              <th class="text-center">หลักฐาน</th>
              <th class="text-center">สถานะ</th>
              <th width="150" class="text-center">จัดการ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in leaves" :key="item.id">
              <td class="fw-bold">{{ item.leave_type }}</td>
              <td>{{ item.start_date }}</td>
              <td>{{ item.end_date }}</td>
              <td class="text-center">{{ item.total_days }} วัน</td>
              <td>{{ item.reason }}</td>
              <td class="text-center">
                <a
                  v-if="item.evidence_file"
                  :href="`${apiUrl}/uploads/${item.evidence_file}`"
                  target="_blank"
                  class="btn btn-sm btn-outline-info"
                >📄 ดูไฟล์</a>
                <span v-else class="text-muted small">-</span>
              </td>
              <td class="text-center">
                <span
                  class="badge"
                  :class="{
                    'bg-warning text-dark': item.status === 'รออนุมัติ',
                    'bg-success': item.status === 'อนุมัติ',
                    'bg-danger': item.status === 'ไม่อนุมัติ',
                  }"
                >{{ item.status }}</span>
              </td>
              <td class="text-center">
                <template v-if="item.status === 'รออนุมัติ'">
                  <button @click="editLeave(item)" class="btn btn-sm btn-warning me-1">แก้ไข</button>
                  <button @click="deleteLeave(item.id)" class="btn btn-sm btn-danger">ลบ</button>
                </template>
                <span v-else class="text-muted small">ดำเนินการแล้ว</span>
              </td>
            </tr>
            <tr v-if="leaves.length === 0">
              <td colspan="8" class="text-center text-muted py-4">ยังไม่มีประวัติการลา</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      // ⚠️ ตั้งค่า URL หลักของโฟลเดอร์ API ให้ตรงกับใน XAMPP (ห้ามมี / ปิดท้าย)
      apiUrl: "http://localhost/mykk_68701390/php_api",
      user: {},
      leaves: [],
      isEdit: false,
      selectedFile: null,
      form: {
        id: null,
        user_id: "",
        leave_type: "ลาป่วย",
        start_date: "",
        end_date: "",
        total_days: 0,
        reason: "",
        evidence_file: null,
      },
    };
  },
  computed: {
    approvedDays() {
      return this.leaves
        .filter((item) => item.status === "อนุมัติ")
        .reduce((sum, item) => sum + Number(item.total_days || 0), 0);
    },
    pendingCount() {
      return this.leaves.filter((item) => item.status === "รออนุมัติ").length;
    },
    rejectedCount() {
      return this.leaves.filter((item) => item.status === "ไม่อนุมัติ").length;
    },
  },
  mounted() {
    const userStr = localStorage.getItem("user");
    if (userStr) {
      this.user = JSON.parse(userStr);
      this.form.user_id = this.user.id;
      this.fetchLeaves();
    } else {
      this.$router.push("/");
    }
  },
  methods: {
    handleFileUpload(event) {
      this.selectedFile = event.target.files[0] || null;
    },
    calculateDays() {
      if (this.form.start_date && this.form.end_date) {
        const start = new Date(this.form.start_date);
        const end = new Date(this.form.end_date);
        const diffTime = end - start;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        this.form.total_days = diffDays > 0 ? diffDays : 1;
      } else {
        this.form.total_days = 0;
      }
    },
    async fetchLeaves() {
      try {
        const res = await axios.get(`${this.apiUrl}/leaves.php?role=user&user_id=${this.user.id}`);
        if (Array.isArray(res.data)) {
          this.leaves = res.data;
        }
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการโหลดข้อมูลการลา");
      }
    },
    async saveLeave() {
      if (this.form.end_date < this.form.start_date) {
        alert("วันที่สิ้นสุดต้องไม่น้อยกว่าวันที่เริ่มต้น");
        return;
      }

      // ใช้ FormData เพื่อส่งข้อมูลพร้อมไฟล์แนบ
      const formData = new FormData();
      formData.append("action", this.isEdit ? "update" : "create");
      if (this.isEdit) formData.append("id", this.form.id);
      formData.append("user_id", this.user.id);
      formData.append("leave_type", this.form.leave_type);
      formData.append("start_date", this.form.start_date);
      formData.append("end_date", this.form.end_date);
      formData.append("total_days", this.form.total_days);
      formData.append("reason", this.form.reason);

      if (this.selectedFile) {
        formData.append("evidence_file", this.selectedFile);
      }

      try {
        const res = await axios.post(`${this.apiUrl}/leaves.php`, formData, {
          headers: { "Content-Type": "multipart/form-data" },
        });
        alert(res.data.message);
        this.cancelEdit();
        this.fetchLeaves();
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการบันทึกใบลา");
      }
    },
    editLeave(item) {
      this.isEdit = true;
      this.selectedFile = null;
      if (this.$refs.fileInput) this.$refs.fileInput.value = "";
      this.form = { ...item };
      window.scrollTo({ top: 0, behavior: "smooth" });
    },
    cancelEdit() {
      this.isEdit = false;
      this.selectedFile = null;
      if (this.$refs.fileInput) this.$refs.fileInput.value = "";
      this.form = {
        id: null,
        user_id: this.user.id,
        leave_type: "ลาป่วย",
        start_date: "",
        end_date: "",
        total_days: 0,
        reason: "",
        evidence_file: null,
      };
    },
    async deleteLeave(id) {
      if (!confirm("ยืนยันการลบใบลานี้ใช่หรือไม่?")) return;
      try {
        const res = await axios.delete(`${this.apiUrl}/leaves.php?id=${id}`);
        alert(res.data.message);
        this.fetchLeaves();
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการลบใบลา");
      }
    },
  },
};
</script>