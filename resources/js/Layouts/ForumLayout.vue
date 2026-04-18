<template>
    <div class="forum-layout">
        <!-- Mobile top bar -->
        <div class="mobile-topbar">
            <button class="hamburger-btn" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle menu">
                <span class="ham-line"></span>
                <span class="ham-line"></span>
                <span class="ham-line"></span>
            </button>
            <Link href="/" class="mobile-logo">{{ $page.props.siteSettings?.forum_name || 'Elenians' }}</Link>
            <div class="mobile-topbar-actions">
                <Link href="/threads/create" class="mobile-new-btn">
                    <SquarePen :size="15" />
                    New Thread
                </Link>
                <div class="dropdown-wrapper">
                    <button class="mobile-dots-btn" title="More options" @click="showDropdown = !showDropdown">
                        <MoreHorizontal :size="20" />
                    </button>
                    <div v-if="showDropdown" class="dropdown-overlay" @click="showDropdown = false"></div>
                    <div v-if="showDropdown" class="dropdown-menu">
                        <Link href="/about" class="dropdown-item">
                            <Info :size="15" class="item-icon" />
                            About Elenians
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Backdrop -->
        <div v-if="sidebarOpen" class="sidebar-backdrop" @click="sidebarOpen = false"></div>

        <aside class="sidebar" :class="{ 'sidebar-open': sidebarOpen }">
            <div class="sidebar-header">
                <Link href="/" class="logo" @click="sidebarOpen = false">
                    <div class="logo-text">
                        <h2>{{ $page.props.siteSettings?.forum_name || 'Elenians' }}</h2>
                        <span class="logo-subtext">{{ $page.props.siteSettings?.tagline || 'Open community forum' }}</span>
                    </div>
                </Link>
            </div>

            <div class="sidebar-section">
                <h3 class="section-title">DISCOVER</h3>
                <nav class="sidebar-nav">
                    <!-- Announcement Button -->
                    <button v-if="$page.props.siteSettings?.announcement_text" class="nav-btn" @click="showAnnouncementModal = true">
                        <span class="nav-dot" style="background-color: #ec4899;"></span>
                        <span class="nav-label">Announcement</span>
                        <span class="nav-count">1</span>
                    </button>
                    <!-- Nav Links -->
                    <Link href="/?tab=all" class="nav-link" @click="sidebarOpen = false" :class="{ 'active': !$page.url.includes('tab=latest') && !$page.url.includes('tab=trending') && !$page.url.includes('category=') }">
                        <span class="nav-dot dot-blue"></span>
                        <span class="nav-label">All Threads</span>
                        <span class="nav-count">{{ $page.props.allThreadsCount || 0 }}</span>
                    </Link>
                    <Link href="/?tab=latest" class="nav-link" @click="sidebarOpen = false" :class="{ 'active': $page.url.includes('tab=latest') }">
                        <span class="nav-dot dot-green"></span>
                        <span class="nav-label">Latest</span>
                        <span class="nav-count">{{ $page.props.latestThreadsCount || 0 }}</span>
                    </Link>
                    <Link href="/?tab=trending" class="nav-link" @click="sidebarOpen = false" :class="{ 'active': $page.url.includes('tab=trending') }">
                        <span class="nav-dot dot-orange"></span>
                        <span class="nav-label">Trending</span>
                        <span class="nav-count">{{ $page.props.trendingThreadsCount || 0 }}</span>
                    </Link>
                </nav>
            </div>

            <div class="sidebar-section">
                <h3 class="section-title">CATEGORIES</h3>
                <nav class="sidebar-nav">
                    <Link 
                        v-for="(category, index) in $page.props.allCategories" 
                        :key="category.id"
                        :href="`/?category=${category.slug}`" 
                        class="nav-link"
                        @click="sidebarOpen = false"
                        :class="{ 'active': $page.url.includes(`category=${category.slug}`) }"
                    >
                        <span class="nav-dot" :class="getCategoryDotClass(index)"></span>
                        <span class="nav-label">{{ category.name }}</span>
                        <span class="nav-count">{{ category.threads_count || 0 }}</span>
                    </Link>
                </nav>
            </div>
            
            <div style="flex-grow: 1;"></div>
            <div class="sidebar-footer">
                <Link href="/admin/login" class="nav-link" style="color: #6b7280; font-size: 0.8rem;">
                    Admin Access
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Flash Messages -->
            <div v-if="$page.props.flash?.success" class="flash-message flash-success">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="flash-message flash-error">
                {{ $page.props.flash.error }}
            </div>
            <div v-if="$page.props.flash?.message" class="flash-message flash-info">
                {{ $page.props.flash.message }}
            </div>

            <slot />
        </main>

        <!-- Announcement Modal -->
        <div v-if="showAnnouncementModal" class="announcement-modal-overlay" @click.self="showAnnouncementModal = false">
            <div class="announcement-modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Announcement</h2>
                    <button class="modal-close" @click="showAnnouncementModal = false">
                        <X :size="20" />
                    </button>
                </div>
                <div class="modal-body">
                    <p>{{ $page.props.siteSettings?.announcement_text }}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" @click="showAnnouncementModal = false">Got it</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { SquarePen, MoreHorizontal, Info, Megaphone, X } from 'lucide-vue-next';

const page = usePage();
const sidebarOpen = ref(false);
const showDropdown = ref(false);
const showAnnouncementModal = ref(false);

const getCategoryDotClass = (index) => {
    const classes = ['dot-purple', 'dot-blue', 'dot-green', 'dot-orange'];
    return classes[index % classes.length];
};

