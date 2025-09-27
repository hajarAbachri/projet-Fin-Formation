<template>
  <div class="register-page">
    <div class="register-form">
      <h2>Créer un compte</h2>
      <form @submit.prevent="register">
        <input v-model="name" type="text" placeholder="Nom complet" required />
        <input v-model="email" type="email" placeholder="Adresse e-mail" required />
        <input v-model="password" type="password" placeholder="Mot de passe" required />
        <input v-model="passwordConfirmation" type="password" placeholder="Confirmer le mot de passe" required />
        <button type="submit">Soumettre</button>
      </form>
      <p class="login-link">
       Vous avez déjà un compte ?<router-link to="/">Se connecter</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const router = useRouter()

const register = async () => {
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value
    })

    const token = response.data.access_token
    localStorage.setItem('token', token)

    alert('Inscription réussie ! Veuillez vous connecter')
    router.push('/') 
  } catch (error) {
    alert("Une erreur s'est produite lors de l'inscription")
    console.error(error)
  }
}
</script>

<style scoped>
.register-page {
  height: 100vh;
  background-image: url('/back1.jfif');
  background-size: cover;
  background-position: center;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  padding: 0 2rem;
}

.register-form {
  background-color: rgba(255, 255, 255, 0.9);
  padding: 2rem;
  border-radius: 10px;
  width: 320px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
  text-align: center;
}

.register-form h2 {
  margin-bottom: 1rem;
}

.register-form input {
  width: 100%;
  padding: 0.5rem;
  margin: 0.5rem 0;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.register-form button {
  width: 100%;
  padding: 0.7rem;
  background-color: #007bff;
  border: none;
  color: white;
  border-radius: 5px;
  cursor: pointer;
  margin-top: 1rem;
}

.register-form button:hover {
  background-color: #0056b3;
}

.login-link {
  margin-top: 1rem;
  font-size: 0.9rem;
}

.login-link a {
  color: #007bff;
  text-decoration: none;
}
</style>
