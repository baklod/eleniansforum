<template>
    <AdminLayout title="Categories Management">
        <div class="categories-management">
            <!-- Add Category Form -->
            <div class="form-card">
                <h3 class="form-title">Add New Category</h3>
                <form @submit.prevent="addCategory" class="add-form">
                    <div class="form-row">
                        <div class="form-group">
                            <input 
                                v-model="newCategory.name" 
                                type="text" 
                                class="form-input"
                                placeholder="Category name"
                                required
                            >
                        </div>
                        <div class="form-group color-group">
                            <input 
                                v-model="newCategory.color" 
                                type="color" 
                                class="color-picker"
                            >
                        </div>
                        <div class="form-group flex-2">
                            <input 
                                v-model="newCategory.description" 
                                type="text" 
                                class="form-input"
                                placeholder="Description (optional)"
                            >
                        </div>
                        <button type="submit" class="add-btn" :disabled="isAdding">
                            {{ isAdding ? 'Adding...' : 'Add Category' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Categories List -->
            <div class="table-card">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>COLOR</th>
                            <th>NAME</th>
                            <th>DESCRIPTION</th>
                            <th>SLUG</th>
                            <th>THREADS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="category in categories" :key="category.id">
                            <td>
                                <div 
                                    class="color-preview"
                                    :style="{ backgroundColor: category.color }"
                                ></div>
                            </td>
                            <td>
                                <span 
                                    class="category-name"
                                    :style="{ color: category.color }"
                                >
                                    {{ category.name }}
                                </span>
                            </td>
                            <td>
                                <span class="category-desc">{{ category.description || '-' }}</span>
                            </td>
                            <td>
                                <code class="slug-code">{{ category.slug }}</code>
                            </td>
                            <td>
                                <span class="thread-count">{{ category.threads_count || 0 }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <button 
                                        @click="editCategory(category)"
                                        class="btn btn-outline btn-icon edit-btn"
                                        title="Edit category"
                                    >
                                        <Edit2 :size="16" />
                                    </button>
                                    <button 
                                        @click="confirmDelete(category)"
                                        class="btn btn-outline btn-icon delete-btn"
                                        title="Delete category"
                                    >
                                        <Trash2 :size="16" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div v-if="categories.length === 0" class="empty-state">
                    <Inbox :size="48" class="empty-icon" />
                    <p>No categories yet</p>
                </div>
            </div>

            <!-- Edit Modal -->
            <div v-if="showEditModal" class="modal-overlay" @click.self="showEditModal = false">
                <div class="modal">
                    <h3 class="modal-title">Edit Category</h3>
                    <form @submit.prevent="updateCategory">
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input 
                                v-model="editingCategory.name" 
                                type="text" 
                                class="form-input"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Color</label>
                            <input 
                                v-model="editingCategory.color" 
                                type="color" 
                                class="color-picker-full"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input 
                                v-model="editingCategory.description" 
                                type="text" 
                                class="form-input"
                            >
                        </div>
                        <div class="modal-actions">
                            <button type="button" @click="showEditModal = false" class="btn btn-secondary">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary" :disabled="isUpdating">
                                {{ isUpdating ? 'Saving...' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
                <div class="modal">
                    <h3 class="modal-title">Delete Category</h3>
                    <p class="modal-desc">
                        Are you sure you want to delete "<strong>{{ categoryToDelete?.name }}</strong>"? 
                        Categories with existing threads cannot be deleted.
                    </p>
                    <div class="modal-actions">
                        <button @click="showDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="deleteCategory" class="btn btn-danger" :disabled="isDeleting">
                            {{ isDeleting ? 'Deleting...' : 'Delete Category' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Edit2, Trash2, Inbox } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    categories: Array
});

const newCategory = ref({
    name: '',
    color: '#3b82f6',
    description: ''
});

const editingCategory = ref({});
const categoryToDelete = ref(null);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const isAdding = ref(false);
const isUpdating = ref(false);
const isDeleting = ref(false);

const addCategory = () => {
    isAdding.value = true;
    router.post('/admin/categories', newCategory.value, {
        onSuccess: () => {
            newCategory.value = { name: '', color: '#3b82f6', description: '' };
            isAdding.value = false;
        },
        onError: () => {
            isAdding.value = false;
        }
    });
};

const editCategory = (category) => {
    editingCategory.value = { ...category };
    showEditModal.value = true;
};

const updateCategory = () => {
    isUpdating.value = true;
    router.put(`/admin/categories/${editingCategory.value.id}`, editingCategory.value, {
        onSuccess: () => {
            showEditModal.value = false;
            isUpdating.value = false;
        },
        onError: () => {
            isUpdating.value = false;
        }
    });
};

const confirmDelete = (category) => {
    categoryToDelete.value = category;
    showDeleteModal.value = true;
};

const deleteCategory = () => {
    if (!categoryToDelete.value) return;
    
    isDeleting.value = true;
    router.delete(`/admin/categories/${categoryToDelete.value.id}`, {
        onFinish: () => {
            isDeleting.value = false;
            showDeleteModal.value = false;
            categoryToDelete.value = null;
        }
    });
};
</script>

<style scoped>
.categories-management {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    border: 1px solid #e2e8f0;
}

.form-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 16px 0;
}

.add-form {
    width: 100%;
}

.form-row {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    flex-wrap: wrap;
}

.form-group {
    flex: 1;
    min-width: 150px;
}

.form-group.flex-2 {
    flex: 2;
    min-width: 200px;
}

.form-group.color-group {
    flex: 0 0 auto;
    min-width: auto;
}

.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #1e293b;
    background: #f8fafc;
    transition: all 0.2s ease;
}

.form-input:focus {
    outline: none;
    border-color: #4f46e5;
    background: white;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.color-picker {
    width: 48px;
    height: 40px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    padding: 2px;
    background: white;
}

.color-picker-full {
    width: 100%;
    height: 40px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    padding: 2px;
    background: white;
}

.add-btn {
    padding: 10px 20px;
    background: #4f46e5;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.add-btn:hover:not(:disabled) {
    background: #4338ca;
}

.add-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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

/* Color Preview */
.color-preview {
    width: 24px;
    height: 24px;
    border-radius: 6px;
}

/* Category Name */
.category-name {
    font-weight: 600;
}

.category-desc {
    color: #64748b;
}

/* Slug Code */
.slug-code {
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    color: #64748b;
    font-family: monospace;
}

/* Thread Count */
.thread-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    background: #f1f5f9;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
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

.edit-btn:hover {
    border-color: #3b82f6;
    color: #2563eb;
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
    margin: 0 0 20px 0;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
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

.btn-outline {
    background: white;
    border-color: #d1d5db;
    color: #374151;
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #4338ca;
}

.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
    }

    .form-group,
    .form-group.flex-2 {
        width: 100%;
        min-width: auto;
    }

    .add-btn {
        width: 100%;
    }

    .data-table {
        display: block;
        overflow-x: auto;
    }
}
</style>
