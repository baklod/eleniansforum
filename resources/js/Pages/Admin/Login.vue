<template>
    <div class="login-page">
        <div class="login-container">
            <!-- Header -->
            <div class="login-header">
                <h1 class="logo-text">Elenians</h1>
                <p class="login-subtitle">Admin panel · Restricted access</p>
            </div>

            <!-- Global Error Banner -->
            <div v-if="Object.keys(form.errors).length > 0" class="error-banner">
                <span class="error-dot">&bull;</span>
                <span class="error-text" v-if="form.errors.email">{{ form.errors.email }}</span>
                <span class="error-text" v-else-if="form.errors.password">{{ form.errors.password }}</span>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="login-form">
                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <input 
                        id="email"
                        v-model="form.email" 
                        type="email" 
                        class="form-input"
                        placeholder="admin@elenians.com"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        id="password"
                        v-model="form.password" 
                        type="password" 
                        class="form-input"
                        placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                        required
                    >
                </div>

                <button 
                    type="submit" 
                    class="login-btn"
                    :disabled="form.processing"
                >
                    {{ form.processing ? 'Signing in...' : 'Sign in to admin panel' }}
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p class="footer-text">Only authorized administrators can access this page.</p>
                <Link href="/" class="back-link">
                    &larr; Back to Forum
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: false
});

const submit = () => {
    form.post('/admin/login');
};
</script>

<style scoped>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9fafb;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    padding: 20px;
}

/* Login Container */
.login-container {
    width: 100%;
    max-width: 420px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 40px 32px;
}

/* Header */
.login-header {
    text-align: center;
    margin-bottom: 28px;
}

.logo-text {
    font-size: 1.5rem;
    font-weight: 500;
    color: #111827;
    margin-bottom: 6px;
    letter-spacing: -0.01em;
}

.login-subtitle {
    font-size: 0.875rem;
    color: #6b7280;
}

/* Error Banner */
.error-banner {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    padding: 10px 14px;
    border-radius: 6px;
    margin-bottom: 24px;
}

.error-dot {
    font-size: 1.25rem;
    line-height: 0;
    position: relative;
    top: -1px;
}

.error-text {
    font-size: 0.875rem;
}

/* Form */
.login-form {
    margin-bottom: 24px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 8px;
}

.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    color: #111827;
    background: #ffffff;
    transition: all 0.2s ease;
}

.form-input:focus {
    outline: none;
    border-color: #9ca3af;
    box-shadow: 0 0 0 1px #9ca3af;
}

/* Login Button */
.login-btn {
    width: 100%;
    padding: 12px;
    background: #ffffff;
    color: #111827;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.9375rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
    margin-top: 8px;
}

.login-btn:hover:not(:disabled) {
    background: #f9fafb;
}

.login-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

/* Footer */
.login-footer {
    text-align: center;
}

.footer-text {
    font-size: 0.8125rem;
    color: #6b7280;
    margin-bottom: 12px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.15s ease;
}

.back-link:hover {
    color: #111827;
}
</style>
