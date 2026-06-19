import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom'
import Dashboard from './pages/Dashboard'
import Profile from './pages/Profile'
import Badges from './pages/Badges'
import Certificates from './pages/Certificates'
import AdminDashboard from './pages/AdminDashboard'
import AdminMembers from './pages/AdminMembers'
import AdminBadges from './pages/AdminBadges'
import AdminCertificates from './pages/AdminCertificates'
import AdminSettings from './pages/AdminSettings'
import NotFound from './pages/NotFound'
import Login from './pages/Login'
import Register from './pages/Register'
import Welcome from './pages/Welcome'
import ForgotPassword from './pages/ForgotPassword'
import ResetPassword from './pages/ResetPassword'
import UserLayout from './layouts/UserLayout'
import AdminLayout from './layouts/AdminLayout'
import { AuthProvider } from './context/AuthContext'
import RouteTransitionLoader from './components/RouteTransitionLoader'

export default function App() {
    return (
        <AuthProvider>
            <BrowserRouter>
                <RouteTransitionLoader />
                <Routes>
                    {/* Public Routes */}
                    <Route path="/" element={<Welcome />} />
                    <Route path="/login" element={<Login />} />
                    <Route path="/register" element={<Register />} />
                    <Route path="/forgot-password" element={<ForgotPassword />} />
                    <Route path="/reset-password/:token" element={<ResetPassword />} />

                    {/* Authenticated User Routes */}
                    <Route path="/dashboard" element={
                        <UserLayout>
                            <Dashboard />
                        </UserLayout>
                    } />
                    <Route path="/badges" element={
                        <UserLayout>
                            <Badges />
                        </UserLayout>
                    } />
                    <Route path="/certificates" element={
                        <UserLayout>
                            <Certificates />
                        </UserLayout>
                    } />
                    <Route path="/profile" element={
                        <UserLayout>
                            <Profile />
                        </UserLayout>
                    } />

                    {/* Admin Routes */}
                    <Route path="/admin" element={
                        <AdminLayout>
                            <AdminDashboard />
                        </AdminLayout>
                    } />
                    <Route path="/admin/members" element={
                        <AdminLayout>
                            <AdminMembers />
                        </AdminLayout>
                    } />
                    <Route path="/admin/badges" element={
                        <AdminLayout>
                            <AdminBadges />
                        </AdminLayout>
                    } />
                    <Route path="/admin/certificates" element={
                        <AdminLayout>
                            <AdminCertificates />
                        </AdminLayout>
                    } />
                    <Route path="/admin/settings" element={
                        <AdminLayout>
                            <AdminSettings />
                        </AdminLayout>
                    } />

                    {/* 404 - Must be last */}
                    <Route path="*" element={<NotFound />} />
                </Routes>
            </BrowserRouter>
        </AuthProvider>
    )
}
