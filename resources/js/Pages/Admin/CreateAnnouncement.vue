<template>
    <AdminLayout title="Create Announcement">
        <div class="announcement-page">
            <div class="header-section">
                <Link href="/admin/dashboard" class="back-link">
                    &larr; Back to Dashboard
                </Link>
                <h1 class="page-title">New Announcement</h1>
                <p class="page-desc">The announcement will be displayed prominently at the top of the forum for all visitors.</p>
            </div>

            <div class="card">
                <form @submit.prevent="submit" class="announcement-form">
                    <div class="form-group">
                        <label class="form-label" for="announcement_text">Announcement Message</label>
                        <textarea 
                            id="announcement_text" 
                            v-model="form.announcement_text" 
                            class="form-control" 
                            rows="6" 
                            placeholder="Welcome to Elenians! Browse freely and join the conversation — no account needed."
                        ></textarea>
                        <span class="form-hint">Provide a brief, clear message. Leave empty to remove the current announcement.</span>
                    </div>

                    <div class="form-actions">
                        <Link href="/admin/dashboard" class="btn btn-outline">Cancel</Link>
                        <button type="submit" class="btn btn-primary" :disabled="form.processing">
                            {{ form.processing ? 'Publishing...' : 'Publish Announcement' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    announcement_text: String
});

const form = useForm({
    announcement_text: props.announcement_text || ''
});

const submit = () => {
    form.post('/admin/announcements', {
        preserveScroll: true,
    });
};
</script>

<style scoped>
.announcement-page {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.header-section {
    margin-bottom: 0;
}

.back-link {
    display: inline-block;
    color: #6b7280;
    font-size: 0.875rem;
    text-decoration: none;
    margin-bottom: 16px;
    transition: color 0.2s;
}

.back-link:hover {
    color: #111827;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 8px;
}

.page-desc {
    font-size: 0.875rem;
    color: #6b7280;
    margin: 0;
}

.card {
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 32px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 24px;
}

.form-label {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #374151;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.9375rem;
    color: #111827;
    font-family: inherit;
    resize: vertical;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-hint {
    font-size: 0.8125rem;
    color: #6b7280;
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid #f3f4f6;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    border: 1px solid transparent;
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
    border-color: #4f46e5;
}

.btn-primary:hover:not(:disabled) {
    background: #4338ca;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
