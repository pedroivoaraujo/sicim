import { computed, ref } from 'vue'

const API_BASE = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'
const TOKEN_KEY = 'sicim_sanctum_token'

const token = ref(typeof window !== 'undefined' ? window.localStorage.getItem(TOKEN_KEY) || '' : '')
const user = ref(null)
const authChecked = ref(false)

function setSession(newToken, newUser) {
  token.value = newToken
  user.value = newUser
  if (typeof window !== 'undefined') {
    window.localStorage.setItem(TOKEN_KEY, newToken)
  }
}

function clearSession() {
  token.value = ''
  user.value = null
  if (typeof window !== 'undefined') {
    window.localStorage.removeItem(TOKEN_KEY)
  }
}

export function useAuth() {
  const isAuthenticated = computed(() => Boolean(token.value && user.value))

  async function fetchUser() {
    if (!token.value) {
      user.value = null
      authChecked.value = true
      return null
    }

    try {
      const response = await fetch(`${API_BASE}/auth/me`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      })

      if (!response.ok) {
        clearSession()
        authChecked.value = true
        return null
      }

      const data = await response.json()
      user.value = data.user
      authChecked.value = true
      return data.user
    } catch {
      authChecked.value = true
      return null
    }
  }

  async function ensureAuthChecked() {
    if (!authChecked.value) {
      await fetchUser()
    }
  }

  async function login(email, password) {
    const response = await fetch(`${API_BASE}/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({ email, password }),
    })

    const data = await response.json().catch(() => ({}))

    if (!response.ok) {
      const firstValidationError = data?.errors
        ? Object.values(data.errors).flat()[0]
        : null
      throw new Error(
        firstValidationError || data?.message || 'Não foi possível realizar a autenticação.',
      )
    }

    setSession(data.token, data.user)
    authChecked.value = true
    return data.user
  }

  async function logout() {
    if (token.value) {
      try {
        await fetch(`${API_BASE}/auth/logout`, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            Authorization: `Bearer ${token.value}`,
          },
        })
      } catch {
        // Mesmo em falha de rede, encerramos a sessão local
      }
    }

    clearSession()
    authChecked.value = true
  }

  return {
    token,
    user,
    isAuthenticated,
    login,
    logout,
    fetchUser,
    ensureAuthChecked,
  }
}
