
import { lazy, Suspense, useEffect, useState } from 'react'

import api, { setUnauthorizedHandler } from './services/api'

// Layout
import MainLayout from './components/layout/MainLayout'

// Authentication
const Login = lazy(() => import('./features/auth/Login'))
const Register = lazy(() => import('./features/auth/Register'))

// Features
const Departments = lazy(() => import('./features/departments/Departments'))
const Doctors = lazy(() => import('./features/doctors/Doctors'))
const Patients = lazy(() => import('./features/patients/Patients'))
const Appointments = lazy(() => import('./features/appointments/Appointments'))
const HospitalSettings = lazy(() => import('./features/settings/HospitalSettings'))
const Dashboard = lazy(() => import('./features/dashboard/Dashboard'))

// Other pages
const Profile = lazy(() => import('./Profile'))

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

function PageLoader() {
  return (
    <div className="flex min-h-[200px] items-center justify-center">
      <div className="text-center">
        <div className="mx-auto h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent" />

        <p className="mt-3 text-sm text-gray-500">
          Loading page...
        </p>
      </div>
    </div>
  )
}

function App() {
  const [initialSession] = useState(getStoredSession)

  const [isLoggedIn, setIsLoggedIn] = useState(initialSession.isLoggedIn)
  const [user, setUser] = useState(initialSession.user)

  const [showRegister, setShowRegister] = useState(false)
  const [currentPage, setCurrentPage] = useState('dashboard')

  const [dashboardData, setDashboardData] = useState(null)
  const [dashboardLoading, setDashboardLoading] = useState(
    initialSession.isLoggedIn
  )

  /*
  * Handle expired authentication sessions globally.
  */
  useEffect(() => {
    setUnauthorizedHandler(() => {
      localStorage.removeItem('token')
      localStorage.removeItem('user')

      setUser(null)
      setDashboardData(null)
      setDashboardLoading(false)
      setIsLoggedIn(false)
      setShowRegister(false)
      setCurrentPage('dashboard')
    })

    return () => {
      setUnauthorizedHandler(null)
    }
  }, [])

  /*
   * Restore login session after page reload.
   */
  // useEffect(() => {
  //   const token = localStorage.getItem('token')
  //   const storedUser = localStorage.getItem('user')

  //   if (token && storedUser) {
  //     try {
  //       const parsedUser = JSON.parse(storedUser)

  //       setUser(parsedUser)
  //       setIsLoggedIn(true)
  //     } catch (error) {
  //       console.error('Unable to restore user session:', error)

  //       localStorage.removeItem('token')
  //       localStorage.removeItem('user')
  //     }
  //   }

  //   setDashboardLoading(false)
  // }, [])

  /*
   * Fetch dashboard data after login.
   * Uses the shared API service.
   */
  useEffect(() => {
    if (!isLoggedIn) {
      return
    }

    let cancelled = false

    async function fetchDashboard() {
      setDashboardLoading(true)

      try {
        const response = await api.get('/dashboard')

        if (cancelled) return

        if (response?.success) {
          setDashboardData(response.data)

          if (response.data?.user) {
            setUser(response.data.user)

            localStorage.setItem(
              'user',
              JSON.stringify(response.data.user)
            )
          }
        }
      } catch (error) {
        if (!cancelled) {
          console.error('Dashboard error:', error)
        }
      } finally {
        if (!cancelled) {
          setDashboardLoading(false)
        }
      }
    }

    fetchDashboard()

    return () => {
      cancelled = true
    }
  }, [isLoggedIn])

  /*
   * Login.
   */
  function handleLogin() {
    const storedUser = localStorage.getItem('user')

    if (storedUser) {
      try {
        setUser(JSON.parse(storedUser))
      } catch (error) {
        console.error('Unable to read stored user:', error)
      }
    }

    setCurrentPage('dashboard')
    setIsLoggedIn(true)
  }

  /*
   * Logout.
   * The local session is cleared even if the API request fails.
   */
  async function handleLogout() {
    try {
      if (localStorage.getItem('token')) {
        await api.post('/auth/logout', {})
      }
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      localStorage.removeItem('token')
      localStorage.removeItem('user')

      setUser(null)
      setDashboardData(null)
      setDashboardLoading(false)
      setIsLoggedIn(false)
      setShowRegister(false)
      setCurrentPage('dashboard')
    }
  }

  /*
   * Registration completed.
   */
  function handleRegister() {
    const storedUser = localStorage.getItem('user')

    if (storedUser) {
      try {
        setUser(JSON.parse(storedUser))
      } catch (error) {
        console.error('Unable to read stored user:', error)
      }
    }

    setShowRegister(false)
    setCurrentPage('dashboard')
    setIsLoggedIn(true)
  }

  /*
   * Page titles.
   */
  const pageTitles = {
    dashboard: 'Dashboard',
    departments: 'Departments',
    doctors: 'Doctors',
    patients: 'Patients',
    appointments: 'Appointments',
    'hospital-settings': 'Hospital Settings',
    profile: 'My Profile',
  }

  /*
   * Show login or registration when logged out.
   */
  if (!isLoggedIn) {
    if (showRegister) {
      return (
        <Suspense fallback={<PageLoader />}>
          <Register
            onRegister={handleRegister}
            onLogin={() => setShowRegister(false)}
          />
        </Suspense>
      )
    }

    return (
      <Suspense fallback={<PageLoader />}>
        <Login
          onLogin={handleLogin}
          onRegister={() => setShowRegister(true)}
        />
      </Suspense>
    )
  }

  /*
   * Main application layout and page rendering.
   */
  return (
    <MainLayout
      currentPage={currentPage}
      setCurrentPage={setCurrentPage}
      user={user}
      pageTitle={pageTitles[currentPage]}
      onLogout={handleLogout}
    >
      <Suspense fallback={<PageLoader />}>
        {/* Dashboard */}
        {currentPage === 'dashboard' && (
          <Dashboard
            user={user}
            dashboardData={dashboardData}
            dashboardLoading={dashboardLoading}
          />
        )}

        {/* Departments */}
        {currentPage === 'departments' && <Departments />}

        {/* Doctors */}
        {currentPage === 'doctors' && <Doctors />}

        {/* Patients */}
        {currentPage === 'patients' && <Patients />}

        {/* Appointments */}
        {currentPage === 'appointments' && <Appointments />}

        {/* Hospital Settings */}
        {currentPage === 'hospital-settings' && user?.role === 'admin' && (
          <HospitalSettings />
        )}

        {/* Profile */}
        {currentPage === 'profile' && <Profile />}
      </Suspense>
    </MainLayout>
  )
}

export default App