const handleKeydown = (e) => {
    if (e.key === 'Escape') sidebarOpen.value = false;
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));

watch(() => [page.props.flash?.success, page.props.flash?.error, page.props.flash?.message], () => {
    setTimeout(() => {
        // Clear on next fetch
    }, 5000);
}, { immediate: true });
</script>

<style scoped>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.forum-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    height: 100%;
    background-color: #ffffff;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #111827;
}

/* Sidebar */
.sidebar {
    background-color: #f7f6f3;
    border-right: 1px solid #e5e5e5;
    padding: 24px 0 0 0;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}

.sidebar-header {
    padding: 0 24px 24px 24px;
    border-bottom: 1px solid #e5e5e5;
    margin-bottom: 24px;
}

.logo {
    text-decoration: none;
    color: #111827;
}

.logo-text h2 {
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 4px 0;
}

.logo-subtext {
    font-size: 0.875rem;
    color: #6b7280;
}

.sidebar-section {
    margin-bottom: 24px;
}

.section-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0 0 12px 0;
    padding: 0 24px;
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 8px 24px;
    text-decoration: none;
    color: #374151;
    font-size: 0.9375rem;
    font-weight: 500;
    transition: background 0.15s ease;
    border-left: 3px solid transparent;
}

.nav-link:hover, .nav-btn:hover {
    background-color: rgba(0,0,0,0.03);
}

.nav-link.active {
    background-color: #ffffff;
    border-left-color: #2563eb;
    font-weight: 600;
    color: #111827;
}

.nav-btn {
    display: flex;
    align-items: center;
    padding: 8px 24px;
    width: 100%;
    background: transparent;
    border: none;
    border-left: 3px solid transparent;
    text-align: left;
    color: #374151;
    font-size: 0.9375rem;
    font-weight: 500;
    transition: background 0.15s ease;
    cursor: pointer;
    font-family: inherit;
}

.nav-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    margin-right: 12px;
    flex-shrink: 0;
}

.dot-blue { background-color: #3b82f6; }
.dot-green { background-color: #10b981; }
.dot-orange { background-color: #f59e0b; }
.dot-purple { background-color: #8b5cf6; }

.nav-label {
    flex: 1;
}

.nav-count {
    background-color: #ffffff;
    border: 1px solid #e5e5e5;
    color: #4b5563;
    font-size: 0.75rem;
    font-weight: 500;
    padding: 2px 8px;
    border-radius: 999px;
}

.sidebar-footer {
    padding: 16px 24px;
    border-top: 1px solid #e5e5e5;
}

/* Main Content */
.main-content {
    background: #ffffff;
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow-y: auto;
    height: 100%;
}

/* Flash Messages */
.flash-message {
    margin: 16px 24px 0;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.875rem;
}
.flash-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.flash-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }

/* Mobile top bar */
.mobile-topbar {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 56px;
    background: #f7f6f3;
    border-bottom: 1px solid #e5e5e5;
    z-index: 200;
    padding: 0 16px;
    align-items: center;
    justify-content: space-between;
}

.hamburger-btn {
    display: flex;
    flex-direction: column;
    gap: 5px;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 4px;
}

.ham-line {
    display: block;
    width: 22px;
    height: 2px;
    background: #374151;
    border-radius: 2px;
    transition: all 0.2s ease;
}

.mobile-logo {
    font-size: 1.1rem;
    font-weight: 700;
    color: #111827;
    text-decoration: none;
}

.mobile-new-btn {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #111827;
    text-decoration: none;
    padding: 6px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: white;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.mobile-topbar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.mobile-dots-btn {
    background: transparent;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 4px 6px;
    color: #374151;
    cursor: pointer;
    line-height: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Dropdown Styles */
.dropdown-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.dropdown-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 400;
}

.dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    min-width: 180px;
    z-index: 410;
    padding: 8px 0;
    overflow: hidden;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    color: #374151;
    font-size: 0.875rem;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #111827;
}

.item-icon {
    color: #6b7280;
}

/* Backdrop */
.sidebar-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: 299;
}

/* Announcement Modal Styles */
.announcement-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
    backdrop-filter: blur(2px);
}

.announcement-modal-content {
    background: white;
    border-radius: 12px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    animation: modal-in 0.18s ease;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px 16px;
    border-bottom: 1px solid #f3f4f6;
}

.modal-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

.modal-close {
    background: transparent;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    padding: 4px;
    margin: -4px;
    transition: color 0.15s;
}

.modal-close:hover {
    color: #111827;
}

.modal-body {
    padding: 24px;
    font-size: 0.9375rem;
    color: #374151;
    line-height: 1.6;
}

.modal-body p {
    margin: 0;
}

.modal-footer {
    padding: 16px 24px 20px;
    display: flex;
    justify-content: flex-end;
}

.btn-primary {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-primary:hover {
    background: #4338ca;
}

@keyframes modal-in {
    from { transform: translateY(10px) scale(0.97); opacity: 0; }
    to { transform: none; opacity: 1; }
}

@media (max-width: 768px) {
    .mobile-topbar {
        display: flex;
    }

    .sidebar-backdrop {
        display: block;
    }

    .forum-layout {
        grid-template-columns: 1fr;
        padding-top: 56px;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        z-index: 300;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
    }

    .sidebar.sidebar-open {
        transform: translateX(0);
    }

    .main-content {
        width: 100%;
    }

    .sidebar-footer {
        display: none;
    }
}
</style>
