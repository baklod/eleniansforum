<template>
    <ForumLayout>
        <div class="thread-create">
            <!-- Header -->
            <div class="page-header">
                <h1 class="page-title">Create New Thread</h1>
                <p class="page-subtitle">
                    Start a new discussion. No account required!
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="create-form">
                <div class="form-card">
                    <!-- Category -->
                    <div class="form-group">
                        <label for="category" class="form-label">
                            Category <span class="required">*</span>
                        </label>
                        <select 
                            id="category"
                            v-model="form.category_id" 
                            class="form-select"
                            :class="{ error: form.errors.category_id }"
                            required
                        >
                            <option value="">Select a category</option>
                            <option 
                                v-for="category in categories" 
                                :key="category.id" 
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.category_id" class="error-message">
                            {{ form.errors.category_id }}
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Title <span class="required">*</span>
                        </label>
                        <input 
                            id="title"
                            v-model="form.title" 
                            type="text" 
                            class="form-input"
                            :class="{ error: form.errors.title }"
                            placeholder="What's your discussion about?"
                            required
                            minlength="5"
                            maxlength="255"
                        >
                        <div class="input-hint">
                            {{ form.title.length }}/255 characters
                        </div>
                        <div v-if="form.errors.title" class="error-message">
                            {{ form.errors.title }}
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="form-group">
                        <label for="body" class="form-label">
                            Content <span class="required">*</span>
                        </label>
                        <textarea 
                            id="body"
                            v-model="form.body" 
                            class="form-textarea"
                            :class="{ error: form.errors.body }"
                            rows="10"
                            placeholder="Write your post here... Be respectful and constructive!"
                            required
                            minlength="10"
                            maxlength="5000"
                        ></textarea>
                        <div class="input-hint">
                            {{ form.body.length }}/5000 characters
                        </div>
                        <div v-if="form.errors.body" class="error-message">
                            {{ form.errors.body }}
                        </div>
                    </div>
                </div>

                <!-- Guidelines -->
                <div class="guidelines-card">
                    <h3 class="guidelines-title">📋 Community Guidelines</h3>
                    <ul class="guidelines-list">
                        <li>Be respectful and constructive in your discussions</li>
                        <li>No spam, harassment, or hate speech</li>
                        <li>Stay on topic and contribute meaningfully</li>
                        <li>Report inappropriate content to help moderators</li>
                    </ul>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <Link href="/" class="btn btn-secondary">
                        Cancel
                    </Link>
                    <button 
                        type="submit" 
                        class="btn btn-primary"
                        :disabled="form.processing || !isValid"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Thread' }}
                    </button>
                </div>
            </form>
        </div>
    </ForumLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import ForumLayout from '../../Layouts/ForumLayout.vue';

const props = defineProps({
    categories: Array,
    preselectedCategory: String
});

const form = useForm({
    category_id: props.preselectedCategory || '',
    title: '',
    body: ''
});

const isValid = computed(() => {
    return form.category_id && 
           form.title.trim().length >= 5 && 
           form.body.trim().length >= 10;
});

const submit = () => {
    form.post('/threads', {
        onSuccess: () => {
            form.reset();
        }
    });
};
</script>

<style scoped>
.thread-create {
    width: 100%;
    padding: 32px 40px;
    box-sizing: border-box;
}

/* Page Header */
.page-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid #e5e5e5;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 8px 0;
}

.page-subtitle {
    font-size: 1rem;
    color: #6b7280;
    margin: 0;
}

/* Form */
.create-form {
    display: flex;
    flex-direction: column;
    gap: 32px;
    max-width: 800px;
}

.form-card {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.form-group {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.required {
    color: #dc2626;
}

.form-select,
.form-input,
.form-textarea {
    box-sizing: border-box;
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    color: #111827;
    background: #ffffff;
    transition: all 0.2s ease;
    font-family: inherit;
}

.form-select:focus,
.form-input:focus,
.form-textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-select.error,
.form-input.error,
.form-textarea.error {
    border-color: #dc2626;
    background: #fef2f2;
}

.form-select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 20px;
}

.form-textarea {
    resize: vertical;
    min-height: 240px;
    line-height: 1.6;
}

.input-hint {
    text-align: right;
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 6px;
}

.error-message {
    font-size: 0.8125rem;
    color: #dc2626;
    margin-top: 6px;
}

/* Guidelines */
.guidelines-card {
    box-sizing: border-box;
    background: #fdf8f6;
    border-radius: 8px;
    padding: 20px 24px;
    border: 1px solid #f9e1d8;
}

.guidelines-title {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #c2410c;
    margin: 0 0 12px 0;
}

.guidelines-list {
    margin: 0;
    padding-left: 20px;
    color: #c2410c;
}

.guidelines-list li {
    font-size: 0.875rem;
    margin-bottom: 6px;
}

.guidelines-list li:last-child {
    margin-bottom: 0;
}

/* Actions */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn {
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.2s ease;
    border: 1px solid transparent;
}

.btn-primary {
    background: #111827;
    color: white;
    border-color: #111827;
}

.btn-primary:hover:not(:disabled) {
    background: #374151;
}

.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-secondary {
    background: white;
    color: #374151;
    border-color: #d1d5db;
}

.btn-secondary:hover {
    background: #f9fafb;
}

/* Responsive */
@media (max-width: 640px) {
    .page-title {
        font-size: 1.5rem;
    }

    .form-card {
        padding: 0;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}
</style>
