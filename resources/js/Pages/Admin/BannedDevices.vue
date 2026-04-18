<template>
    <AdminLayout title="Banned devices">
        <div class="banned-layout">

            <!-- LEFT COLUMN: Info + Table -->
            <div class="left-col">

                <!-- Info Box -->
                <div class="info-box">
                    <p>Banning a device blocks its UUID cookie from posting.</p>
                    <ul>
                        <li>Clearing cookies creates a new identity — bans are best-effort.</li>
                    </ul>
                </div>

                <!-- Table Header -->
                <div class="table-header">
                    <div class="table-header-left">
                        <span class="table-heading">Banned devices</span>
                        <span class="banned-count-badge">{{ totalActive }} banned</span>
                    </div>
                    <div class="tabs">
                        <Link 
                            href="/admin/banned-devices?status=active" 
                            class="tab-small"
                            :class="{ active: filters.status === 'active' }"
                        >Active</Link>
                        <Link 
                            href="/admin/banned-devices?status=expired" 
                            class="tab-small"
                            :class="{ active: filters.status === 'expired' }"
                        >Expired</Link>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="ban-table">
                            <thead>
                                <tr>
                                    <th>DEVICE UUID</th>
                                    <th>REASON</th>
                                    <th>BANNED</th>
                                    <th>STATUS</th>
                                    <th v-if="filters.status === 'active'"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="ban in bannedDevices.data" :key="ban.id">
                                    <td>
                                        <code class="uuid-code">{{ truncateUUID(ban.device_uuid) }}</code>
                                    </td>
                                    <td>
                                        <span class="reason-text">{{ truncateText(ban.reason, 12) }}</span>
                                    </td>
                                    <td>
                                        <span class="meta-text">{{ formatShort(ban.banned_at) }}</span>
                                    </td>
                                    <td>
                                        <span class="status-dot active-dot" v-if="filters.status === 'active'">B</span>
                                        <span class="status-dot expired-dot" v-else>E</span>
                                    </td>
                                    <td v-if="filters.status === 'active'">
                                        <button 
                                            @click="confirmUnban(ban)"
                                            class="unban-btn"
                                        >
                                            <ShieldCheck :size="13" /> Unban
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div v-if="bannedDevices.data.length === 0" class="empty-state">
                        <ShieldCheck :size="40" class="empty-icon" />
                        <p>{{ emptyMessage }}</p>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="bannedDevices.last_page > 1" class="pagination-footer">
                    <span class="pagination-info">
                        Showing {{ bannedDevices.from }}–{{ bannedDevices.to }} of {{ bannedDevices.total }}
                    </span>
                    <div class="pagination-controls">
                        <component
                            v-for="(link, key) in paginationLinks"
                            :key="key"
                            :is="link.url ? 'Link' : 'span'"
                            :href="link.url"
                            class="page-btn"
                            :class="{ active: link.active, disabled: !link.url, 'prev-next': link.label.includes('Previous') || link.label.includes('Next') }"
                            v-html="cleanLabel(link.label)"
                        />
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Ban Form -->
            <div class="right-col">
                <div class="form-card">
                    <h3 class="form-title">Ban a device</h3>

                    <form @submit.prevent="banDevice" class="ban-form">
                        <div class="form-group">
                            <label class="form-label">Device UUID</label>
                            <input
                                v-model="newBan.device_uuid"
                                type="text"
                                class="form-input"
                                placeholder="Paste UUID here..."
                                required
                                maxlength="36"
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Reason</label>
                            <div class="select-wrapper">
                                <select v-model="newBan.reason" class="form-select" required>
                                    <option value="" disabled>Select a reason...</option>
                                    <option value="Spam">Spam</option>
                                    <option value="Inappropriate">Inappropriate</option>
                                    <option value="Harassment">Harassment</option>
                                    <option value="Misinformation">Misinformation</option>
                                    <option value="Other">Other</option>
                                </select>
                                <ChevronDown :size="16" class="select-chevron" />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Notes (optional)</label>
                            <textarea
                                v-model="newBan.notes"
                                class="form-textarea"
                                placeholder="Internal notes about this ban..."
                                rows="3"
                            ></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ban Duration</label>
                            <div class="duration-presets">
                                <button
                                    v-for="preset in durationPresets"
                                    :key="preset.value"
                                    type="button"
                                    class="preset-btn"
                                    :class="{ active: newBan.durationPreset === preset.value }"
                                    @click="selectPreset(preset.value)"
                                >{{ preset.label }}</button>
                            </div>
                            <div v-if="newBan.durationPreset === 'custom'" class="custom-duration">
                                <div class="custom-duration-row">
                                    <div class="duration-field">
                                        <label class="duration-sublabel">Hours</label>
                                        <input
                                            v-model.number="newBan.customHours"
                                            type="number" min="0" max="8760"
                                            class="duration-input"
                                            placeholder="e.g. 48"
                                            @input="newBan.customDate = ''"
                                        >
                                    </div>
                                    <span class="duration-or">or pick a date</span>
                                    <div class="duration-field">
                                        <label class="duration-sublabel">Until</label>
                                        <input
                                            v-model="newBan.customDate"
                                            type="datetime-local"
                                            class="duration-input"
                                            @input="newBan.customHours = ''"
                                        >
                                    </div>
                                </div>
                            </div>
                            <p class="duration-note" v-if="newBan.durationPreset !== 'permanent' && newBan.durationPreset !== 'custom'">
                                Expires: {{ computedFormExpiry }}
                            </p>
                            <p class="duration-note permanent-note" v-if="newBan.durationPreset === 'permanent'">
                                This ban will never expire.
                            </p>
                        </div>

                        <div class="warning-box">
                            <AlertTriangle :size="16" class="warning-icon" />
                            <p>The UUID is stored from the device cookie visible in reports. Clearing cookies bypasses the ban.</p>
                        </div>

                        <button type="submit" class="ban-submit-btn" :disabled="isBanning">
                            {{ isBanning ? 'Banning...' : 'Ban this device' }}
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Unban Confirmation Modal -->
        <div v-if="showUnbanModal" class="modal-overlay" @click.self="showUnbanModal = false">
            <div class="modal">
                <h3 class="modal-title">Remove Ban</h3>
                <p class="modal-desc">
                    Are you sure you want to unban this device?
                </p>
                <code class="uuid-display">{{ deviceToUnban?.device_uuid }}</code>
                <div class="modal-actions">
                    <button @click="showUnbanModal = false" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button @click="unbanDevice" class="btn btn-primary" :disabled="isUnbanning">
                        {{ isUnbanning ? 'Removing...' : 'Remove Ban' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ShieldCheck, ChevronDown, AlertTriangle } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    bannedDevices: Object,
    filters: Object,
    totalActive: Number,
});

