<template>
    <AdminLayout title="Posts & Replies Management">
        <div class="replies-management">
            <!-- Search -->
            <div class="search-section">
                <form @submit.prevent="applySearch" class="search-form">
                    <div class="search-input-wrapper">
                        <Search :size="18" class="search-icon" />
                        <input 
                            v-model="searchQuery" 
                            type="text" 
                            class="search-input"
                            placeholder="Search replies by content or device UUID..."
                        >
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>

            <!-- Replies Table -->
            <div class="table-card">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>BODY SNIPPET</th>
                            <th>THREAD</th>
                            <th>AUTHOR UUID</th>
                            <th>POSTED</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="reply in replies.data" :key="reply.id">
                            <td>
                                <div class="reply-info">
                                    <span class="reply-body" :title="reply.body">
                                        {{ truncateText(reply.body, 60) }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div v-if="reply.thread" class="thread-info">
                                    <Link :href="`/threads/${reply.thread.id}#reply-${reply.id}`" class="thread-link" target="_blank">
                                        {{ truncateText(reply.thread.title, 40) }}
                                    </Link>
                                </div>
                                <span v-else class="text-muted">Deleted Thread</span>
                            </td>
                            <td>
                                <span class="device-uuid">{{ truncateText(reply.device_uuid, 12) }}...</span>
                            </td>
                            <td>
                                <span class="time-ago">{{ formatTime(reply.created_at) }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <button 
                                        @click="confirmDelete(reply)"
                                        class="btn btn-outline btn-icon delete-btn"
                                        title="Delete reply"
                                    >
                                        <Trash2 :size="16" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div v-if="replies.data.length === 0" class="empty-state">
                    <MessageSquareOff :size="48" class="empty-icon" />
                    <p>No replies found</p>
                </div>
            </div>

            <!-- Pagination -->
            <Pagination 
                v-if="replies.data.length > 0"
                :links="replies.links"
                :from="replies.from"
                :to="replies.to"
                :total="replies.total"
            />

            <!-- Delete Confirmation Modal -->
            <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
                <div class="modal">
                    <h3 class="modal-title">Delete Reply</h3>
                    <p class="modal-desc">
                        Are you sure you want to delete this reply? 
                        This action cannot be undone.
                    </p>
                    <div class="modal-reply-preview">
                        "{{ truncateText(replyToDelete?.body, 100) }}"
                    </div>
                    <div class="modal-actions">
                        <button @click="showDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="deleteReply" class="btn btn-danger" :disabled="isDeleting">
                            {{ isDeleting ? 'Deleting...' : 'Delete Reply' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Search, Trash2, MessageSquareOff } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import Pagination from '../../Components/Pagination.vue';

const props = defineProps({
    replies: Object,
    filters: Object
});

const searchQuery = ref(props.filters.search || '');
const showDeleteModal = ref(false);
const replyToDelete = ref(null);
const isDeleting = ref(false);

const truncateText = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const formatTime = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: 'numeric'
    });
};

const applySearch = () => {
    const params = new URLSearchParams();
    if (searchQuery.value) params.set('search', searchQuery.value);
    router.get('/admin/replies?' + params.toString());
};

const confirmDelete = (reply) => {
    replyToDelete.value = reply;
    showDeleteModal.value = true;
};

const deleteReply = () => {
    if (!replyToDelete.value) return;
    
    isDeleting.value = true;
    router.delete(`/admin/replies/${replyToDelete.value.id}`, {
        onFinish: () => {
            isDeleting.value = false;
            showDeleteModal.value = false;
            replyToDelete.value = null;
        }
    });
};
</script>

<style scoped>
.replies-management {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Search Section */
.search-section {
    background: white;
    border-radius: 8px;
    padding: 24px;
    border: 1px solid #e5e5e5;
}

.search-form {
    display: flex;
    gap: 12px;
}

.search-input-wrapper {
    flex: 1;
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 14px;
    color: #9ca3af;
}

.search-input {
    width: 100%;
    padding: 10px 14px 10px 42px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    color: #111827;
    transition: all 0.2s;
}

.search-input:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 1px #4f46e5;
}

/* Table Card */
.table-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    overflow: hidden;
}

.recent-table {
    width: 100%;
    border-collapse: collapse;
}

.recent-table th {
    text-align: left;
    padding: 12px 24px;
    font-size: 0.7rem;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #e5e5e5;
}

.recent-table td {
    padding: 16px 24px;
    font-size: 0.875rem;
    color: #374151;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.recent-table tr:hover td {
    background: #f9fafb;
}

.recent-table tr:last-child td {
    border-bottom: none;
}

/* Data Infos */
.reply-info, .thread-info {
    max-width: 250px;
}

.reply-body {
    color: #111827;
    font-style: italic;
}

.thread-link {
    color: #334155;
    text-decoration: none;
    font-weight: 500;
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.thread-link:hover {
    color: #4f46e5;
    text-decoration: underline;
}

.device-uuid {
    font-family: monospace;
    color: #64748b;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.8125rem;
}

.time-ago {
    color: #6b7280;
    font-size: 0.8125rem;
}

.text-muted {
    color: #9ca3af;
    font-style: italic;
}

/* Actions */
.actions {
    display: flex;
    gap: 8px;
}

.btn-icon {
    padding: 6px;
    line-height: 0;
}

.btn-icon:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.delete-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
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

/* Modal */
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
    max-width: 420px;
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
    margin: 0 0 16px 0;
}

.modal-reply-preview {
    font-style: italic;
    color: #475569;
    background: #f8fafc;
    padding: 12px;
    border-radius: 8px;
    border-left: 3px solid #cbd5e1;
    margin-bottom: 24px;
    font-size: 0.875rem;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover {
    background: #4338ca;
}

.btn-outline {
    background: white;
    border-color: #d1d5db;
    color: #374151;
}

.btn-secondary {
    background: white;
    border-color: #d1d5db;
    color: #374151;
}

.btn-secondary:hover {
    background: #f9fafb;
}

.btn-danger {
    background: #dc2626;
    color: white;
}

.btn-danger:hover:not(:disabled) {
    background: #b91c1c;
}

.btn-danger:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Responsive */
@media (max-width: 1024px) {
    .recent-table {
        display: block;
        overflow-x: auto;
    }
}

@media (max-width: 640px) {
    .search-form {
        flex-direction: column;
    }

    .search-btn {
        width: 100%;
    }

    .modal-actions {
        flex-direction: column;
    }

    .modal-actions .btn {
        width: 100%;
    }
}
</style>
