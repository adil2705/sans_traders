import React from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import AdminLogin from './pages/AdminLogin';
import Dashboard from './pages/Dashboard';
import OrderManagement from './pages/OrderManagement';
import ManageUsers from './pages/Users/ManageUsers';
import AddUser from './pages/Users/AddUser';
import EditUser from './pages/Users/EditUser';
import AddProduct from './pages/Products/AddProduct';
import ManageProducts from './pages/Products/ManageProducts';
import ManageCategories from './pages/ManageCategories';
import CreateOrder from './pages/Orders/CreateOrder';


const ProtectedRoute = ({ children }) => {
    const token = localStorage.getItem('admin_token');
    return token ? children : <Navigate to="/login" />;
};

import AdminLayout from './components/AdminLayout';

function App() {
    const token = localStorage.getItem('admin_token');

    return (
        <BrowserRouter>
            <Routes>
                <Route path="/login" element={token ? <Navigate to="/dashboard" /> : <AdminLogin />} />
                <Route
                    path="/dashboard"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <Dashboard />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/orders"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <OrderManagement />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/users/manage"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <ManageUsers />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/users/add"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <AddUser />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/users/edit/:id"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <EditUser />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/products/add"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <AddProduct />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/products/manage"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <ManageProducts />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/categories/manage"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <ManageCategories />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route
                    path="/orders/create"
                    element={
                        <ProtectedRoute>
                            <AdminLayout>
                                <CreateOrder />
                            </AdminLayout>
                        </ProtectedRoute>
                    }
                />
                <Route path="/" element={<Navigate to="/dashboard" />} />
            </Routes>
        </BrowserRouter>
    );
}

export default App;
