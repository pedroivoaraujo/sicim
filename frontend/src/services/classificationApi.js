import { useAuth } from '@/stores/auth'

const API_BASE = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'

async function request(path, options = {}) {
  const { token } = useAuth()
  const headers = {
    Accept: 'application/json',
    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
    ...(token.value ? { Authorization: `Bearer ${token.value}` } : {}),
    ...options.headers,
  }

  const response = await fetch(`${API_BASE}${path}`, {
    ...options,
    headers,
  })

  const data = await response.json().catch(() => ({}))

  if (!response.ok) {
    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null
    throw new Error(firstError || data?.message || 'Erro ao comunicar com o servidor.')
  }

  return data
}

export function listLevels({ parentId = null, search = '' } = {}) {
  const params = new URLSearchParams()
  if (search) {
    params.set('search', search)
  } else if (parentId !== null) {
    params.set('parent_id', String(parentId))
  }
  const qs = params.toString()
  return request(`/classification/levels${qs ? `?${qs}` : ''}`)
}

export function getLevelDetail(levelId) {
  return request(`/classification/levels/${levelId}`)
}

export function getNextLevelCode(parentId = null) {
  const qs = parentId !== null ? `?parent_id=${encodeURIComponent(String(parentId))}` : ''
  return request(`/admin/classification/levels/next-code${qs}`)
}

export function createLevel(payload) {
  return request('/admin/classification/levels', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export function updateLevel(levelId, payload) {
  return request(`/admin/classification/levels/${levelId}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
}

export function deleteLevel(levelId) {
  return request(`/admin/classification/levels/${levelId}`, {
    method: 'DELETE',
  })
}

export function createSuffix(payload) {
  return request('/admin/classification/suffixes', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export function updateSuffix(suffixId, payload) {
  return request(`/admin/classification/suffixes/${suffixId}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
}

export function deleteSuffix(suffixId) {
  return request(`/admin/classification/suffixes/${suffixId}`, {
    method: 'DELETE',
  })
}
