<template>
    <ForumLayout>
        <div class="thread-show">
            <!-- Breadcrumb -->
            <nav class="breadcrumb">
                <Link href="/" class="breadcrumb-link">Forum</Link>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">{{ thread.title }}</span>
            </nav>

            <!-- Thread Card -->
            <article class="thread-article">
                <div class="thread-header">
                    <CategoryBadge :category="thread.category" />
                    <span v-if="thread.is_pinned" class="pinned-badge">
                        <Pin :size="15" />
                        Pinned
                    </span>
                </div>

                <h1 class="thread-title">{{ thread.title }}</h1>

                <div class="thread-meta">
                    <span class="meta-item">
                        <MessageCircle :size="15" /> {{ thread.replies_count || 0 }} replies
                    </span>
                    <span class="meta-item">
                        <Eye :size="15" /> {{ thread.views_count || 0 }} views
                    </span>
                    <span class="meta-item time">
                        <Clock :size="15" /> Posted {{ formattedDate }}
                    </span>
                </div>

                <div class="thread-body">
                    {{ thread.body }}
                </div>

                <div class="thread-actions">
                    <button 
                        @click="showReportModal = true" 
                        class="action-btn report-btn"
                    >
                        🚩 Report Thread
                    </button>
                </div>
            </article>

            <!-- Replies Section -->
            <section class="replies-section">
                <h2 class="section-title">
                    Replies ({{ thread.replies?.length || 0 }})
                </h2>

                <!-- Reply Form -->
                <form @submit.prevent="submitReply" class="reply-form">
                    <div class="form-group">
                        <textarea 
                            v-model="replyBody" 
                            class="form-textarea"
                            rows="4"
                            placeholder="Write your reply..."
                            required
                            minlength="2"
                            maxlength="3000"
                        ></textarea>
                        <div class="textarea-hint">
                            {{ replyBody.length }}/3000 characters
                        </div>
                    </div>
                    <div class="form-actions">
                        <button 
                            type="submit" 
                            class="btn btn-primary"
                            :disabled="!replyBody.trim() || isSubmitting"
                        >
                            {{ isSubmitting ? 'Posting...' : 'Post Reply' }}
                        </button>
                    </div>
                </form>

                <!-- Replies List -->
                <div class="replies-list">
                    <div v-if="!thread.replies || thread.replies.length === 0" class="no-replies">
                        <div class="no-replies-icon">💬</div>
                        <p>No replies yet. Be the first to respond!</p>
                    </div>

                    <ReplyItem 
                        v-for="reply in sortedReplies" 
                        :key="reply.id" 
                        :reply="reply"
                    />
                </div>
            </section>

            <!-- Report Modal -->
            <div v-if="showReportModal" class="modal-overlay" @click.self="showReportModal = false">
                <div class="modal">
                    <h3 class="modal-title">Report Thread</h3>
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
    </ForumLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Pin, MessageCircle, Eye, Clock } from 'lucide-vue-next';
import ForumLayout from '../../Layouts/ForumLayout.vue';
import CategoryBadge from '../../Components/CategoryBadge.vue';
import ReplyItem from '../../Components/ReplyItem.vue';

const props = defineProps({
    thread: Object
});

const replyBody = ref('');
const isSubmitting = ref(false);
const showReportModal = ref(false);
const reportReason = ref('');
const reportDetails = ref('');

const formattedDate = computed(() => {
    const date = new Date(props.thread.created_at);
    return date.toLocaleDateString('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
});

const sortedReplies = computed(() => {
    if (!props.thread.replies) return [];
    return [...props.thread.replies].sort((a, b) => {
        return new Date(b.created_at) - new Date(a.created_at);
    });
});

const submitReply = () => {
    if (!replyBody.value.trim()) return;
    
    isSubmitting.value = true;
    
    router.post(`/threads/${props.thread.id}/replies`, {
        body: replyBody.value
    }, {
        onSuccess: () => {
            replyBody.value = '';
            isSubmitting.value = false;
        },
        onError: () => {
            isSubmitting.value = false;
        }
    });
};

const submitReport = () => {
    router.post('/reports', {
        reportable_type: 'thread',
        reportable_id: props.thread.id,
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
.thread-show {
    width: 100%;
    padding: 32px 40px;
    box-sizing: border-box;
}

/* Breadcrumb */
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 0.875rem;
}

.breadcrumb-link {
    color: #4f46e5;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-link:hover {
    text-decoration: underline;
}

.breadcrumb-separator {
    color: #cbd5e1;
}

.breadcrumb-current {
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 300px;
}

/* Thread Article */
.thread-article {
    margin-bottom: 0;
    padding: 32px 0;
    border-top: 1px solid #e5e5e5;
    border-bottom: 1px solid #e5e5e5;
}

.thread-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.pinned-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 12px;
    background: #fef3c7;
    color: #92400e;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    border-radius: 9999px;
}

.thread-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.3;
    margin: 0 0 16px 0;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.thread-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
}

.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.875rem;
    color: #64748b;
}

.meta-item.time {
    color: #94a3b8;
}

.thread-body {
    font-size: 1rem;
    line-height: 1.8;
    color: #334155;
    white-space: pre-wrap;
    word-wrap: break-word;
    margin-bottom: 24px;
}

.thread-actions {
    display: flex;
    justify-content: flex-end;
    padding-top: 16px;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: transparent;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.action-btn:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}

/* Replies Section */
.replies-section {
    background: transparent;
    border: none;
    border-bottom: 1px solid #e5e5e5;
    padding: 32px 0;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 20px 0;
    padding-bottom: 16px;
    border-bottom: 1px solid #f1f5f9;
}

/* Reply Form */
.reply-form {
    background: #f9fafb;
    border-radius: 10px;
    border: 1px solid #e5e5e5;
    padding: 20px;
    margin-bottom: 32px;
}

.form-group {
    margin-bottom: 16px;
}

.form-textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.9375rem;
    color: #1e293b;
    background: white;
    resize: vertical;
    min-height: 100px;
    transition: all 0.2s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.form-textarea:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.textarea-hint {
    text-align: right;
    font-size: 0.75rem;
    color: #94a3b8;
    margin-top: 6px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #4338ca;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Replies List */
.replies-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.no-replies {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
}

.no-replies-icon {
    font-size: 3rem;
    margin-bottom: 12px;
}

.no-replies p {
    margin: 0;
    font-size: 0.9375rem;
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
    padding: 28px;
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

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.form-select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #1f2937;
    background: white;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-select:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 20px;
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
@media (max-width: 768px) {
    .thread-show {
        padding: 24px 16px;
    }
}
</style>
