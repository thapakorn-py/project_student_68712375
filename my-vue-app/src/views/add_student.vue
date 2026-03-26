<template>
  <div class="container mt-4">
    <h2 class="mb-3">เพิ่มนักเรียนใหม่</h2>

    <!-- Live Preview at Top -->
    <div class="live-preview-box mb-4">
      <div class="live-preview-header">📋 ข้อมูลที่กำลังพิมพ์</div>
      <div class="live-preview-content">
        <div class="live-item">
          <span class="live-label">ชื่อ:</span>
          <span class="live-display text-primary">{{ form.firstName || '...' }}</span>
        </div>
        <div class="live-item">
          <span class="live-label">นามสกุล:</span>
          <span class="live-display text-primary">{{ form.lastName || '...' }}</span>
        </div>
        <div class="live-item">
          <span class="live-label">โทรศัพท์:</span>
          <span class="live-display text-primary">{{ form.phone || '...' }}</span>
        </div>
        <div class="live-item">
          <span class="live-label">อีเมล:</span>
          <span class="live-display text-primary">{{ form.email || '...' }}</span>
        </div>
        <div class="live-item">
          <span class="live-label">สาขา:</span>
          <span class="live-display text-primary">{{ form.faculty || '...' }}</span>
        </div>
      </div>
    </div>

    <form @submit.prevent="addStudent" class="p-3 border rounded bg-white">
      <div class="row g-2">
        <div class="col-md-3">
          <label class="form-label">ชื่อ</label>
          <input v-model="form.firstName" class="form-control" required />
        </div>
        <div class="col-md-3">
          <label class="form-label">นามสกุล</label>
          <input v-model="form.lastName" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">โทรศัพท์</label>
          <input v-model="form.phone" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">อีเมล</label>
          <input type="email" v-model="form.email" class="form-control" required />
        </div>
        <div class="col-md-2">
          <label class="form-label">สาขา</label>
          <input v-model="form.faculty" class="form-control" required />
        </div>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary" :disabled="loading">เพิ่มนักเรียน</button>
        <button type="button" class="btn btn-secondary ms-2" @click="resetForm">ล้างฟอร์ม</button>
        <router-link to="/students" class="btn btn-outline-primary ms-2">กลับไปดูรายชื่อ</router-link>
      </div>
    </form>

    <div v-if="message" class="alert mt-3" :class="messageType === 'success' ? 'alert-success' : 'alert-danger'">
      {{ message }}
    </div>

    <div v-if="form.firstName || form.lastName || form.phone || form.email || form.faculty" class="preview-section mt-5">
      <h3>ตัวอย่างข้อมูล</h3>
      <div class="preview-card">
        <div class="preview-item">
          <span class="preview-label">ชื่อ:</span>
          <span class="preview-value">{{ form.firstName || '(ยังไม่ได้กรอก)' }}</span>
        </div>
        <div class="preview-item">
          <span class="preview-label">นามสกุล:</span>
          <span class="preview-value">{{ form.lastName || '(ยังไม่ได้กรอก)' }}</span>
        </div>
        <div class="preview-item">
          <span class="preview-label">โทรศัพท์:</span>
          <span class="preview-value">{{ form.phone || '(ยังไม่ได้กรอก)' }}</span>
        </div>
        <div class="preview-item">
          <span class="preview-label">อีเมล:</span>
          <span class="preview-value">{{ form.email || '(ยังไม่ได้กรอก)' }}</span>
        </div>
        <div class="preview-item">
          <span class="preview-label">สาขา:</span>
          <span class="preview-value">{{ form.faculty || '(ยังไม่ได้กรอก)' }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const loading = ref(false)
const message = ref('')
const messageType = ref('')

const form = reactive({
  firstName: '',
  lastName: '',
  phone: '',
  email: '',
  faculty: ''
})

const apiBase = 'http://localhost/project_student_68712375/my-vue-app/php.api'

const resetForm = () => {
  form.firstName = ''
  form.lastName = ''
  form.phone = ''
  form.email = ''
  form.faculty = ''
}

const addStudent = async () => {
  if (!form.firstName || !form.lastName || !form.phone || !form.email || !form.faculty) {
    message.value = 'กรุณากรอกข้อมูลให้ครบถ้วน'
    messageType.value = 'danger'
    return
  }

  loading.value = true
  message.value = ''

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

    message.value = 'เพิ่มนักเรียนสำเร็จ!'
    messageType.value = 'success'
    resetForm()

    // Optional: redirect after success
    // setTimeout(() => router.push('/students'), 2000)
  } catch (err) {
    message.value = 'เพิ่มข้อมูลไม่สำเร็จ: ' + err.message
    messageType.value = 'danger'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
}

h2 {
  color: #2c3e50;
  font-weight: bold;
  margin-bottom: 30px;
  text-align: center;
  font-size: 2rem;
  letter-spacing: 0.5px;
}

form {
  background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
  padding: 30px !important;
  border: none !important;
  border-radius: 12px !important;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

form:hover {
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.form-label {
  font-weight: 600;
  color: #495057;
  margin-bottom: 8px;
  display: block;
  font-size: 0.95rem;
  letter-spacing: 0.3px;
}

.form-control {
  border: 2px solid #e9ecef;
  border-radius: 8px;
  padding: 12px 15px;
  font-size: 0.95rem;
  transition: all 0.3s ease;
  background-color: #fff;
}

.form-control:focus {
  border-color: #007bff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
  transform: translateY(-2px);
  background-color: #fff;
}

.form-control::placeholder {
  color: #adb5bd;
}

.row {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
  align-items: flex-end;
}

.col-md-3,
.col-md-2 {
  display: flex;
  flex-direction: column;
  flex: 1;
  min-width: 150px;
}

.mt-3 {
  margin-top: 25px !important;
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 24px;
  font-weight: 600;
  border-radius: 8px;
  transition: all 0.3s ease;
  letter-spacing: 0.5px;
  border: none;
  cursor: pointer;
  min-width: 120px;
}

.btn-primary {
  background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
  color: #fff;
  box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

.btn-primary:hover:not(:disabled) {
  background: linear-gradient(135deg, #0056b3 0%, #003d82 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(0, 123, 255, 0.4);
}

.btn-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-secondary {
  background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
  color: #fff;
  box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
}

.btn-secondary:hover {
  background: linear-gradient(135deg, #5a6268 0%, #4e555b 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(108, 117, 125, 0.4);
}

.btn-outline-primary {
  border: 2px solid #007bff;
  color: #007bff;
  background-color: transparent;
  box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
}

.btn-outline-primary:hover {
  background-color: #007bff;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(0, 123, 255, 0.4);
}

.alert {
  border-radius: 8px;
  border: none;
  padding: 15px;
  font-weight: 500;
  animation: slideIn 0.3s ease;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.alert-success {
  background-color: #d4edda;
  color: #155724;
  border-left: 4px solid #28a745;
}

.alert-danger {
  background-color: #f8d7da;
  color: #721c24;
  border-left: 4px solid #dc3545;
}

.preview-section {
  background: linear-gradient(135deg, #f0f7ff 0%, #f5f9ff 100%);
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 123, 255, 0.15);
  border: 2px solid rgba(0, 123, 255, 0.2);
}

.preview-section h3 {
  color: #007bff;
  font-weight: bold;
  margin-bottom: 20px;
  font-size: 1.5rem;
  letter-spacing: 0.5px;
}

.preview-card {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.preview-item {
  display: flex;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f0f0f0;
  animation: fadeIn 0.3s ease;
}

.preview-item:last-child {
  border-bottom: none;
}

.preview-label {
  font-weight: 600;
  color: #495057;
  min-width: 100px;
  font-size: 0.95rem;
}

.preview-value {
  flex: 1;
  color: #2c3e50;
  font-size: 0.95rem;
  padding-left: 15px;
  word-break: break-word;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.live-preview-box {
  background: linear-gradient(135deg, #fff5e6 0%, #fff9f0 100%);
  border: 2px solid #ffc107;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2);
  animation: slideDown 0.4s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.live-preview-header {
  background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
  color: #fff;
  padding: 12px 20px;
  font-weight: bold;
  font-size: 1rem;
  letter-spacing: 0.5px;
}

.live-preview-content {
  padding: 20px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}

.live-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  background: rgba(255, 255, 255, 0.8);
  border-radius: 8px;
  border-left: 4px solid #ffc107;
}

.live-label {
  font-weight: 600;
  color: #666;
  min-width: 70px;
  font-size: 0.9rem;
}

.live-display {
  font-weight: 500;
  font-size: 0.95rem;
  word-break: break-all;
  flex: 1;
}

.text-primary {
  color: #007bff;
}

@media (max-width: 768px) {
  h2 {
    font-size: 1.5rem;
    margin-bottom: 20px;
  }

  .live-preview-box {
    margin-bottom: 20px !important;
  }

  .live-preview-content {
    grid-template-columns: 1fr;
    gap: 10px;
    padding: 15px;
  }

  .live-item {
    flex-direction: column;
    align-items: flex-start;
  }

  .live-label {
    min-width: auto;
  }

  form {
    padding: 20px !important;
  }

  .col-md-3,
  .col-md-2 {
    flex: 1 1 100%;
    min-width: auto;
  }

  .row {
    gap: 10px;
  }

  .mt-3 {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }

  .preview-section {
    padding: 20px;
    margin-top: 30px !important;
  }

  .preview-section h3 {
    font-size: 1.2rem;
    margin-bottom: 15px;
  }

  .preview-card {
    padding: 15px;
  }

  .preview-item {
    flex-direction: column;
    align-items: flex-start;
    padding: 10px 0;
  }

  .preview-label {
    min-width: auto;
    margin-bottom: 5px;
  }

  .preview-value {
    padding-left: 0;
  }
}
</style>