const newBan = ref({
    device_uuid: '',
    reason: '',
    notes: '',
    expires_at: '',
    durationPreset: '24h',
    customHours: '',
    customDate: '',
});

const durationPresets = [
    { label: '1 hour', value: '1h' },
    { label: '24 hours', value: '24h' },
    { label: '7 days', value: '7d' },
    { label: '30 days', value: '30d' },
    { label: 'Permanent', value: 'permanent' },
    { label: 'Custom', value: 'custom' },
];

const selectPreset = (value) => {
    newBan.value.durationPreset = value;
    newBan.value.customHours = '';
    newBan.value.customDate = '';
};

const computedFormExpiry = computed(() => {
    const preset = newBan.value.durationPreset;
    const maps = { '1h': 1, '24h': 24, '7d': 168, '30d': 720 };
    if (maps[preset]) {
        const exp = new Date(Date.now() + maps[preset] * 3600000);
        return exp.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }
    return '';
});

const getBanExpiresAt = () => {
    const preset = newBan.value.durationPreset;
    if (preset === 'permanent') return null;
    if (preset === 'custom') {
        if (newBan.value.customDate) return newBan.value.customDate;
        if (newBan.value.customHours) {
            return new Date(Date.now() + newBan.value.customHours * 3600000).toISOString();
        }
        return null;
    }
    const maps = { '1h': 1, '24h': 24, '7d': 168, '30d': 720 };
    return maps[preset] ? new Date(Date.now() + maps[preset] * 3600000).toISOString() : null;
};

const deviceToUnban = ref(null);
const showUnbanModal = ref(false);
const isBanning = ref(false);
const isUnbanning = ref(false);

