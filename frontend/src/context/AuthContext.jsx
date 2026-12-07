import { useState } from 'react'
import { AuthContext } from './auth-context'

function getStoredSession() {
  const token = localStorage.getItem('token')
  const storedUser = localStorage.getItem('user')

  if (!token || !storedUser) {
    return { user: null, isLoggedIn: false }
  }

  try {
    return {
      user: JSON.parse(storedUser),
      isLoggedIn: true,
    }
  } catch (error) {
    console.error('Unable to restore user session:', error)

    localStorage.removeItem('token')
    localStorage.removeItem('user')

    return { user: null, isLoggedIn: false }
  }
}

export function AuthProvider({ children }) {
  const [initialSession] = useState(getStoredSession)

  const [user, setUser] = useState(initialSession.user)
  const [isLoggedIn, setIsLoggedIn] = useState(initialSession.isLoggedIn)
  const [authLoading] = useState(false)

  const login = (userData) => {
    setUser(userData)
    setIsLoggedIn(true)
  }

  const logout = () => {
    localStorage.removeItem('token')
    localStorage.removeItem('user')

    setUser(null)
    setIsLoggedIn(false)
  }

  const value = {
    user,
    setUser,
    isLoggedIn,
    authLoading,
    login,
    logout,
  }

  return (
    <AuthContext.Provider value={value}>
      {children}
    </AuthContext.Provider>
  )
}

export default AuthProvider