<template>
    <AdminLayout title="Threads">
        <template #header-actions>
            <div class="header-actions-wrapper">
                <button class="btn btn-outline btn-sm">Export CSV</button>
                <button class="btn btn-outline btn-sm btn-icon">
                    <MoreHorizontal :size="16" />
                </button>
            </div>
        </template>

        <div class="threads-management">
            
            <!-- Filters & Actions Row -->
            <div class="filters-row">
                <div class="search-input-wrapper">
                    <Search :size="16" class="search-icon" />
                    <input 
                        v-model="filterState.search" 
                        type="text" 
                        class="filter-input"
                        placeholder="Search threads..."
                        @keyup.enter="applyFilters"
                    >
                </div>

                <div class="select-wrapper">
                    <select v-model="filterState.category" class="filter-select" @change="applyFilters">
                        <option value="">All categories</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                    </select>
                </div>

                <div class="select-wrapper">
                    <select v-model="filterState.status" class="filter-select" @change="applyFilters">
                        <option value="">All status</option>
                        <option value="normal">Normal</option>
                        <option value="pinned">Pinned</option>
                    </select>
                </div>

                <div class="select-wrapper">
                    <select v-model="filterState.sort" class="filter-select" @change="applyFilters">
                        <option value="newest">Newest first</option>
                        <option value="oldest">Oldest first</option>
                        <option value="most_replies">Most replies</option>
                        <option value="most_views">Most views</option>
                    </select>
                </div>
            </div>

            <!-- Bulk Actions Bar -->
            <transition name="slide-fade">
                <div v-if="selectedThreads.length > 0" class="bulk-actions-bar">
                    <div class="selected-state">
                        <CheckSquare class="check-icon" :size="18" />
                        <span class="selected-text">{{ selectedThreads.length }} selected</span>
                    </div>
                    <button @click="bulkPin" class="btn btn-outline bulk-btn" :disabled="isProcessing">
                        Pin selected
                    </button>
                    <button @click="confirmBulkDelete" class="btn btn-outline bulk-btn" :disabled="isProcessing">
                        Delete selected
                    </button>
                </div>
            </transition>

            <!-- Threads Table Container -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="recent-table">
                        <thead>
                            <tr>
                                <th class="checkbox-col">
                                    <input 
                                        type="checkbox" 
                                        class="modern-checkbox"
                                        :checked="isAllSelected"
                                        @change="toggleAll"
                                    >
                                </th>
                                <th>TITLE</th>
                                <th>CATEGORY</th>
                                <th>REPLIES</th>
                                <th>VIEWS</th>
                                <th>POSTED</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="thread in threads.data" :key="thread.id" :class="{'selected-row': selectedThreads.includes(thread.id)}">
                                <td class="checkbox-col">
                                    <input 
                                        type="checkbox" 
                                        class="modern-checkbox"
                                        v-model="selectedThreads" 
                                        :value="thread.id"
                                    >
                                </td>
                                <td>
                                    <div class="title-cell">
                                        <div class="title-icon-wrapper" :class="{ pinned: thread.is_pinned }">
                                            <Pin v-if="thread.is_pinned" :size="14" class="title-icon"/>
                                            <CornerDownRight v-else :size="14" class="title-icon" />
                                        </div>
                                        <span class="title-text" :title="thread.title">
                                            {{ truncateText(thread.title, 40) }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span 
                                        class="category-badge"
                                        :style="{ backgroundColor: thread.category?.color + '20', color: thread.category?.color }"
                                    >
                                        {{ thread.category?.name }}
                                    </span>
                                </td>
                                <td class="metric-cell">{{ formatNumber(thread.replies_count) }}</td>
                                <td class="metric-cell">{{ formatNumber(thread.views_count) }}</td>
                                <td class="time-cell">{{ formatTimeShort(thread.created_at) }}</td>
                                <td>
                                    <div class="row-actions">
                                        <button @click="viewThread(thread)" class="btn btn-outline btn-sm action-btn">
                                            View
                                        </button>
                                        <button @click="confirmSingleDelete(thread)" class="btn btn-outline btn-icon action-delete-btn" title="Delete">
                                            <Trash2 :size="16" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="threads.data.length === 0" class="empty-state">
                    <Inbox :size="48" class="empty-icon" />
                    <p>No threads found matching criteria</p>
                </div>

                <!-- Custom Pagination Footer -->
                <div v-if="threads.data.length > 0" class="pagination-footer">
                    <div class="pagination-info">
                        Showing {{ threads.from }}&ndash;{{ threads.to }} of {{ threads.total }} threads
                    </div>
                    
                    <div class="pagination-controls">
                        <component
                            v-for="(link, key) in modernPaginationLinks"
                            :key="key"
                            :is="link.url ? 'Link' : 'span'"
                            :href="link.url"
                            class="page-btn"
                            :class="{ 
                                'active': link.active, 
                                'disabled': !link.url,
                                'prev-next': link.label.includes('Previous') || link.label.includes('Next')
                            }"
                            v-html="cleanLabel(link.label)"
                        />
                    </div>
                </div>
            </div>

            <!-- Fancy Circular Button -->
            <div class="bottom-circle-wrapper">
                <button class="circle-btn">
                    <ArrowDown :size="16" />
                </button>
            </div>

            <!-- View Thread Modal -->
            <div v-if="showViewModal" class="modal-overlay" @click.self="showViewModal = false">
                <div class="modal view-modal">
                    <div class="modal-header-flex">
                        <h3 class="modal-title">{{ threadToView?.title }}</h3>
                        <span 
                            class="category-badge"
                            :style="{ backgroundColor: threadToView?.category?.color + '20', color: threadToView?.category?.color }"
                        >
                            {{ threadToView?.category?.name }}
                        </span>
                    </div>
                    <div class="modal-body-content">
                        {{ threadToView?.body }}
                    </div>
                    <div class="modal-actions">
                        <button @click="showViewModal = false" class="btn btn-secondary">Close</button>
                        <Link :href="`/threads/${threadToView?.id}`" target="_blank" class="btn btn-primary">Open in Forum</Link>
                    </div>
                </div>
            </div>

            <!-- Single Delete Confirmation Modal -->
            <div v-if="showSingleDeleteModal" class="modal-overlay" @click.self="showSingleDeleteModal = false">
                <div class="modal">
                    <h3 class="modal-title">Delete Thread</h3>
                    <p class="modal-desc">
                        Are you sure you want to delete "<strong>{{ truncateText(threadToDelete?.title, 40) }}</strong>"? 
                        This action cannot be undone.
                    </p>
                    <div class="modal-actions">
                        <button @click="showSingleDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="executeSingleDelete" class="btn btn-danger" :disabled="isProcessing">
                            {{ isProcessing ? 'Deleting...' : 'Delete Thread' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bulk Delete Confirmation Modal -->
            <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
                <div class="modal">
                    <h3 class="modal-title">Delete Threads</h3>
                    <p class="modal-desc">
                        Are you sure you want to delete <strong>{{ selectedThreads.length }}</strong> selected threads? 
                        This action cannot be undone.
                    </p>
                    <div class="modal-actions">
                        <button @click="showDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="executeBulkDelete" class="btn btn-danger" :disabled="isProcessing">
                            {{ isProcessing ? 'Deleting...' : 'Delete Threads' }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { 
    Search, MoreHorizontal, CheckSquare, CornerDownRight, 
    Pin, ArrowDown, Inbox, Trash2 
} from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    threads: Object,
    categories: Array,
    filters: Object
});

const filterState = ref({
    search: props.filters.search || '',
    category: props.filters.category || '',
    status: props.filters.status || '',
    sort: props.filters.sort || 'newest'
});

const selectedThreads = ref([]);
const showDeleteModal = ref(false);
const isProcessing = ref(false);

const isAllSelected = computed(() => {
    return props.threads.data.length > 0 && selectedThreads.value.length === props.threads.data.length;
});

const toggleAll = (e) => {
    if (e.target.checked) {
        selectedThreads.value = props.threads.data.map(t => t.id);
    } else {
        selectedThreads.value = [];
    }
};

const applyFilters = () => {
    const params = new URLSearchParams();
    if (filterState.value.search) params.set('search', filterState.value.search);
    if (filterState.value.category) params.set('category', filterState.value.category);
    if (filterState.value.status) params.set('status', filterState.value.status);
    if (filterState.value.sort !== 'newest') params.set('sort', filterState.value.sort);
    
    router.get('/admin/threads?' + params.toString(), {}, { preserveState: true });
};

// Reset selected when page changes
watch(() => props.threads.data, () => {
    selectedThreads.value = [];
});

const bulkPin = () => {
    if (selectedThreads.value.length === 0) return;
    isProcessing.value = true;
    router.post('/admin/threads/bulk-pin', { ids: selectedThreads.value }, {
        preserveScroll: true,
        onFinish: () => {
            isProcessing.value = false;
            selectedThreads.value = [];
        }
    });
};

const confirmBulkDelete = () => {
    if (selectedThreads.value.length === 0) return;
    showDeleteModal.value = true;
};

const executeBulkDelete = () => {
    isProcessing.value = true;
    router.post('/admin/threads/bulk-delete', { ids: selectedThreads.value }, {
        preserveScroll: true,
        onFinish: () => {
            isProcessing.value = false;
            showDeleteModal.value = false;
            selectedThreads.value = [];
        }
    });
};

const showViewModal = ref(false);
const threadToView = ref(null);

const viewThread = (thread) => {
    threadToView.value = thread;
    showViewModal.value = true;
};

const showSingleDeleteModal = ref(false);
const threadToDelete = ref(null);

const confirmSingleDelete = (thread) => {
    threadToDelete.value = thread;
    showSingleDeleteModal.value = true;
};

const executeSingleDelete = () => {
    if (!threadToDelete.value) return;
    isProcessing.value = true;
    router.delete(`/admin/threads/${threadToDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            isProcessing.value = false;
            showSingleDeleteModal.value = false;
            threadToDelete.value = null;
        }
    });
};

// Utilities
const truncateText = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const formatNumber = (num) => {
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'k';
    }
    return num.toString();
};

const formatTimeShort = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    
    const minutes = Math.floor(diff / 60000);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    const weeks = Math.floor(days / 7);

    if (minutes < 60) return `${minutes} m...`;
    if (hours < 24) return `${hours} h...`;
    if (days < 7) return `${days} d...`;
    return `${weeks} w...`;
};

// Pagination Logic
const modernPaginationLinks = computed(() => {
    // Only return limited set of links to look modern
    return props.threads.links.filter(link => {
        return link.label === '&laquo; Previous' || 
               link.label === 'Next &raquo;' ||
               !isNaN(link.label);
    });
});

const cleanLabel = (label) => {
    if (label.includes('Previous')) return 'Prev';
    if (label.includes('Next')) return 'Next';
    return label;
};

</script>

<style scoped>
.threads-management {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding-bottom: 24px;
}

/* Header Actions */
.header-actions-wrapper {
    display: flex;
    gap: 8px;
    align-items: center;
}

/* Base Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid transparent;
    text-decoration: none;
}

.btn-sm {
    padding: 6px 14px;
    font-size: 0.8125rem;
}

.btn-icon {
    padding: 6px;
    line-height: 0;
}

.btn-outline {
    background: white;
    border-color: #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

.btn-danger {
    background: #dc2626;
    color: white;
}

/* Filters Row */
.filters-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.search-input-wrapper {
    /* Responsive flex width */
    flex: 2;
    min-width: 200px;
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 12px;
    color: #6b7280;
}

.filter-input {
    width: 100%;
    padding: 10px 14px 10px 36px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #111827;
    background: white;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.select-wrapper {
    flex: 1;
    min-width: 140px;
}

.filter-select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #374151;
    background: white;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    cursor: pointer;
}

.filter-input:focus, .filter-select:focus {
    outline: none;
    border-color: #9ca3af;
    box-shadow: 0 0 0 1px #9ca3af;
}

/* Bulk Actions Bar */
.bulk-actions-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: #f0fdf4;
    border: 1px solid #bbf7d0;
    padding: 10px 16px;
    border-radius: 8px;
    align-self: flex-start;
}

/* Changing colors to match mockup (blue tint) */
.bulk-actions-bar {
    background-color: #eff6ff;
    border-color: #bfdbfe;
}

.selected-state {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #1e40af;
    font-weight: 500;
    font-size: 0.875rem;
}

.check-icon {
    color: #2563eb;
}

.bulk-btn {
    padding: 6px 16px;
    border-color: #93c5fd;
    background: transparent;
    color: #1e40af;
}

.bulk-btn:hover {
    background: #dbeafe;
    border-color: #60a5fa;
}

/* Slide Fade Animation */
.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: all 0.2s ease-out;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* Table Card structure */
.table-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

.recent-table {
    width: 100%;
    border-collapse: collapse;
}

.recent-table th {
    text-align: left;
    padding: 14px 20px;
    font-size: 0.7rem;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: #fafafa;
    border-bottom: 1px solid #e5e5e5;
}

.recent-table td {
    padding: 14px 20px;
    font-size: 0.875rem;
    color: #374151;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.recent-table tr:hover td {
    background: #f9fafb;
}

.recent-table tr.selected-row td {
    background: #f8fafc;
}

.recent-table tr:last-child td {
    border-bottom: 1px solid #e5e5e5;
}

/* Checkbox Style */
.checkbox-col {
    width: 40px;
    padding-right: 0 !important;
}

.modern-checkbox {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    border: 1px solid #d1d5db;
    cursor: pointer;
}

/* Title Cell */
.title-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.title-icon-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0ea5e9;
}

.title-icon-wrapper.pinned {
    color: #f59e0b;
}

.title-text {
    font-weight: 500;
    color: #111827;
}

/* Category Badge */
.category-badge {
    display: inline-flex;
    padding: 2px 10px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* Metric Cells (Replies, Views) */
.metric-cell {
    color: #4b5563;
    font-variant-numeric: tabular-nums;
}

.time-cell {
    color: #6b7280;
}

.action-btn {
    border-radius: 6px;
    font-weight: 600;
    color: #374151;
}

/* Custom Pagination Footer */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    background: #f9efed; 
    /* To mimic the warm beige tone from mockup bottom bar */
    background: #fdfaf6;
}

.pagination-info {
    font-size: 0.8125rem;
    color: #6b7280;
}

.pagination-controls {
    display: flex;
    gap: 4px;
}

.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    padding: 0 10px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    background: white;
    color: #374151;
    font-size: 0.8125rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
}

.page-btn.prev-next {
    padding: 0 14px;
}

.page-btn:hover:not(.disabled):not(.active) {
    background: #f3f4f6;
}

.page-btn.active {
    background: #4f46e5;
    color: white;
    border-color: #4f46e5;
}

.page-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background: transparent;
}

/* Bottom Circle Wrapper */
.bottom-circle-wrapper {
    display: flex;
    justify-content: center;
    margin-top: -30px; /* pull up over the border */
    position: relative;
    z-index: 10;
}

.circle-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: white;
    border: 1px solid #e5e5e5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6b7280;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: all 0.2s;
}

.circle-btn:hover {
    color: #111827;
    background: #f9fafb;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}

.empty-icon {
    margin-bottom: 12px;
    color: #d1d5db;
}

/* Modal Constraints */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
}

.modal {
    background: white;
    border-radius: 16px;
    padding: 24px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 12px 0;
}

.modal-desc {
    font-size: 0.9375rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0 0 24px 0;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

/* Row Actions */
.row-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.action-delete-btn {
    border-color: #fca5a5;
    color: #ef4444;
}

.action-delete-btn:hover {
    background-color: #fef2f2;
    border-color: #ef4444;
}

/* View Modal Specifics */
.view-modal {
    max-width: 600px;
    width: 90%;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
}

.modal-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    gap: 16px;
}

.modal-header-flex .modal-title {
    margin-bottom: 0;
    line-height: 1.4;
}

.modal-body-content {
    background: #f8fafc;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    color: #334155;
    font-size: 0.9375rem;
    line-height: 1.6;
    white-space: pre-wrap;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
}
</style>
