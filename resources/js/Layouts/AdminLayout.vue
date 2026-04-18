<template>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <Link href="/admin/dashboard" class="sidebar-logo">
                    <span class="logo-text">{{ $page.props.siteSettings?.forum_name || 'Elenians' }}</span>
                    <span class="logo-subtext">Admin panel</span>
                </Link>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-group">
                    <span class="group-title">OVERVIEW</span>
                    <Link 
                        href="/admin/dashboard" 
                        class="nav-item"
                        :class="{ active: $page.url === '/admin/dashboard' }"
                    >
                        <LayoutDashboard :size="18" class="nav-icon" />
                        <span class="nav-text">Dashboard</span>
                    </Link>
                </div>

                <div class="nav-group">
                    <span class="group-title">CONTENT</span>
                    <Link 
                        href="/admin/threads" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/threads') }"
                    >
                        <FileText :size="18" class="nav-icon" />
                        <span class="nav-text">Threads</span>
                    </Link>
                    <Link 
                        href="/admin/replies" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/replies') }"
                    >
                        <MessageSquare :size="18" class="nav-icon" />
                        <span class="nav-text">Posts & Replies</span>
                    </Link>
                    <Link 
                        href="/admin/categories" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/categories') }"
                    >
                        <Tags :size="18" class="nav-icon" />
                        <span class="nav-text">Categories</span>
                    </Link>
                </div>

                <div class="nav-group">
                    <span class="group-title">MODERATION</span>
                    <Link 
                        href="/admin/reports" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/reports') }"
                    >
                        <Flag :size="18" class="nav-icon" />
                        <span class="nav-text">
                            Reports
                        </span>
                        <span v-if="pendingReports > 0" class="badge sidebar-badge">{{ pendingReports }}</span>
                    </Link>

                    <Link 
                        href="/admin/banned-devices" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/banned-devices') }"
                    >
                        <ShieldBan :size="18" class="nav-icon" />
                        <span class="nav-text">Banned devices</span>
                    </Link>
                </div>

                <div class="nav-group">
                    <span class="group-title">SYSTEM</span>
                    <Link 
                        href="/admin/settings" 
                        class="nav-item"
                        :class="{ active: $page.url.startsWith('/admin/settings') }"
                    >
                        <Settings :size="18" class="nav-icon" />
                        <span class="nav-text">Settings</span>
                    </Link>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="admin-info">
                    <span class="admin-name">{{ $page.props.auth?.user?.name || 'Admin' }}</span>
                    <span class="admin-email">Super administrator</span>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="main-area">
            <!-- Top Bar -->
            <header class="top-bar">
                <h1 class="page-title">{{ pageTitle }}</h1>
                <div class="top-bar-actions">
                    <slot name="header-actions" />
                    <div class="separator" v-if="$slots['header-actions']"></div>
                    <form @submit.prevent="logout" class="logout-form-top">
                        <button type="submit" class="top-logout-btn">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Flash Messages -->
            <div v-if="$page.props.flash?.success" class="flash-message flash-success">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="flash-message flash-error">
                {{ $page.props.flash.error }}
            </div>

            <!-- Content -->
            <main class="content">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { LayoutDashboard, FileText, MessageSquare, Tags, Flag, ShieldBan, Settings } from 'lucide-vue-next';

const props = defineProps({
    title: {
        type: String,
        default: 'Dashboard'
    }
});

const pageTitle = computed(() => props.title);

const pendingReports = computed(() => {
    // This would typically come from a shared prop
    return 0;
});

const logout = () => {
    router.post('/admin/logout');
};
</script>

<style scoped>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.admin-layout {
    display: flex;
    height: 100vh;
    overflow: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: #f1f5f9;
    color: #1e293b;
}

/* Sidebar */
.sidebar {
    width: 260px;
    background: #f7f6f3;
    color: #1e293b;
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    border-right: 1px solid #e5e5e5;
}

.sidebar-header {
    padding: 20px 20px;
    border-bottom: 1px solid #e5e5e5;
    flex-shrink: 0;
}

.sidebar-logo {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: #111827;
}

.logo-text {
    font-weight: 700;
    font-size: 1.125rem;
    color: #111827;
    line-height: 1.2;
}

.logo-subtext {
    font-size: 0.8rem;
    font-weight: 400;
    color: #6b7280;
    margin-top: 2px;
}

.sidebar-nav {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.nav-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 8px;
}

.group-title {
    font-size: 0.7rem;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 16px 20px 8px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.nav-item:hover {
    background: rgba(0,0,0,0.03);
    color: #111827;
}

.nav-item.active {
    background: #ffffff;
    color: #111827;
    font-weight: 600;
    box-shadow: 0 -1px 0 #e5e5e5, 0 1px 0 #e5e5e5;
}

.nav-icon {
    width: 20px;
    height: 20px;
    text-align: center;
    flex-shrink: 0;
}

.nav-text {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
}

.sidebar-badge {
    background: none;
    color: #ef4444;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0;
    margin-left: auto;
}

.sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid #e5e5e5;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.admin-info {
    margin-bottom: 12px;
}

.admin-name {
    display: block;
    color: #111827;
    font-weight: 700;
    font-size: 0.875rem;
}

.admin-email {
    display: block;
    color: #64748b;
    font-size: 0.75rem;
}

.top-bar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.separator {
    width: 1px;
    height: 24px;
    background-color: #e5e5e5;
    margin: 0 4px;
}

.logout-form-top {
    margin: 0;
}

.top-logout-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 16px;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    background: #fee2e2;
    border: 1px solid #fca5a5;
    color: #dc2626;
}

.top-logout-btn:hover {
    background: #fecaca;
}

/* Main Area */
.main-area {
    flex: 1;
    margin-left: 260px;
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow: hidden;
}

.top-bar {
    background: white;
    padding: 20px 32px;
    border-bottom: 1px solid #e5e5e5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

/* Flash Messages */
.flash-message {
    margin: 20px 32px 0;
    padding: 14px 20px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.875rem;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.flash-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.flash-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* Content */
.content {
    flex: 1;
    padding: 32px;
    overflow-y: auto;
}

/* Responsive */
@media (max-width: 1024px) {
    .sidebar {
        width: 70px;
    }

    .logo-text,
    .nav-text,
    .admin-info,
    .btn-text,
    .back-link {
        display: none;
    }

    .sidebar-header {
        padding: 16px 12px;
        display: flex;
        justify-content: center;
    }

    .nav-item {
        justify-content: center;
        padding: 14px;
    }

    .nav-icon {
        width: auto;
    }

    .logout-btn {
        justify-content: center;
        padding: 14px;
    }

    .main-area {
        margin-left: 70px;
        height: 100vh;
        overflow: hidden;
    }

    .top-bar,
    .content {
        padding: 20px 24px;
    }

    .flash-message {
        margin: 16px 24px 0;
    }
}

@media (max-width: 640px) {
    .sidebar {
        display: none;
    }

    .main-area {
        margin-left: 0;
    }
}
</style>
