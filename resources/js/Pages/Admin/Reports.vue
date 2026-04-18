<template>
    <AdminLayout title="Reports">
        <template #header-actions>
            <button 
                v-if="filters.status === 'open' && counts.open > 0"
                @click="markAllResolved" 
                class="btn btn-outline btn-sm"
                :disabled="isProcessing"
            >
                {{ isProcessing ? 'Resolving...' : 'Mark all resolved' }}
            </button>
        </template>

        <div class="reports-management">

            <!-- Tabs + Reason Filter Row -->
            <div class="controls-row">
                <div class="tabs">
                    <Link 
                        href="/admin/reports?status=open" 
                        class="tab"
                        :class="{ active: filters.status === 'open' }"
                    >
                        Open
                        <span v-if="counts.open > 0" class="tab-badge">{{ counts.open }}</span>
                    </Link>
                    <Link 
                        href="/admin/reports?status=resolved" 
                        class="tab"
                        :class="{ active: filters.status === 'resolved' }"
                    >
                        Resolved
                    </Link>
                </div>

                <!-- Reason Filter -->
                <div class="reason-filter-wrapper">
                    <select 
                        v-model="selectedReason" 
                        @change="applyReasonFilter"
                        class="reason-select"
                    >
                        <option value="">All reasons</option>
                        <option v-for="r in reasons" :key="r" :value="r">{{ capitalize(r) }}</option>
                    </select>
                    <ChevronDown :size="16" class="select-chevron" />
                </div>
            </div>

            <!-- Report Cards -->
            <div class="report-cards">
                <div v-for="report in reports.data" :key="report.id" class="report-card">
                    
                    <!-- Card Top Section: Info + Action Buttons -->
                    <div class="card-top">
                        <div class="card-meta">
                            <span class="content-type-label">{{ getTypeLabel(report) }}</span>
                            <div class="card-title">{{ getContentTitle(report) }}</div>
                            <div class="card-info">
                                Reported {{ formatTime(report.created_at) }} ago · by device 
                                <span class="device-id">#{{ truncate(report.reporter_uuid, 4) }}</span>
                            </div>
                        </div>
                        <div class="card-actions" v-if="filters.status === 'open'">
                            <a 
                                v-if="getThreadId(report)"
                                :href="`/threads/${getThreadId(report)}`" 
                                target="_blank"
                                rel="noopener noreferrer"
                                class="action-btn"
                            >View thread</a>
                            <button @click="banDevice(report)" class="action-btn">Ban device</button>
                            <button @click="dismissReport(report)" class="action-btn">Dismiss</button>
                            <button @click="confirmDelete(report)" class="action-btn action-btn-delete">Delete</button>
                        </div>
                        <div class="card-actions" v-else>
                            <a 
                                v-if="getThreadId(report)"
                                :href="`/threads/${getThreadId(report)}`" 
                                target="_blank"
                                rel="noopener noreferrer"
                                class="action-btn"
                            >View thread</a>
                        </div>
                    </div>

                    <!-- Card Body: Content Snippet -->
                    <div class="card-snippet">
                        <p class="snippet-text">"{{ getContentSnippet(report) }}"</p>
                        <div class="snippet-footer">
                            <span class="reason-badge" :class="reasonClass(report.reason)">
                                {{ capitalize(report.reason) }}
                            </span>
                            <span class="reported-by">Reported by {{ report.reporter_uuid ? '1' : '?' }} device{{ '' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="reports.data.length === 0" class="empty-state">
                    <CheckCircle2 :size="48" class="empty-icon" />
                    <p>{{ emptyMessage }}</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="reports.data.length > 0 && reports.last_page > 1" class="pagination-footer">
                <div class="pagination-info">
                    Showing {{ reports.from }}&ndash;{{ reports.to }} of {{ reports.total }} reports
                </div>
                <div class="pagination-controls">
                    <component
                        v-for="(link, key) in paginationLinks"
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

            <!-- Ban Device Modal -->
            <div v-if="showBanModal" class="modal-overlay" @click.self="showBanModal = false">
                <div class="modal">
                    <h3 class="modal-title">Ban Device</h3>
                    <p class="modal-desc">This will prevent this device from posting. The ban takes effect immediately.</p>
                    
                    <div class="modal-field">
                        <label class="modal-label">Device UUID</label>
                        <code class="uuid-preview">{{ banForm.device_uuid }}</code>
                    </div>

                    <div class="modal-field">
                        <label class="modal-label">Reason</label>
                        <div class="modal-select-wrapper">
                            <select v-model="banForm.reason" class="modal-select">
                                <option value="Spam">Spam</option>
                                <option value="Inappropriate">Inappropriate</option>
                                <option value="Harassment">Harassment</option>
                                <option value="Misinformation">Misinformation</option>
                                <option value="Other">Other</option>
                            </select>
                            <ChevronDown :size="14" class="modal-chevron" />
                        </div>
                    </div>

                    <div class="modal-field">
                        <label class="modal-label">Ban Duration</label>
                        <div class="duration-presets">
                            <button 
                                v-for="preset in durationPresets" 
                                :key="preset.value"
                                type="button"
                                class="preset-btn"
                                :class="{ active: banForm.durationPreset === preset.value }"
                                @click="selectDurationPreset(preset.value)"
                            >{{ preset.label }}</button>
                        </div>
                        <div v-if="banForm.durationPreset === 'custom'" class="custom-duration">
                            <div class="custom-duration-row">
                                <div class="duration-field">
                                    <label class="duration-sublabel">Hours</label>
                                    <input 
                                        v-model.number="banForm.customHours"
                                        type="number" min="0" max="8760"
                                        class="duration-input"
                                        placeholder="0"
                                        @input="clearCustomDate"
                                    >
                                </div>
                                <span class="duration-or">or pick a date</span>
                                <div class="duration-field">
                                    <label class="duration-sublabel">Until</label>
                                    <input 
                                        v-model="banForm.customDate"
                                        type="datetime-local"
                                        class="duration-input"
                                        @input="clearCustomHours"
                                    >
                                </div>
                            </div>
                        </div>
                        <p class="duration-note" v-if="banForm.durationPreset !== 'permanent' && banForm.durationPreset !== 'custom'">
                            Expires: {{ computedExpiry }}
                        </p>
                        <p class="duration-note permanent-note" v-if="banForm.durationPreset === 'permanent'">
                            This ban will never expire.
                        </p>
                    </div>

                    <div class="modal-actions">
                        <button @click="showBanModal = false" class="btn btn-secondary">Cancel</button>
                        <button @click="executeBan" class="btn btn-danger" :disabled="isBanning">
                            {{ isBanning ? 'Banning...' : 'Ban Device' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div v-if="showDeleteModal" class="modal-overlay" @click.self="showDeleteModal = false">
                <div class="modal">
                    <h3 class="modal-title">Delete Reported Content</h3>
                    <p class="modal-desc">
                        This will permanently delete the reported content and mark this report as resolved. 
                        This action cannot be undone.
                    </p>
                    <div class="modal-actions">
                        <button @click="showDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="executeDelete" class="btn btn-danger" :disabled="isProcessing">
                            {{ isProcessing ? 'Deleting...' : 'Delete Content' }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { ChevronDown, CheckCircle2 } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    reports: Object,
    filters: Object,
    counts: Object,
    reasons: Array,
});

const isProcessing = ref(false);
const showDeleteModal = ref(false);
const reportToDelete = ref(null);
const selectedReason = ref(props.filters.reason || '');
const showBanModal = ref(false);
const isBanning = ref(false);
const banForm = ref({ 
    device_uuid: '', 
    reason: 'Spam',
    durationPreset: '24h',
    customHours: '',
    customDate: ''
});

const durationPresets = [
    { label: '1 hour', value: '1h' },
    { label: '24 hours', value: '24h' },
    { label: '7 days', value: '7d' },
    { label: '30 days', value: '30d' },
    { label: 'Permanent', value: 'permanent' },
    { label: 'Custom', value: 'custom' },
];

const selectDurationPreset = (value) => {
    banForm.value.durationPreset = value;
    banForm.value.customHours = '';
    banForm.value.customDate = '';
};

const clearCustomDate = () => { banForm.value.customDate = ''; };
const clearCustomHours = () => { banForm.value.customHours = ''; };

const computedExpiry = computed(() => {
    const preset = banForm.value.durationPreset;
    const now = new Date();
    const maps = { '1h': 1, '24h': 24, '7d': 168, '30d': 720 };
    if (maps[preset]) {
        const exp = new Date(now.getTime() + maps[preset] * 3600000);
        return exp.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }
    return '';
});

const getExpiresAt = () => {
    const preset = banForm.value.durationPreset;
    if (preset === 'permanent') return null;
    if (preset === 'custom') {
        if (banForm.value.customDate) return banForm.value.customDate;
        if (banForm.value.customHours) {
            const exp = new Date(Date.now() + banForm.value.customHours * 3600000);
            return exp.toISOString();
        }
        return null;
    }
    const maps = { '1h': 1, '24h': 24, '7d': 168, '30d': 720 };
    if (maps[preset]) {
        return new Date(Date.now() + maps[preset] * 3600000).toISOString();
    }
    return null;
};

const emptyMessage = computed(() => {
    switch (props.filters.status) {
        case 'open': return 'No pending reports. Great job!';
        case 'resolved': return 'No resolved reports yet.';
        default: return 'No reports found.';
    }
});

// Helpers
const capitalize = (str) => str ? str.charAt(0).toUpperCase() + str.slice(1) : '';

const truncate = (str, len) => {
    if (!str) return '???';
    return str.substring(str.length - len);
};

const getTypeLabel = (report) => {
    return report.reportable_type?.includes('Thread') ? 'THREAD' : 'REPLY';
};

const getContentTitle = (report) => {
    if (!report.reportable) return '[Content deleted]';
    if (report.reportable_type?.includes('Thread')) {
        return report.reportable.title || 'Untitled Thread';
    }
    const body = report.reportable.body || '';
    return body.length > 60 ? body.substring(0, 60) + '...' : body;
};

const getContentSnippet = (report) => {
    if (!report.reportable) return '[Content unavailable]';
    const body = report.reportable_type?.includes('Thread') 
        ? report.reportable.body 
        : report.reportable.body;
    if (!body) return '[No content]';
    return body.length > 120 ? body.substring(0, 120) + '...' : body;
};

const getThreadId = (report) => {
    if (report.reportable_type?.includes('Thread')) {
        return report.reportable?.id;
    }
    return report.reportable?.thread_id || null;
};

const formatTime = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const minutes = Math.floor(diff / 60000);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    if (minutes < 60) return `${minutes} mins`;
    if (hours < 24) return `${hours} hrs`;
    return `${days} days`;
};

const reasonClass = (reason) => {
    const map = {
        spam: 'reason-spam',
        inappropriate: 'reason-inappropriate',
        harassment: 'reason-harassment',
        misinformation: 'reason-misinformation',
    };
    return map[reason?.toLowerCase()] || 'reason-default';
};

// Actions
const applyReasonFilter = () => {
    const params = new URLSearchParams();
    params.set('status', props.filters.status || 'open');
    if (selectedReason.value) params.set('reason', selectedReason.value);
    router.get('/admin/reports?' + params.toString());
};

const markAllResolved = () => {
    if (!confirm('This will delete ALL reported content and resolve all open reports. Continue?')) return;
    isProcessing.value = true;
    router.post('/admin/reports/resolve-all', {}, {
        onFinish: () => { isProcessing.value = false; }
    });
};

const dismissReport = (report) => {
    router.post(`/admin/reports/${report.id}/dismiss`, {}, { preserveScroll: true });
};

const banDevice = (report) => {
    const uuid = report.reportable?.device_uuid || report.reporter_uuid;
    if (!uuid) return alert('No device UUID found for this report.');
    banForm.value = { device_uuid: uuid, reason: report.reason ? capitalize(report.reason) : 'Spam' };
    showBanModal.value = true;
};

const executeBan = () => {
    isBanning.value = true;
    router.post('/admin/banned-devices', {
        device_uuid: banForm.value.device_uuid,
        reason: banForm.value.reason,
        expires_at: getExpiresAt(),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            isBanning.value = false;
            showBanModal.value = false;
        },
        onError: () => {
            isBanning.value = false;
        }
    });
};

const confirmDelete = (report) => {
    reportToDelete.value = report;
    showDeleteModal.value = true;
};

const executeDelete = () => {
    if (!reportToDelete.value) return;
    isProcessing.value = true;
    router.post(`/admin/reports/${reportToDelete.value.id}/resolve`, {}, {
        preserveScroll: true,
        onFinish: () => {
            isProcessing.value = false;
            showDeleteModal.value = false;
            reportToDelete.value = null;
        }
    });
};

// Pagination
const paginationLinks = computed(() => {
    return props.reports.links?.filter(link => {
        return link.label === '&laquo; Previous' || 
               link.label === 'Next &raquo;' ||
               !isNaN(link.label);
    }) || [];
});

const cleanLabel = (label) => {
    if (label.includes('Previous')) return 'Prev';
    if (label.includes('Next')) return 'Next';
    return label;
};
</script>

<style scoped>
.reports-management {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* --- Buttons --- */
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

.btn-sm { padding: 6px 14px; font-size: 0.8125rem; }

.btn-outline {
    background: white;
    border-color: #d1d5db;
    color: #374151;
}

.btn-outline:hover { background: #f9fafb; }

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #e5e7eb;
    padding: 8px 16px;
}

.btn-danger {
    background: #dc2626;
    color: white;
    border: none;
    padding: 8px 16px;
}

.btn-danger:hover:not(:disabled) { background: #b91c1c; }
.btn-danger:disabled { opacity: 0.6; cursor: not-allowed; }

/* --- Controls Row (Tabs + Reason Filter) --- */
.controls-row {
    display: flex;
    align-items: center;
    gap: 16px;
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 8px 12px;
}

.tabs {
    display: flex;
    gap: 4px;
}

.tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    transition: all 0.2s ease;
}

.tab:hover { background: #f3f4f6; color: #374151; }

.tab.active {
    background: #4f46e5;
    color: white;
}

.tab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    background: #ef4444;
    color: white;
    font-size: 0.6875rem;
    font-weight: 700;
    border-radius: 9999px;
}

.tab.active .tab-badge {
    background: rgba(255, 255, 255, 0.35);
}

/* Reason Filter */
.reason-filter-wrapper {
    margin-left: auto;
    position: relative;
    display: inline-flex;
    align-items: center;
}

.reason-select {
    appearance: none;
    padding: 8px 36px 8px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #374151;
    background: white;
    cursor: pointer;
}

.reason-select:focus { outline: none; border-color: #9ca3af; }

.select-chevron {
    position: absolute;
    right: 10px;
    color: #6b7280;
    pointer-events: none;
}

/* --- Report Cards --- */
.report-cards {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.report-card {
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    overflow: hidden;
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 24px;
    gap: 24px;
}

.card-meta {
    flex: 1;
    min-width: 0;
}

.content-type-label {
    display: block;
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #9ca3af;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.card-title {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.4;
    margin-bottom: 6px;
}

.card-info {
    font-size: 0.8125rem;
    color: #6b7280;
}

.device-id {
    font-family: monospace;
    color: #4b5563;
}

/* Action Buttons in Card */
.card-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-shrink: 0;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    padding: 7px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #374151;
    background: white;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
}

.action-btn:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.action-btn-delete {
    border-color: #fca5a5;
    color: #dc2626;
}

.action-btn-delete:hover {
    background: #fef2f2;
    border-color: #ef4444;
}

/* Snippet Block */
.card-snippet {
    background: #f9fafb;
    border-top: 1px solid #f0f0f0;
    padding: 16px 24px;
}

.snippet-text {
    font-style: italic;
    color: #374151;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0 0 10px 0;
}

.snippet-footer {
    display: flex;
    align-items: center;
    gap: 12px;
}

.reason-badge {
    display: inline-flex;
    padding: 2px 10px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
}

.reason-spam { background: #fef9c3; color: #854d0e; }
.reason-inappropriate { background: #fee2e2; color: #991b1b; }
.reason-harassment { background: #fce7f3; color: #9d174d; }
.reason-misinformation { background: #e0e7ff; color: #3730a3; }
.reason-default { background: #f3f4f6; color: #4b5563; }

.reported-by {
    font-size: 0.8125rem;
    color: #9ca3af;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: #9ca3af;
    background: white;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
}

.empty-icon {
    margin-bottom: 12px;
    color: #d1d5db;
}

/* Pagination */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
}

.pagination-info { font-size: 0.8125rem; color: #6b7280; }

.pagination-controls { display: flex; gap: 4px; }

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

.page-btn.prev-next { padding: 0 14px; }
.page-btn:hover:not(.disabled):not(.active) { background: #f3f4f6; }
.page-btn.active { background: #4f46e5; color: white; border-color: #4f46e5; }
.page-btn.disabled { opacity: 0.4; cursor: not-allowed; }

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
    padding: 28px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 12px;
}

.modal-desc {
    font-size: 0.9375rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0 0 24px;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

/* Ban modal specific fields */
.modal-field {
    margin-bottom: 16px;
}

.modal-label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.uuid-preview {
    display: block;
    padding: 10px 12px;
    background: #f1f5f9;
    border-radius: 6px;
    font-family: monospace;
    font-size: 0.8rem;
    color: #475569;
    word-break: break-all;
}

.modal-select-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.modal-select {
    width: 100%;
    padding: 10px 36px 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    color: #111827;
    background: white;
    appearance: none;
    cursor: pointer;
}

.modal-select:focus { outline: none; border-color: #9ca3af; }

.modal-chevron {
    position: absolute;
    right: 10px;
    color: #6b7280;
    pointer-events: none;
}

/* Duration Picker */
.duration-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
}

.preset-btn {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 20px;
    font-size: 0.8125rem;
    font-weight: 500;
    cursor: pointer;
    background: white;
    color: #374151;
    transition: all 0.15s;
}

.preset-btn:hover { border-color: #9ca3af; background: #f9fafb; }

.preset-btn.active {
    background: #1e293b;
    color: white;
    border-color: #1e293b;
}

.custom-duration { margin-top: 8px; }

.custom-duration-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.duration-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
    min-width: 120px;
}

.duration-sublabel {
    font-size: 0.75rem;
    color: #6b7280;
    font-weight: 500;
}

.duration-input {
    padding: 8px 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    color: #111827;
    width: 100%;
    box-sizing: border-box;
}

.duration-input:focus { outline: none; border-color: #9ca3af; }

.duration-or {
    font-size: 0.75rem;
    color: #9ca3af;
    white-space: nowrap;
    align-self: flex-end;
    padding-bottom: 8px;
}

.duration-note {
    font-size: 0.75rem;
    color: #6b7280;
    margin: 6px 0 0;
}

.permanent-note { color: #dc2626; font-weight: 500; }

/* Responsive */
@media (max-width: 768px) {
    .controls-row { flex-wrap: wrap; }
    .card-top { flex-direction: column; }
    .card-actions { justify-content: flex-start; }
    .reason-filter-wrapper { margin-left: 0; }
}
</style>
