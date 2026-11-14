<template>
  <div class="container mt-4">
    <!-- ฟอร์มเพิ่ม / แก้ไข ใบลา -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header" :class="isEdit ? 'bg-warning text-dark' : 'bg-success text-white'">
        <h5 class="mb-0">{{ isEdit ? 'แก้ไขข้อมูลใบลา' : 'แบบฟอร์มขอลาหยุด' }}</h5>
      </div>
      <div class="card-body">
        <form @submit.prevent="saveLeave">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">ประเภทการลา</label>
              <select v-model="form.leave_type" class="form-select" required>
                <option value="ลาป่วย">ลาป่วย</option>
                <option value="ลากิจ">ลากิจ</option>
                <option value="ลาพักร้อน">ลาพักร้อน</option>
                <option value="ลาคลอด">ลาคลอด</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">ตั้งแต่วันที่</label>
              <input type="date" v-model="form.start_date" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">ถึงวันที่</label>
              <input type="date" v-model="form.end_date" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">เหตุผลการลา</label>
            <textarea v-model="form.reason" class="form-control" rows="2" required></textarea>
          </div>
          <button type="submit" class="btn" :class="isEdit ? 'btn-warning' : 'btn-success'">
            {{ isEdit ? 'บันทึกการแก้ไข' : 'ส่งใบลา' }}
          </button>
          <button v-if="isEdit" type="button" @click="cancelEdit" class="btn btn-secondary ms-2">
            ยกเลิก
          </button>
        </form>
      </div>
    </div>

    <!-- ตารางประวัติการลา -->
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">ประวัติการลาของฉัน</h5>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ประเภทการลา</th>
              <th>ตั้งแต่วันที่</th>
              <th>ถึงวันที่</th>
              <th>เหตุผล</th>
              <th>สถานะ</th>
              <th width="160">จัดการ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in leaves" :key="item.id">
              <td>{{ item.leave_type }}</td>
              <td>{{ item.start_date }}</td>
              <td>{{ item.end_date }}</td>
              <td>{{ item.reason }}</td>
              <td>
                <span class="badge" :class="{
                  'bg-warning text-dark': item.status === 'รออนุมัติ',
                  'bg-success': item.status === 'อนุมัติ',
                  'bg-danger': item.status === 'ไม่อนุมัติ'
                }">{{ item.status }}</span>
              </td>
              <td>
                <button 
                  v-if="item.status === 'รออนุมัติ'" 
                  @click="editLeave(item)" 
                  class="btn btn-sm btn-warning me-1">แก้ไข</button>
                <button 
                  v-if="item.status === 'รออนุมัติ'" 
                  @click="deleteLeave(item.id)" 
                  class="btn btn-sm btn-danger">ลบ</button>
                <span v-else class="text-muted small">ดำเนินการแล้ว</span>
              </td>
            </tr>
            <tr v-if="leaves.length === 0">
              <td colspan="6" class="text-center text-muted">ยังไม่มีข้อมูลการลา</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const user = JSON.parse(localStorage.getItem('user') || '{}');
const leaves = ref([]);
const isEdit = ref(false);
const form = ref({
  id: null,
  user_id: user.id,
  leave_type: 'ลาป่วย',
  start_date: '',
  end_date: '',
  reason: ''
});

const fetchLeaves = async () => {
  const res = await fetch(`http://localhost/leave_system/api/leaves.php?role=user&user_id=${user.id}`);
  leaves.value = await res.json();
};

const saveLeave = async () => {
  const method = isEdit.value ? 'PUT' : 'POST';
  const res = await fetch('http://localhost/leave_system/api/leaves.php', {
    method: method,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(form.value)
  });
  const data = await res.json();
  alert(data.message);
  cancelEdit();
  fetchLeaves();
};

const editLeave = (item) => {
  isEdit.value = true;
  form.value = { ...item };
};

const cancelEdit = () => {
  isEdit.value = false;
  form.value = {
    id: null,
    user_id: user.id,
    leave_type: 'ลาป่วย',
    start_date: '',
    end_date: '',
    reason: ''
  };
};

const deleteLeave = async (id) => {
  if (!confirm('ยืนยันการลบใบลานี้?')) return;
  const res = await fetch(`http://localhost/leave_system/api/leaves.php?id=${id}`, {
    method: 'DELETE'
  });
  const data = await res.json();
  alert(data.message);
  fetchLeaves();
};

onMounted(fetchLeaves);
</script>