const emptyMessage = computed(() => {
    return props.filters.status === 'active' 
        ? 'No active bans. Great job!' 
        : 'No expired bans yet.';
});

// Formatters
const truncateUUID = (uuid) => {
    if (!uuid) return '...';
    return uuid.substring(0, 4) + '...';
};

const truncateText = (text, len) => {
    if (!text) return '';
    return text.length > len ? text.substring(0, len) + '...' : text;
};

const formatShort = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const days = Math.floor(diff / 86400000);
    const weeks = Math.floor(days / 7);
    if (days < 1) return 'Today';
    if (days < 7) return `${days} d.`;
    return `${weeks} wk.`;
};

// actions
const banDevice = () => {
    isBanning.value = true;
    router.post('/admin/banned-devices', {
        device_uuid: newBan.value.device_uuid,
        reason: newBan.value.reason,
        expires_at: getBanExpiresAt(),
    }, {
        onSuccess: () => {
            newBan.value = { device_uuid: '', reason: '', notes: '', expires_at: '', durationPreset: '24h', customHours: '', customDate: '' };
            isBanning.value = false;
        },
        onError: () => {
            isBanning.value = false;
        }
    });
};

const confirmUnban = (ban) => {
    deviceToUnban.value = ban;
    showUnbanModal.value = true;
};

const unbanDevice = () => {
    if (!deviceToUnban.value) return;
    isUnbanning.value = true;
    router.delete(`/admin/banned-devices/${deviceToUnban.value.id}`, {
        onFinish: () => {
            isUnbanning.value = false;
            showUnbanModal.value = false;
            deviceToUnban.value = null;
        }
    });
};

// Pagination
const paginationLinks = computed(() => {
    return props.bannedDevices.links?.filter(link => 
        link.label === '&laquo; Previous' || link.label === 'Next &raquo;' || !isNaN(link.label)
    ) || [];
});

const cleanLabel = (label) => {
    if (label.includes('Previous')) return 'Prev';
    if (label.includes('Next')) return 'Next';
    return label;
};
</script>

<style scoped>
/* Two-column wrapper */
.banned-layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 24px;
    align-items: start;
}

