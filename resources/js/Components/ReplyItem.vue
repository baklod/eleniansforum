<template>
    <div class="reply-item">
        <div class="reply-header">
            <span class="reply-badge">Anonymous</span>
            <span class="reply-time">{{ formattedDate }}</span>
        </div>
        
        <div class="reply-body">
            {{ reply.body }}
        </div>

        <div class="reply-actions">
            <button 
                @click="showReportModal = true" 
                class="action-btn report-btn"
                title="Report this reply"
            >
                🚩 Report
            </button>
        </div>

        <!-- Report Modal -->
        <div v-if="showReportModal" class="modal-overlay" @click.self="showReportModal = false">
            <div class="modal">
                <h3 class="modal-title">Report Reply</h3>
                <p class="modal-desc">Please tell us why you're reporting this content.</p>
                
                <form @submit.prevent="submitReport">
                    <div class="form-group">
                        <label class="form-label">Reason</label>
                        <select v-model="reportReason" class="form-select" required>
                            <option value="">Select a reason</option>
                            <option value="spam">Spam</option>
                            <option value="harassment">Harassment or abuse</option>
                            <option value="inappropriate">Inappropriate content</option>
                            <option value="off-topic">Off-topic</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Details (optional)</label>
                        <textarea 
                            v-model="reportDetails" 
                            class="form-textarea"
                            rows="3"
                            placeholder="Provide more details..."
                        ></textarea>
                    </div>

                    <div class="modal-actions">
                        <button type="button" @click="showReportModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-danger" :disabled="!reportReason">
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    reply: {
        type: Object,
        required: true
    }
});

const showReportModal = ref(false);
const reportReason = ref('');
const reportDetails = ref('');

const formattedDate = computed(() => {
    const date = new Date(props.reply.created_at);
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
});

const submitReport = () => {
    router.post('/reports', {
        reportable_type: 'reply',
        reportable_id: props.reply.id,
        reason: reportReason.value,
        details: reportDetails.value,
    }, {
        onSuccess: () => {
            showReportModal.value = false;
            reportReason.value = '';
            reportDetails.value = '';
        },
    });
};
</script>

<style scoped>
.reply-item {
    background: white;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    margin-bottom: 16px;
}

.reply-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.reply-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9999px;
}

.reply-time {
    font-size: 0.8125rem;
    color: #94a3b8;
}

.reply-body {
    font-size: 0.9375rem;
    line-height: 1.7;
    color: #334155;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.reply-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: transparent;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 0.8125rem;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.action-btn:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}

/* Modal Styles */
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
    margin: 0 0 8px 0;
}

.modal-desc {
    font-size: 0.875rem;
    color: #64748b;
    margin: 0 0 20px 0;
}

.form-group {
    margin-bottom: 16px;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.form-select,
.form-textarea {
    box-sizing: border-box;
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #1f2937;
    background: white;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 80px;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 20px;
}

.btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

.btn-secondary:hover {
    background: #e5e7eb;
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
@media (max-width: 640px) {
    .reply-item {
        padding: 16px;
    }

    .modal {
        padding: 20px;
    }

    .modal-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}
</style>
