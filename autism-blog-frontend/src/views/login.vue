<template>
  <div class="login-page">
    <div class="login-form">
      <h2>Connexion</h2>
      <form @submit.prevent="login">
        <input v-model="email" type="email" placeholder="Email" required />
        <input v-model="password" type="password" placeholder="Mot de passe" required />
        <button type="submit">Se connecter</button>
      </form>
      <p class="register-link">
       Vous n'avez pas de compte ? Inscrivez-vous <br><router-link to="/register">Créer un compte</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const email = ref('')
const password = ref('')

const login = async () => {
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/login', {
      email: email.value,
      password: password.value,
    })

    const token = response.data.access_token
    localStorage.setItem('token', token)

    alert('Vous êtes connecté avec succès !"')
    router.push('/home')
  } catch (error) {
    alert('Erreur lors de la connexion')
    console.error(error)
  }
}
</script>

<style scoped>
.login-page {
  height: 100vh;
  background-image: url('/back1.jfif');
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: center;
  justify-content: flex-end; /* 👈 Align form to the right */
  padding-right: 5%;         /* 👈 Optional spacing from the right edge */
}
.login-form {
  background-color: rgba(255, 255, 255, 0.9);
  padding: 2rem;
  border-radius: 10px;
  width: 300px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
  text-align: center;
}

.login-form h2 {
  margin-bottom: 1rem;
}

.login-form input {
  width: 100%;
  padding: 0.5rem;
  margin: 0.5rem 0;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.login-form button {
  width: 100%;
  padding: 0.7rem;
  background-color: #4c93af;
  border: none;
  color: white;
  border-radius: 5px;
  cursor: pointer;
  margin-top: 1rem;
}

.login-form button:hover {
  background-color:  #4c93af;
}

.register-link {
  margin-top: 1rem;
  font-size: 0.9rem;
}
.register-link a {
  color:  #4c93af;
  text-decoration: none;
}
</style>
