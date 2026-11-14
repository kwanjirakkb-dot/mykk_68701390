<template>
  <div class="container mt-4">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">ระบบจัดการและอนุมัติใบลา (สำหรับผู้ดูแลระบบ)</h5>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ชื่อพนักงาน</th>
              <th>ประเภทการลา</th>
              <th>ตั้งแต่วันที่</th>
              <th>ถึงวันที่</th>
              <th>เหตุผล</th>
              <th>สถานะ</th>
              <th width="230">การอนุมัติ / จัดการ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in leaves" :key="item.id">
              <td>{{ item.fullname }}</td>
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
                <button @click="updateStatus(item.id, 'อนุมัติ')" class="btn btn-sm btn-success me-1">อนุมัติ</button>
                <button @click="updateStatus(item.id, 'ไม่อนุมัติ')" class="btn btn-sm btn-warning me-1">ไม่อนุมัติ</button>
                <button @click="deleteLeave(item.id)" class="btn btn-sm btn-danger">ลบ</button>
              </td>
            </tr>
            <tr v-if="leaves.length === 0">
              <td colspan="7" class="text-center text-muted">ไม่มีรายการใบลาในระบบ</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const leaves = ref([]);

const fetchAllLeaves = async () => {
  const res = await fetch('http://localhost/leave_system/api/leaves.php?role=admin');
  leaves.value = await res.json();
};

const updateStatus = async (id, status) => {
  const res = await fetch('http://localhost/leave_system/api/update_status.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id, status })
  });
  const data = await res.json();
  alert(data.message);
  fetchAllLeaves();
};

const deleteLeave = async (id) => {
  if (!confirm('ยืนยันการลบรายการใบลานี้?')) return;
  const res = await fetch(`http://localhost/leave_system/api/leaves.php?id=${id}`, {
    method: 'DELETE'
  });
  const data = await res.json();
  alert(data.message);
  fetchAllLeaves();
};

onMounted(fetchAllLeaves);
</script>