/* ── LEFT COLUMN ── */
.left-col {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* Info Box */
.info-box {
    background: #fdf8f0;
    border: 1px solid #e8d5b0;
    border-radius: 8px;
    padding: 16px 20px;
    font-size: 0.875rem;
    color: #6b5b3e;
    line-height: 1.6;
}

.info-box p { margin: 0 0 8px; }

.info-box ul {
    margin: 0;
    padding-left: 18px;
}

.info-box li { margin-bottom: 2px; }

/* Table Header Row */
.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.table-heading {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #111827;
}

.banned-count-badge {
    background: #f3f4f6;
    color: #6b7280;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 9999px;
}

/* Mini Tabs */
.tabs { display: flex; gap: 4px; }

.tab-small {
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #6b7280;
    text-decoration: none;
    transition: all 0.2s;
    border: 1px solid transparent;
}

.tab-small:hover { background: #f3f4f6; }
.tab-small.active { background: #1e293b; color: white; }

/* Table */
.table-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    overflow: hidden;
}

.table-responsive { overflow-x: auto; }

.ban-table {
    width: 100%;
    border-collapse: collapse;
}

.ban-table th {
    text-align: left;
    padding: 10px 16px;
    font-size: 0.65rem;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border-bottom: 1px solid #e5e5e5;
    background: #fafafa;
}

.ban-table td {
    padding: 12px 16px;
    font-size: 0.8125rem;
    color: #374151;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.ban-table tr:last-child td { border-bottom: none; }
.ban-table tr:hover td { background: #f9fafb; }

.uuid-code {
    font-family: monospace;
    font-size: 0.8125rem;
    color: #4b5563;
    background: #f3f4f6;
    padding: 2px 8px;
    border-radius: 4px;
}

.reason-text {
    color: #374151;
    font-size: 0.8125rem;
}

.meta-text { color: #9ca3af; font-size: 0.8125rem; }

/* Status Dots */
.status-dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    font-size: 0.6rem;
    font-weight: 700;
    color: white;
}

.active-dot { background: #7c3aed; }
.expired-dot { background: #9ca3af; }

/* Unban button */
.unban-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    cursor: pointer;
    background: white;
    border: 1px solid #d1d5db;
    color: #374151;
    transition: all 0.2s;
}

.unban-btn:hover { background: #f0fdf4; border-color: #22c55e; color: #15803d; }

/* Empty State */
.empty-state {
    text-align: center;
    padding: 48px 20px;
    color: #9ca3af;
}

.empty-icon { margin-bottom: 10px; color: #d1d5db; }

/* Pagination */
.pagination-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-info { font-size: 0.8125rem; color: #6b7280; }
.pagination-controls { display: flex; gap: 4px; }

.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    background: white;
    color: #374151;
    font-size: 0.8125rem;
    text-decoration: none;
    transition: all 0.2s;
}

.page-btn.prev-next { padding: 0 12px; }
.page-btn:hover:not(.disabled):not(.active) { background: #f3f4f6; }
.page-btn.active { background: #1e293b; color: white; border-color: #1e293b; }
.page-btn.disabled { opacity: 0.4; cursor: not-allowed; }

/* ── RIGHT COLUMN ── */
.right-col { position: sticky; top: 24px; }

.form-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    padding: 24px;
}

.form-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 20px;
}

.ban-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.form-group { display: flex; flex-direction: column; gap: 6px; }

.form-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #374151;
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    color: #111827;
    background: white;
    transition: border-color 0.2s;
    box-sizing: border-box;
    font-family: inherit;
    resize: vertical;
}

.form-input::placeholder,
.form-textarea::placeholder { color: #9ca3af; }

.form-input:focus,
.form-textarea:focus {
    outline: none;
    border-color: #9ca3af;
    box-shadow: 0 0 0 1px #9ca3af;
}

/* Select */
.select-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.form-select {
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

.form-select:focus { outline: none; border-color: #9ca3af; }

.select-chevron {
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
    margin-bottom: 8px;
}

.preset-btn {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 20px;
    font-size: 0.75rem;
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
    gap: 8px;
    flex-wrap: wrap;
}

.duration-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
    min-width: 100px;
}

.duration-sublabel {
    font-size: 0.72rem;
    color: #6b7280;
    font-weight: 500;
}

.duration-input {
    padding: 7px 9px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.8125rem;
    color: #111827;
    width: 100%;
    box-sizing: border-box;
}

.duration-input:focus { outline: none; border-color: #9ca3af; }

.duration-or {
    font-size: 0.72rem;
    color: #9ca3af;
    white-space: nowrap;
    align-self: flex-end;
    padding-bottom: 7px;
}

.duration-note {
    font-size: 0.75rem;
    color: #6b7280;
    margin: 4px 0 0;
}

.permanent-note { color: #dc2626; font-weight: 500; }

/* Warning Box */
.warning-box {
    display: flex;
    gap: 10px;
    background: #fef3c7;
    border: 1px solid #fde68a;
    border-radius: 6px;
    padding: 12px 14px;
    font-size: 0.8125rem;
    color: #92400e;
    line-height: 1.5;
}

.warning-icon { flex-shrink: 0; margin-top: 1px; color: #d97706; }
.warning-box p { margin: 0; }

/* Ban Submit Button */
.ban-submit-btn {
    width: 100%;
    padding: 12px;
    background: #7c2d12;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.9375rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.ban-submit-btn:hover:not(:disabled) { background: #9a3412; }
.ban-submit-btn:disabled { opacity: 0.6; cursor: not-allowed; }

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
    margin: 0 0 12px;
}

.uuid-display {
    display: block;
    margin-bottom: 20px;
    padding: 10px;
    background: #f1f5f9;
    border-radius: 6px;
    font-family: monospace;
    font-size: 0.8125rem;
    color: #475569;
    word-break: break-all;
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
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-secondary { background: #f3f4f6; color: #374151; border-color: #e5e7eb; }
.btn-secondary:hover { background: #e5e7eb; }
.btn-primary { background: #1e293b; color: white; }
.btn-primary:hover:not(:disabled) { background: #0f172a; }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

/* Responsive */
@media (max-width: 900px) {
    .banned-layout {
        grid-template-columns: 1fr;
    }
    .right-col { position: static; }
}
</style>
