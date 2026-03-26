<template>
  <div class="container mt-4">
    <h2 class="mb-3">ข้อมูลนักเรียน</h2>

    <div class="mb-3">
      <input v-model="search" class="form-control" placeholder="ค้นหาด้วยชื่อ นามสกุล หรืออีเมล" />
    </div>

    <div v-if="loading">กำลังโหลด...</div>
    <div v-else-if="error" class="alert alert-danger">{{ error }}</div>

    <table v-else class="table table-striped align-middle bg-white">
      <thead>
        <tr>
          <th>#</th>
          <th>ชื่อ</th>
          <th>นามสกุล</th>
          <th>โทรศัพท์</th>
          <th>อีเมล</th>
          <th>สาขา</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="student in filteredStudents" :key="student.student_id">
          <td>{{ student.student_id }}</td>
          <td>{{ student.first_name }}</td>
          <td>{{ student.last_name }}</td>
          <td>{{ student.phone }}</td>
          <td>{{ student.email }}</td>
          <td>{{ student.faculty }}</td>
          <td>
            <button class="btn btn-danger btn-sm" @click="deleteStudent(student.student_id)">ลบ</button>
          </td>
        </tr>

        <tr v-if="filteredStudents.length === 0">
          <td colspan="7" class="text-center">ไม่มีข้อมูล</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'

const students = ref([])
const loading = ref(true)
const error = ref(null)
const search = ref('')

const form = reactive({
  firstName: '',
  lastName: '',
  phone: '',
  email: '',
  faculty: ''
})

const apiBase = 'http://localhost/project_student_68712375/my-vue-app/php.api'

const fetchStudents = async () => {
  loading.value = true
  error.value = null
  try {
    const res = await fetch(`${apiBase}/show_students.php`)
    const data = await res.json()
    if (Array.isArray(data)) {
      students.value = data
    } else {
      throw new Error(data.error || 'ไม่สามารถรับข้อมูลได้')
    }
  } catch (err) {
    error.value = 'โหลดข้อมูลไม่สำเร็จ: ' + err.message
  } finally {
    loading.value = false
  }
}

const filteredStudents = computed(() => {
  if (!search.value) return students.value
  const q = search.value.toLowerCase()
  return students.value.filter((student) =>
    student.first_name?.toLowerCase().includes(q) ||
    student.last_name?.toLowerCase().includes(q) ||
    student.email?.toLowerCase().includes(q) ||
    student.faculty?.toLowerCase().includes(q)
  )
})

const resetForm = () => {
  form.firstName = ''
  form.lastName = ''
  form.phone = ''
  form.email = ''
  form.faculty = ''
}

const addStudent = async () => {
  if (!form.firstName || !form.lastName || !form.phone || !form.email || !form.faculty) {
    error.value = 'กรุณากรอกข้อมูลให้ครบถ้วน'
    return
  }

  try {
    const res = await fetch(`${apiBase}/add_student.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        first_name: form.firstName,
        last_name: form.lastName,
        phone: form.phone,
        email: form.email,
        faculty: form.faculty
      })
    })
    const data = await res.json()

    if (!data.success) {
      throw new Error(data.error || 'เพิ่มข้อมูลไม่สำเร็จ')
    }

    await fetchStudents()
    resetForm()
  } catch (err) {
    error.value = 'เพิ่มข้อมูลไม่สำเร็จ: ' + err.message
  }
}

const deleteStudent = async (student_id) => {
  if (!confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?')) return

  try {
    const res = await fetch(`${apiBase}/delete_student.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ student_id })
    })
    const data = await res.json()

    if (!data.success) {
      throw new Error(data.error || 'ลบข้อมูลไม่สำเร็จ')
    }

    await fetchStudents()
  } catch (err) {
    error.value = 'ลบข้อมูลไม่สำเร็จ: ' + err.message
  }
}

onMounted(() => {
  fetchStudents()
})
</script>

<style scoped>
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

h2 {
  color: #333;
  font-weight: bold;
  margin-bottom: 20px;
  text-align: center;
}

.form-control {
  border-radius: 8px;
  border: 1px solid #ddd;
  padding: 10px;
  font-size: 16px;
  transition: border-color 0.3s ease;
}

.form-control:focus {
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.table {
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  margin: 0 auto;
}

.table th {
  background-color: #f8f9fa;
  font-weight: bold;
  color: #495057;
  border-bottom: 2px solid #dee2e6;
}

.table td {
  vertical-align: middle;
  padding: 12px;
}

.btn-danger {
  background-color: #dc3545;
  border-color: #dc3545;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-danger:hover {
  background-color: #c82333;
  transform: translateY(-1px);
}

.alert-danger {
  border-radius: 8px;
  border-left: 4px solid #dc3545;
  margin: 20px auto;
  max-width: 100%;
}

.text-center {
  font-style: italic;
  color: #6c757d;
}

/* Centering styles */
.container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: auto;
}

.table-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
}

.table {
  width: 100%;
  max-width: 1200px;
}

.mb-3 {
  width: 100%;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
  margin-bottom: 25px !important;
}

.mb-3 .form-control {
  width: 100%;
  padding: 15px 20px;
  font-size: 18px;
  border: 2px solid #007bff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
  transition: all 0.3s ease;
}

.mb-3 .form-control::placeholder {
  color: #999;
  font-size: 16px;
}

.mb-3 .form-control:focus {
  border-color: #0056b3;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25), 0 4px 12px rgba(0, 123, 255, 0.3);
  transform: scale(1.02);
}
</style>
