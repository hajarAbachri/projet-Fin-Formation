<template>
  <div>
    <!-- Navigation -->
    <nav class="navbar">
      <a href="/Home">
        <img src="../assets/logo2.jfif" alt="Logo" class="logo" />
      </a>
    </nav>

    <!-- Informations de l'utilisateur -->
    <div class="user-info" v-if="user.name">
      <h2>Bienvenue, {{ user.name }} 👋</h2>
      <p>Email : {{ user.email }}</p>
    </div>

    <!-- Ajout d’un nouveau blog -->
    <div class="create-blog">
      <h3>Créer un nouveau blog</h3>
      <form @submit.prevent="createBlog">
        <input v-model="newBlog.title" placeholder="Titre" required />
        <textarea v-model="newBlog.content" placeholder="Contenu" required></textarea>
        <button type="submit">Publier</button>
      </form>
    </div>

    <!-- Liste des blogs de l'utilisateur -->
    <div class="blog-list">
      <h2>Mes blogs</h2>
      <div
        class="blog-card"
        v-for="blog in myBlogs"
        :key="blog.id"
      >
        <div v-if="editedBlog.id === blog.id">
          <input v-model="editedBlog.title" />
          <textarea v-model="editedBlog.content" />
          <button @click="updateBlog(blog.id)">💾 Enregistrer</button>
          <button @click="cancelEdit">❌ Annuler</button>
        </div>
        <div v-else>
          <h3>{{ blog.title }}</h3>
          <p>{{ blog.content }}</p>
          <div class="actions">
            <button @click="editBlog(blog)">✏️ Modifier</button>
            <button @click="deleteBlog(blog.id)">🗑️ Supprimer</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const myBlogs = ref([])
const editedBlog = ref({})
const newBlog = ref({ title: '', content: '' })
const user = ref({}) // 🆕 utilisateur connecté

// Récupérer les blogs du user connecté
const fetchMyBlogs = async () => {
  const token = localStorage.getItem('token')
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/my-blogs', {
      headers: { Authorization: `Bearer ${token}` },
    })
    myBlogs.value = res.data
  } catch (error) {
    console.error('Erreur fetch user blogs:', error)
  }
}

// Récupérer les informations de l'utilisateur connecté
const fetchUser = async () => {
  const token = localStorage.getItem('token')
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/user', {
      headers: { Authorization: `Bearer ${token}` },
    })
    user.value = res.data
  } catch (error) {
    console.error('Erreur fetch user:', error)
  }
}

// Créer un blog
const createBlog = async () => {
  const token = localStorage.getItem('token')
  try {
    await axios.post('http://127.0.0.1:8000/api/blogs', newBlog.value, {
      headers: { Authorization: `Bearer ${token}` },
    })
    newBlog.value = { title: '', content: '' }
    fetchMyBlogs()
  } catch (error) {
    console.error('Erreur création blog:', error)
  }
}

// Modifier un blog
const editBlog = (blog) => {
  editedBlog.value = { ...blog }
}

const cancelEdit = () => {
  editedBlog.value = {}
}

const updateBlog = async (blogId) => {
  const token = localStorage.getItem('token')
  try {
    await axios.put(`http://127.0.0.1:8000/api/blogs/${blogId}`, editedBlog.value, {
      headers: { Authorization: `Bearer ${token}` },
    })
    editedBlog.value = {}
    fetchMyBlogs()
  } catch (error) {
    console.error('Erreur update:', error)
  }
}

// Supprimer un blog
const deleteBlog = async (blogId) => {
  const token = localStorage.getItem('token')
  try {
    await axios.delete(`http://127.0.0.1:8000/api/blogs/${blogId}`, {
      headers: { Authorization: `Bearer ${token}` },
    })
    fetchMyBlogs()
  } catch (error) {
    console.error('Erreur suppression:', error)
  }
}

onMounted(() => {
  fetchMyBlogs()
  fetchUser() // 🆕 appeler au montage
})
</script>

<style scoped>
.navbar {
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f4f3f3;
  padding: 1rem;
  position: relative;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.logo {
  height: 45px;
  width: auto;
}

.user-info {
  background: #e9f5ff;
  padding: 1rem 2rem;
  border-radius: 10px;
  margin: 1rem 2rem;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.create-blog {
  padding: 1.5rem;
  background: #f0f8ff;
  margin: 1rem;
  border-radius: 8px;
}

.create-blog input,
.create-blog textarea {
  width: 100%;
  margin-bottom: 0.5rem;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.create-blog button {
  background-color: #28a745;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 4px;
}

.blog-list {
  padding: 2rem;
}

.blog-card {
  background: #f7f7f7;
  padding: 1rem;
  margin-bottom: 1rem;
  border-radius: 10px;
}

.blog-card .actions {
  margin-top: 10px;
}

.blog-card button {
  margin-right: 10px;
  background-color: #007bff;
  color: white;
  padding: 6px 10px;
  border: none;
  border-radius: 4px;
}

.blog-card button:hover {
  background-color: #0056b3;
}
</style>
