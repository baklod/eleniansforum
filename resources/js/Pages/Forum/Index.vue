<template>
    <ForumLayout>
        <div class="main-container">
            <!-- Header -->
            <div class="index-header">
                <h1 class="page-title">
                    {{ selectedCategoryName === 'All' ? 'All Threads' : selectedCategoryName }}
                </h1>
                
                <div class="header-actions">
                    <form @submit.prevent="applySearch" class="search-box">
                        <Search class="search-icon" :size="16" />
                        <input 
                            v-model="searchQuery" 
                            type="text" 
                            placeholder="Search threads..." 
                        />
                        <button v-if="searchQuery" type="button" class="search-clear" @click="clearSearch">✕</button>
                    </form>
                    <Link href="/threads/create" class="btn-primary hide-mobile">
                        <SquarePen :size="15" />
                        New Thread
                    </Link>
                    <div class="dropdown-wrapper hide-mobile">
                        <button class="btn-outline btn-icon" @click="showDropdown = !showDropdown">
                            <MoreHorizontal :size="16" />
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

            <!-- Callout (notice bar) — only shown when text is set -->
            <div v-if="$page.props.siteSettings?.notice_bar_text" class="anonymous-callout">
                <span class="callout-dot"></span>
                <p>{{ $page.props.siteSettings.notice_bar_text }}</p>
            </div>

            <!-- Tabs -->
            <div class="index-tabs">
                <Link href="/?tab=all" class="index-tab" :class="{ 'active': filters.tab === 'all' || !filters.tab }" preserve-scroll>All</Link>
                <Link href="/?tab=unanswered" class="index-tab" :class="{ 'active': filters.tab === 'unanswered' }" preserve-scroll>Unanswered</Link>
                <Link href="/?tab=most_replied" class="index-tab" :class="{ 'active': filters.tab === 'most_replied' }" preserve-scroll>Most Replied</Link>
                <Link href="/?tab=most_viewed" class="index-tab" :class="{ 'active': filters.tab === 'most_viewed' }" preserve-scroll>Most Viewed</Link>
            </div>

            <!-- Threads List -->
            <div class="threads-list">
                <div v-if="threads.data.length === 0" class="empty-state">
                    <div class="empty-icon"><Inbox :size="48" color="#a1a1aa" /></div>
                    <h3 class="empty-title">No threads found</h3>
                    <p class="empty-desc">{{ emptyMessage }}</p>
                    <Link href="/threads/create" class="btn-primary" style="display: inline-flex;">Create First Thread</Link>
                </div>

                <template v-else>
                    <ThreadCard 
                        v-for="thread in threads.data" 
                        :key="thread.id" 
                        :thread="thread"
                    />
                </template>
            </div>

            <!-- Pagination -->
            <Pagination 
                :links="threads.links"
                :from="threads.from"
                :to="threads.to"
                :total="threads.total"
            />
        </div>
    </ForumLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { SquarePen } from 'lucide-vue-next';
import { Search, Inbox, MoreHorizontal, Info } from 'lucide-vue-next';
import ForumLayout from '../../Layouts/ForumLayout.vue';
import ThreadCard from '../../Components/ThreadCard.vue';
import Pagination from '../../Components/Pagination.vue';

const props = defineProps({
    threads: Object,
    categories: Array,
    filters: Object
});

const searchQuery = ref(props.filters.search || '');
const showDropdown = ref(false);

const selectedCategoryName = computed(() => {
    if (!props.filters.category) return 'All Threads';
    const category = props.categories.find(c => c.slug === props.filters.category);
    return category?.name || props.filters.category;
});

const emptyMessage = computed(() => {
    if (props.filters.search) {
        return `No threads match your search for "${props.filters.search}".`;
    }
    if (props.filters.category) {
        return 'No threads in this category yet.';
    }
    return 'Be the first to start a discussion!';
});

let debounceTimer = null;

const applySearch = () => {
    const params = new URLSearchParams();
    if (searchQuery.value) params.set('search', searchQuery.value);
    if (props.filters.tab) params.set('tab', props.filters.tab);
    if (props.filters.category) params.set('category', props.filters.category);
    router.get('/?' + params.toString(), {}, { preserveScroll: true });
};

watch(searchQuery, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        applySearch();
    }, 400);
});

const clearSearch = () => {
    searchQuery.value = '';
};
</script>

<style scoped>
.main-container {
    padding: 0;
    max-width: 100%;
}

.dropdown-wrapper {
    position: relative;
    display: inline-block;
}

.dropdown-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 40;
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
    z-index: 50;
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

.index-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 32px;
    border-bottom: 1px solid #e5e5e5;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 12px;
    color: #9ca3af;
}

.search-box input {
    padding: 8px 36px 8px 36px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    outline: none;
    width: 240px;
    background: #f9fafb;
}

.search-clear {
    position: absolute;
    right: 10px;
    background: transparent;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    font-size: 0.8rem;
    line-height: 1;
    padding: 2px;
}

.search-clear:hover { color: #374151; }

.search-box input:focus {
    background: white;
    border-color: #9ca3af;
}

.btn-outline {
    padding: 8px 16px;
    border: 1px solid #d1d5db;
    background: white;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    cursor: pointer;
}

.btn-outline:hover {
    background: #f9fafb;
}

.btn-icon {
    padding: 8px 10px;
}

.btn-primary {
    padding: 8px 16px;
    background: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #111827;
    text-decoration: none;
    cursor: pointer;
}

.btn-primary:hover {
    background: #f9fafb;
}

.anonymous-callout {
    margin: 24px 32px;
    background-color: #f7f6f3;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.callout-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #10b981;
    flex-shrink: 0;
}

.anonymous-callout p {
    margin: 0;
    font-size: 0.9375rem;
    color: #374151;
}

.index-tabs {
    display: flex;
    gap: 24px;
    padding: 0 32px;
    border-bottom: 1px solid #e5e5e5;
}

.index-tab {
    padding: 0 0 12px 0;
    font-size: 0.9375rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    border-bottom: 2px solid transparent;
}

.index-tab:hover {
    color: #111827;
}

.index-tab.active {
    color: #2563eb;
    border-bottom-color: #2563eb;
}

.threads-list {
    display: flex;
    flex-direction: column;
}

.empty-state {
    padding: 64px 32px;
    text-align: center;
}

.empty-icon {
    margin-bottom: 16px;
}

.empty-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 8px 0;
}

.empty-desc {
    color: #6b7280;
    margin: 0 0 24px 0;
}

@media (max-width: 768px) {
    .hide-mobile {
        display: none !important;
    }

    .index-header {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e5e5;
    }

    .page-title {
        display: none;
    }

    .header-actions {
        width: 100%;
    }

    .search-box {
        width: 100%;
        flex: 1;
    }

    .search-box input {
        width: 100%;
    }

    .anonymous-callout {
        margin: 16px;
    }

    .index-tabs {
        padding: 0 16px;
        overflow-x: auto;
    }
}
</style>
