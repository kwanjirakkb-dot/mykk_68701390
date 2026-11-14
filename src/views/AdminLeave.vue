<template>
  <div class="container mt-4 mb-5">
    <h3 class="mb-4 fw-bold">📊 ระบบจัดการใบลาและสถิติภาพรวม (Admin)</h3>

    <!-- 1. การ์ดสรุปสถิติภาพรวม -->
    <div class="row mb-4">
      <div class="col-md-3 col-6 mb-2">
        <div class="card bg-primary text-white shadow-sm h-100">
          <div class="card-body">
            <h6 class="card-title">ใบลาทั้งหมดในระบบ</h6>
            <h2 class="mb-0">{{ leaves.length }} <small class="fs-6">รายการ</small></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card bg-warning text-dark shadow-sm h-100">
          <div class="card-body">
            <h6 class="card-title">⏳ รอการอนุมัติ</h6>
            <h2 class="mb-0">{{ statsByStatus.pending }} <small class="fs-6">รายการ</small></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card bg-success text-white shadow-sm h-100">
          <div class="card-body">
            <h6 class="card-title">✅ อนุมัติแล้ว</h6>
            <h2 class="mb-0">{{ statsByStatus.approved }} <small class="fs-6">รายการ</small></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-6 mb-2">
        <div class="card bg-danger text-white shadow-sm h-100">
          <div class="card-body">
            <h6 class="card-title">❌ ไม่อนุมัติ</h6>
            <h2 class="mb-0">{{ statsByStatus.rejected }} <small class="fs-6">รายการ</small></h2>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. สถิติแยกตามประเภทการลา และ สถิติรายบุคคล -->
    <div class="row mb-4">
      <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-secondary text-white fw-bold">
            📌 สถิติการลาแยกตามประเภท (เฉพาะที่อนุมัติแล้ว)
          </div>
          <div class="card-body">
            <table class="table table-sm table-bordered mb-0">
              <thead class="table-light">
                <tr>
                  <th>ประเภทการลา</th>
                  <th class="text-center">จำนวนครั้ง</th>
                  <th class="text-center">รวมวันลา</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(data, type) in statsByType" :key="type">
                  <td>{{ type }}</td>
                  <td class="text-center">{{ data.count }} ครั้ง</td>
                  <td class="text-center fw-bold text-primary">{{ data.days }} วัน</td>
                </tr>
                <tr v-if="Object.keys(statsByType).length === 0">
                  <td colspan="3" class="text-center text-muted">ยังไม่มีข้อมูลการลาที่อนุมัติ</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-secondary text-white fw-bold">
            👥 สรุปวันลาสะสมรายบุคคล (เฉพาะที่อนุมัติแล้ว)
          </div>
          <div class="card-body">
            <table class="table table-sm table-bordered mb-0">
              <thead class="table-light">
                <tr>
                  <th>ชื่อพนักงาน</th>
                  <th class="text-center">ลาไปทั้งหมด</th>
                  <th class="text-center">รวมวันหยุด</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(data, name) in statsByUser" :key="name">
                  <td>{{ name }}</td>
                  <td class="text-center">{{ data.count }} ครั้ง</td>
                  <td class="text-center fw-bold text-success">{{ data.days }} วัน</td>
                </tr>
                <tr v-if="Object.keys(statsByUser).length === 0">
                  <td colspan="3" class="text-center text-muted">ยังไม่มีข้อมูลพนักงานที่ได้รับอนุมัติลา</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. ตารางตรวจสอบและอนุมัติใบลาทั้งหมด -->
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">📋 รายการใบลาทั้งหมด</h5>
        
        <div class="d-flex gap-2">
          <select v-model="filterStatus" class="form-select form-select-sm">
            <option value="">-- ทุกสถานะ --</option>
            <option value="รออนุมัติ">รออนุมัติ</option>
            <option value="อนุมัติ">อนุมัติ</option>
            <option value="ไม่อนุมัติ">ไม่อนุมัติ</option>
          </select>

          <select v-model="filterType" class="form-select form-select-sm">
            <option value="">-- ทุกประเภทการลา --</option>
            <option value="ลาป่วย">ลาป่วย</option>
            <option value="ลากิจ">ลากิจ</option>
            <option value="ลาพักร้อน">ลาพักร้อน</option>
            <option value="ลาคลอด">ลาคลอด</option>
            <option value="ลาบวช / พิธีทางศาสนา">ลาบวช / พิธีทางศาสนา</option>
            <option value="ลาฝึกอบรม / สัมมนา">ลาฝึกอบรม / สัมมนา</option>
          </select>
        </div>
      </div>

      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ชื่อพนักงาน</th>
              <th>ประเภทการลา</th>
              <th>วันที่ลา</th>
              <th class="text-center">จำนวนวัน</th>
              <th>เหตุผล</th>
              <th class="text-center">หลักฐาน</th>
              <th class="text-center">สถานะ</th>
              <th width="220" class="text-center">การดำเนินการ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in filteredLeaves" :key="item.id">
              <td class="fw-bold">{{ item.fullname }}</td>
              <td>{{ item.leave_type }}</td>
              <td>{{ item.start_date }} ถึง {{ item.end_date }}</td>
              <td class="text-center">{{ item.total_days }} วัน</td>
              <td>{{ item.reason }}</td>
              <td class="text-center">
                <!-- ปุ่มกดดูไฟล์หลักฐานในแท็บใหม่ -->
                <a
                  v-if="item.evidence_file"
                  :href="`${apiUrl}/uploads/${item.evidence_file}`"
                  target="_blank"
                  class="btn btn-sm btn-info text-white"
                >🔍 ดูหลักฐาน</a>
                <span v-else class="text-muted small">ไม่มีไฟล์แนบ</span>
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
                <button
                  @click="updateStatus(item.id, 'อนุมัติ')"
                  class="btn btn-sm btn-success me-1"
                  :disabled="item.status === 'อนุมัติ'"
                >อนุมัติ</button>
                <button
                  @click="updateStatus(item.id, 'ไม่อนุมัติ')"
                  class="btn btn-sm btn-warning me-1"
                  :disabled="item.status === 'ไม่อนุมัติ'"
                >ไม่อนุมัติ</button>
                <button @click="deleteLeave(item.id)" class="btn btn-sm btn-danger">ลบ</button>
              </td>
            </tr>
            <tr v-if="filteredLeaves.length === 0">
              <td colspan="8" class="text-center text-muted py-4">ไม่พบรายการใบลาตามเงื่อนไขที่เลือก</td>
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
      apiUrl: "http://localhost/mykk-68701390/php_api",
      leaves: [],
      filterStatus: "",
      filterType: "",
    };
  },
  computed: {
    filteredLeaves() {
      return this.leaves.filter((item) => {
        const matchStatus = this.filterStatus ? item.status === this.filterStatus : true;
        const matchType = this.filterType ? item.leave_type === this.filterType : true;
        return matchStatus && matchType;
      });
    },
    statsByStatus() {
      return {
        pending: this.leaves.filter((i) => i.status === "รออนุมัติ").length,
        approved: this.leaves.filter((i) => i.status === "อนุมัติ").length,
        rejected: this.leaves.filter((i) => i.status === "ไม่อนุมัติ").length,
      };
    },
    statsByType() {
      const result = {};
      this.leaves
        .filter((i) => i.status === "อนุมัติ")
        .forEach((item) => {
          if (!result[item.leave_type]) {
            result[item.leave_type] = { count: 0, days: 0 };
          }
          result[item.leave_type].count += 1;
          result[item.leave_type].days += Number(item.total_days);
        });
      return result;
    },
    statsByUser() {
      const result = {};
      this.leaves
        .filter((i) => i.status === "อนุมัติ")
        .forEach((item) => {
          if (!result[item.fullname]) {
            result[item.fullname] = { count: 0, days: 0 };
          }
          result[item.fullname].count += 1;
          result[item.fullname].days += Number(item.total_days);
        });
      return result;
    },
  },
  mounted() {
    this.fetchAllLeaves();
  },
  methods: {
    async fetchAllLeaves() {
      try {
        const res = await axios.get(`${this.apiUrl}/leaves.php?role=admin`);
        this.leaves = res.data;
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการโหลดข้อมูลใบลา");
      }
    },
    async updateStatus(id, status) {
      try {
        const res = await axios.post(`${this.apiUrl}/update_status.php`, {
          id,
          status,
        });
        alert(res.data.message);
        this.fetchAllLeaves();
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการอัปเดตสถานะ");
      }
    },
    async deleteLeave(id) {
      if (!confirm("ยืนยันการลบรายการใบลานี้?")) return;
      try {
        const res = await axios.delete(`${this.apiUrl}/leaves.php?id=${id}`);
        alert(res.data.message);
        this.fetchAllLeaves();
      } catch (err) {
        alert("เกิดข้อผิดพลาดในการลบข้อมูล");
      }
    },
  },
};
</script>
