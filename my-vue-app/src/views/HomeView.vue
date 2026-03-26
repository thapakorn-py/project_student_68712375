<template>
  <div class="home">
    <div class="hero-section">
      <div class="hero-content">
        <img class="hero-image" src="/image.jpg" alt="Student Info" />
        <h1 class="hero-title">Big Black Chicken</h1>
        <p class="hero-description">
          ระบบจัดการข้อมูลนักเรียนแบบออนไลน์ ออกแบบและปรับแต่งเพื่อให้ใช้งานง่าย
          มีความเร็ว และเชื่อถือได้สำหรับการจัดการศูนย์กลางข้อมูลนักเรียน
        </p>
        <div class="hero-buttons">
          <router-link to="/students" class="btn btn-primary btn-lg">ดูข้อมูลนักเรียน</router-link>
          <router-link to="/add-student" class="btn btn-success btn-lg">เพิ่มนักเรียนใหม่</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()
</script>

<style scoped>
.home {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
}

.hero-section {
  width: 100%;
  max-width: 800px;
  text-align: center;
}

.hero-content {
  background: rgba(255, 255, 255, 0.95);
  padding: 50px 40px;
  border-radius: 20px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideIn 0.6s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.hero-image {
  width: 200px;
  height: 200px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 30px;
  border: 5px solid #667eea;
  box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
  animation: bounce 0.8s ease-in-out infinite alternate;
}

@keyframes bounce {
  from {
    transform: translateY(0);
  }
  to {
    transform: translateY(-10px);
  }
}

.hero-title {
  font-size: 3rem;
  font-weight: bold;
  color: #2c3e50;
  margin-bottom: 20px;
  letter-spacing: 1px;
}

.hero-description {
  font-size: 1.1rem;
  color: #555;
  line-height: 1.8;
  margin-bottom: 40px;
}

.hero-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn {
  padding: 15px 40px;
  font-size: 1.1rem;
  font-weight: 600;
  border-radius: 10px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 35px rgba(102, 126, 234, 0.6);
}

.btn-success {
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
  color: #fff;
  box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
}

.btn-success:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 35px rgba(40, 167, 69, 0.6);
}

.btn-lg {
  min-width: 200px;
}

@media (max-width: 768px) {
  .hero-content {
    padding: 30px 20px;
  }

  .hero-image {
    width: 150px;
    height: 150px;
  }

  .hero-title {
    font-size: 2rem;
  }

  .hero-description {
    font-size: 1rem;
  }

  .hero-buttons {
    flex-direction: column;
  }

  .btn-lg {
    width: 100%;
    min-width: auto;
  }
}
</style>



