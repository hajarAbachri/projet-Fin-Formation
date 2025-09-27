<template>
  <div>
    <!-- Navigation -->
    <nav class="navbar">
      <a href="/Home">
        <img src="../assets/logo2.jfif" alt="Logo" class="logo" />
      </a>
      <!-- Menu utilisateur -->
      <div class="user-menu">
        <div class="user-icon" @click="toggleUserMenu">👤</div>
        <div v-if="showUserMenu" class="dropdown">
          <a href="/profile">Visiter mon profil</a>
          <button @click="logout">Se déconnecter</button>
        </div>
      </div>
    </nav>

    <!-- Liste des blogs -->
    <div class="blog-list">
      <div class="blog-card" v-for="blog in blogs" :key="blog.id">
        <h3>{{ blog.title }}</h3>
        <p>{{ blog.content }}</p>

        <!-- Actions -->
        <div class="actions">
          <button @click="toggleLike(blog)">
            <span v-if="blog.likedByCurrentUser">❤️ Retirer le like</span>
            <span v-else>🤍 J’aime</span>
          </button>
          <!-- <span>{{ blog.likes_count || 0 }} ❤️</span> -->

          <button @click="toggleComments(blog.id)">
            {{ showComments[blog.id] ? 'Cacher les commentaires' : 'Afficher les commentaires' }}
          </button>
        </div>

        <!-- Liste des commentaires -->
        <div v-if="showComments[blog.id] && commentsList[blog.id]?.length">
          <ul>
            <li v-for="comment in commentsList[blog.id]" :key="comment.id">
              🗨️ {{ comment.content }}
            </li>
          </ul>
        </div>

        <!-- Formulaire ajout commentaire -->
        <form @submit.prevent="submitComment(blog.id)">
          <input
            v-model="comments[blog.id]"
            placeholder="Ajouter un commentaire..."
            required
          />
          <button type="submit">Commenter</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const blogs = ref([])
const comments = ref({})
const commentsList = ref({})
const showComments = ref({})
const showUserMenu = ref(false)

// Récupérer les blogs
const fetchBlogs = async () => {
  const token = localStorage.getItem('token')
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/blogs', {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    blogs.value = response.data.map(blog => ({
      ...blog,
      likedByCurrentUser: blog.liked_by_user ?? false,
    }))

    blogs.value.forEach(blog => {
      showComments.value[blog.id] = false
      comments.value[blog.id] = ''
      commentsList.value[blog.id] = []
    })
  } catch (error) {
    console.error('Erreur de chargement des blogs:', error)
  }
}

// Récupérer les commentaires
const fetchComments = async (blogId) => {
  try {
    const res = await axios.get(`http://127.0.0.1:8000/api/blogs/${blogId}/comments`)
    commentsList.value[blogId] = res.data
  } catch (error) {
    console.error('Erreur chargement commentaires:', error)
  }
}

// Afficher/cacher les commentaires
const toggleComments = (blogId) => {
  showComments.value[blogId] = !showComments.value[blogId]
  if (showComments.value[blogId]) fetchComments(blogId)
}

// Ajouter un commentaire
const submitComment = async (blogId) => {
  const token = localStorage.getItem('token')
  const content = comments.value[blogId]

  if (!token || !content) return

  try {
    await axios.post(
      `http://127.0.0.1:8000/api/blogs/${blogId}/comments`,
      { content },
      {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json',
        },
      }
    )
    comments.value[blogId] = ''
    fetchComments(blogId)
  } catch (error) {
    console.error('Erreur commentaire:', error)
  }
}

// Like/unlike
const toggleLike = async (blog) => {
  const token = localStorage.getItem('token')
  if (!token) {
    alert("Vous devez être connecté pour aimer.")
    return
  }

  try {
    const res = await axios.post(
      `http://127.0.0.1:8000/api/blogs/${blog.id}/like`,
      {},
      {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json',
        },
      }
    )

    blog.likedByCurrentUser = !blog.likedByCurrentUser
    //blog.likes_count += blog.likedByCurrentUser ? 1 : -1
  } catch (error) {
    console.error('Erreur like:', error)
  }
}

// Menu utilisateur
const toggleUserMenu = () => {
  showUserMenu.value = !showUserMenu.value
}

const logout = () => {
  localStorage.removeItem('token')
  window.location.href = '/'
}

onMounted(fetchBlogs)
</script>

<style scoped>
/* Navbar */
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

.user-menu {
  position: absolute;
  right: 1rem;
  top: 1rem;
}

.user-icon {
  font-size: 1.8rem;
  cursor: pointer;
}

.dropdown {
  margin-top: 0.5rem;
  background-color: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
  position: absolute;
  right: 0;
  width: 150px;
  z-index: 10;
}

.dropdown a,
.dropdown button {
  display: block;
  width: 100%;
  padding: 10px;
  background: none;
  border: none;
  text-align: left;
  font-size: 0.9rem;
  cursor: pointer;
}

.dropdown a:hover,
.dropdown button:hover {
  background-color: #f0f0f0;
}

/* Blog cards */
.blog-list {
  display: flex;
  flex-direction: column;
  gap: 20px;
  padding: 2rem;
}

.blog-card {
  background: #f7f7f7;
  border-radius: 10px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.blog-card h3 {
  margin: 0 0 10px;
}

.blog-card p {
  margin-bottom: 1rem;
}

.blog-card .actions {
  margin-bottom: 10px;
}

.blog-card button {
  background-color: #007bff;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 5px;
  cursor: pointer;
  margin-right: 10px;
}

.blog-card button:hover {
  background-color: #0056b3;
}

.blog-card input {
  width: 70%;
  padding: 5px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
</style>
