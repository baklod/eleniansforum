<template>
    <AdminLayout title="Settings">
        <div class="settings-page">

            <!-- LEFT COLUMN: Site Identity + Posting Rules -->
            <div class="settings-col">

                <!-- Site Identity -->
                <div class="settings-card">
                    <div class="card-header">
                        <h2 class="section-title">Site identity</h2>
                        <p class="section-desc">Basic information displayed across the forum</p>
                    </div>
                    <div class="card-divider"></div>
                    <form @submit.prevent="confirmSave('identity')" class="settings-form">
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Forum name</label>
                                <span class="setting-hint">Shown in the browser tab and sidebar logo.</span>
                            </div>
                            <div class="setting-control">
                                <input v-model="identity.forum_name" type="text" class="setting-input" placeholder="Your forum name">
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Tagline</label>
                                <span class="setting-hint">Short description below the forum name.</span>
                            </div>
                            <div class="setting-control">
                                <input v-model="identity.tagline" type="text" class="setting-input" placeholder="Short tagline...">
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Notice bar text</label>
                                <span class="setting-hint">The info bar shown to visitors at the top of the thread list.</span>
                            </div>
                            <div class="setting-control">
                                <textarea v-model="identity.notice_bar_text" class="setting-textarea" rows="3" placeholder="Notice bar message..."></textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" @click="resetIdentity" class="btn btn-outline">Discard</button>
                            <button type="submit" class="btn btn-outline btn-save" :disabled="isSaving">Save changes</button>
                        </div>
                    </form>
                </div>

                <!-- Posting Rules -->
                <div class="settings-card">
                    <div class="card-header">
                        <h2 class="section-title">Posting rules</h2>
                        <p class="section-desc">Control how and when anonymous devices can post</p>
                    </div>
                    <div class="card-divider"></div>
                    <form @submit.prevent="confirmSave('rules')" class="settings-form">
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Allow new threads</label>
                                <span class="setting-hint">When off, visitors can read and reply but not create new threads.</span>
                            </div>
                            <div class="setting-control-toggle">
                                <button type="button" class="toggle-switch" :class="{ on: rules.allow_threads }" @click="rules.allow_threads = !rules.allow_threads" role="switch" :aria-checked="rules.allow_threads">
                                    <span class="toggle-thumb"></span>
                                </button>
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Allow replies</label>
                                <span class="setting-hint">When off, all posting is disabled. Read-only mode.</span>
                            </div>
                            <div class="setting-control-toggle">
                                <button type="button" class="toggle-switch" :class="{ on: rules.allow_replies }" @click="rules.allow_replies = !rules.allow_replies" role="switch" :aria-checked="rules.allow_replies">
                                    <span class="toggle-thumb"></span>
                                </button>
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Rate limit (posts per hour)</label>
                                <span class="setting-hint">Max posts a single device can make per hour. Prevents spam bursts.</span>
                            </div>
                            <div class="setting-control-small">
                                <input v-model.number="rules.rate_limit" type="number" min="1" max="1000" class="setting-input-small">
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Max thread title length</label>
                                <span class="setting-hint">Character limit for thread titles.</span>
                            </div>
                            <div class="setting-control-small">
                                <input v-model.number="rules.max_title_length" type="number" min="10" max="500" class="setting-input-small">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" @click="resetRules" class="btn btn-outline">Discard</button>
                            <button type="submit" class="btn btn-outline btn-save" :disabled="isSaving">Save changes</button>
                        </div>
                    </form>
                </div>

            </div><!-- /left col -->

            <!-- RIGHT COLUMN: Admin Account + Danger Zone -->
            <div class="settings-col">

                <!-- Admin Account -->
                <div class="settings-card">
                    <div class="card-header">
                        <h2 class="section-title">Admin account</h2>
                        <p class="section-desc">Change your login credentials</p>
                    </div>
                    <div class="card-divider"></div>
                    <form @submit.prevent="saveCredentials" class="settings-form">
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">Email address</label>
                                <span class="setting-hint">Used to log in to this admin panel.</span>
                            </div>
                            <div class="setting-control">
                                <input v-model="credentials.email" type="email" class="setting-input" placeholder="admin@example.com">
                            </div>
                        </div>
                        <div class="card-divider"></div>
                        <div class="setting-row">
                            <div class="setting-info">
                                <label class="setting-label">New password</label>
                                <span class="setting-hint">Leave blank to keep your current password.</span>
                            </div>
                            <div class="setting-control">
                                <input v-model="credentials.password" type="password" class="setting-input" placeholder="New password...">
                                <input v-if="credentials.password" v-model="credentials.password_confirmation" type="password" class="setting-input setting-input-mt" placeholder="Confirm new password...">
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" @click="resetCredentials" class="btn btn-outline">Discard</button>
                            <button type="submit" class="btn btn-outline btn-save" :disabled="isSavingCredentials">
                                {{ isSavingCredentials ? 'Updating...' : 'Update credentials' }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Danger Zone -->
                <div class="settings-card danger-card">
                    <div class="card-header danger-header">
                        <h2 class="section-title danger-title">Danger zone</h2>
                        <p class="section-desc danger-desc">These actions are irreversible. Proceed with caution.</p>
                    </div>
                    <div class="card-divider"></div>
                    <div class="danger-row">
                        <div class="setting-info">
                            <span class="setting-label">Clear all banned devices</span>
                            <span class="setting-hint">Removes all device bans. All previously banned UUIDs can post again.</span>
                        </div>
                        <button @click="confirmAction('clear-bans')" class="btn btn-outline">Clear all bans</button>
                    </div>
                    <div class="card-divider"></div>
                    <div class="danger-row">
                        <div class="setting-info">
                            <span class="setting-label">Delete all threads</span>
                            <span class="setting-hint">Permanently deletes every thread and reply. Cannot be undone.</span>
                        </div>
                        <button @click="confirmAction('delete-content')" class="btn btn-outline">Wipe all content</button>
                    </div>
                </div>

            </div><!-- /right col -->

        </div>

        <!-- Confirmation Modal -->
        <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
            <div class="modal">
                <h3 class="modal-title">{{ modalConfig.title }}</h3>
                <p class="modal-desc">{{ modalConfig.desc }}</p>

                <!-- Change summary for non-danger modals -->
                <ul v-if="modalConfig.changes && modalConfig.changes.length" class="modal-changes">
                    <li v-for="c in modalConfig.changes" :key="c.label">
                        <span class="change-label">{{ c.label }}</span>
                        <span class="change-value">{{ c.value }}</span>
                    </li>
                </ul>

                <!-- Type-to-confirm for danger actions -->
                <div v-if="modalConfig.requiresConfirm" class="modal-confirm-section">
                    <p class="modal-confirm-text">Type <strong>{{ modalConfig.confirmWord }}</strong> to confirm:</p>
                    <input v-model="modalConfirmInput" type="text" class="modal-input" :placeholder="modalConfig.confirmWord">
                </div>

                <div class="modal-actions">
                    <button @click="showModal = false" class="btn btn-outline">Cancel</button>
                    <button @click="executeAction" class="btn" :class="modalConfig.isDanger ? 'btn-danger' : 'btn-primary'" :disabled="isProcessing || (modalConfig.requiresConfirm && modalConfirmInput !== modalConfig.confirmWord)">
                        {{ isProcessing ? 'Processing...' : modalConfig.action }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Toast Notifications -->
        <transition-group name="toast" tag="div" class="toast-container">
            <div v-for="t in toasts" :key="t.id" class="toast" :class="'toast-' + t.type">
                <svg v-if="t.type === 'success'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ t.message }}</span>
            </div>
        </transition-group>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    admin: Object,
    settings: Object,
});

const isSaving = ref(false);
const isSavingCredentials = ref(false);
const isProcessing = ref(false);
const toasts = ref([]);

const showToast = (message, type = 'success') => {
    const id = Date.now();
    toasts.value.push({ id, message, type });
    setTimeout(() => { toasts.value = toasts.value.filter(t => t.id !== id); }, 3000);
};

// Site Identity
const identity = ref({
    forum_name: props.settings?.forum_name || '',
    tagline: props.settings?.tagline || '',
    notice_bar_text: props.settings?.notice_bar_text || '',
});
const identityOriginal = ref({ ...identity.value });
const resetIdentity = () => Object.assign(identity.value, identityOriginal.value);

// Posting Rules
const rules = ref({
    allow_threads: props.settings?.allow_threads ?? true,
    allow_replies: props.settings?.allow_replies ?? true,
    rate_limit: props.settings?.rate_limit ?? 10,
    max_title_length: props.settings?.max_title_length ?? 150,
});
const rulesOriginal = ref({ ...rules.value });
const resetRules = () => Object.assign(rules.value, rulesOriginal.value);

// Modal Logic
const showModal = ref(false);
const modalConfirmInput = ref('');
const modalConfig = ref({});
const activeSection = ref('');

const confirmSave = (section) => {
    activeSection.value = section;

    if (section === 'identity') {
        modalConfig.value = {
            title: 'Save site identity?',
            desc: 'The following changes will be visible across the forum immediately.',
            action: 'Confirm & Save',
            isDanger: false,
            requiresConfirm: false,
            changes: [
                { label: 'Forum name', value: identity.value.forum_name || '(empty)' },
                { label: 'Tagline', value: identity.value.tagline || '(empty)' },
                { label: 'Notice bar', value: identity.value.notice_bar_text || '(empty)' },
            ],
        };
    } else {
        modalConfig.value = {
            title: 'Save posting rules?',
            desc: 'These settings control what anonymous visitors can do on the forum.',
            action: 'Confirm & Save',
            isDanger: false,
            requiresConfirm: false,
            changes: [
                { label: 'Allow new threads', value: rules.value.allow_threads ? 'Enabled' : 'Disabled' },
                { label: 'Allow replies', value: rules.value.allow_replies ? 'Enabled' : 'Disabled' },
                { label: 'Rate limit', value: rules.value.rate_limit + ' posts / hour' },
                { label: 'Max title length', value: rules.value.max_title_length + ' characters' },
            ],
        };
    }

    showModal.value = true;
};

const confirmAction = (action) => {
    activeSection.value = action;
    const configs = {
        'clear-bans': {
            title: 'Clear all bans',
            desc: 'This will remove every device ban. All previously banned UUIDs will be able to post again immediately.',
            confirmWord: 'clear',
            action: 'Clear all bans',
            isDanger: true,
            requiresConfirm: true,
            route: '/admin/settings/clear-bans',
        },
        'delete-content': {
            title: 'Delete all content',
            desc: 'This will permanently delete every thread and reply in the forum. This cannot be undone.',
            confirmWord: 'delete',
            action: 'Wipe all content',
            isDanger: true,
            requiresConfirm: true,
            route: '/admin/settings/delete-content',
        },
    };
    modalConfig.value = configs[action];
    modalConfirmInput.value = '';
    showModal.value = true;
};

const executeAction = () => {
    isProcessing.value = true;

    let postRoute, postData;
    if (activeSection.value === 'identity') {
        postRoute = '/admin/settings/site-identity';
        postData = { ...identity.value };
    } else if (activeSection.value === 'rules') {
        postRoute = '/admin/settings/posting-rules';
        postData = { ...rules.value };
    } else {
        postRoute = modalConfig.value.route;
        postData = {};
    }

    router.post(postRoute, postData, {
        onSuccess: () => {
            if (activeSection.value === 'identity') identityOriginal.value = { ...identity.value };
            if (activeSection.value === 'rules') rulesOriginal.value = { ...rules.value };
            showToast('Settings saved successfully.');
            showModal.value = false;
        },
        onError: () => {
            showToast('Something went wrong. Please check your input.', 'error');
        },
        onFinish: () => { isProcessing.value = false; }
    });
};

// Credentials
const credentials = ref({ email: props.admin?.email || '', password: '', password_confirmation: '' });
const resetCredentials = () => { credentials.value = { email: props.admin?.email || '', password: '', password_confirmation: '' }; };
const saveCredentials = () => {
    isSavingCredentials.value = true;
    router.post('/admin/settings/credentials', credentials.value, {
        onSuccess: () => showToast('Credentials updated'),
        onFinish: () => { isSavingCredentials.value = false; }
    });
};
</script>

<style scoped>
.settings-page { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }
.settings-col { display: flex; flex-direction: column; gap: 24px; }
.settings-card { background: white; border: 1px solid #e5e5e5; border-radius: 8px; overflow: hidden; }
.card-header { padding: 20px 24px 16px; }
.section-title { font-size: 0.9375rem; font-weight: 600; color: #111827; margin: 0 0 4px; }
.section-desc { font-size: 0.8125rem; color: #6b7280; margin: 0; }
.card-divider { height: 1px; background: #f0f0f0; }
.settings-form { display: flex; flex-direction: column; }
.setting-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 32px; padding: 20px 24px; }
.setting-info { flex: 1; display: flex; flex-direction: column; gap: 3px; }
.setting-label { font-size: 0.875rem; font-weight: 500; color: #111827; }
.setting-hint { font-size: 0.8rem; color: #9ca3af; line-height: 1.5; }
.setting-control { flex-shrink: 0; width: 220px; }
.setting-input { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; color: #111827; background: white; box-sizing: border-box; }
.setting-input:focus { outline: none; border-color: #9ca3af; }
.setting-input-mt { margin-top: 8px; }
.setting-textarea { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; color: #111827; background: white; box-sizing: border-box; resize: vertical; }
.setting-textarea:focus { outline: none; border-color: #9ca3af; }
.setting-control-toggle { flex-shrink: 0; display: flex; align-items: center; }
.toggle-switch { position: relative; width: 44px; height: 24px; border-radius: 9999px; background: #d1d5db; border: none; cursor: pointer; transition: background 0.2s; padding: 0; }
.toggle-switch.on { background: #4f46e5; }
.toggle-thumb { position: absolute; left: 3px; top: 3px; width: 18px; height: 18px; border-radius: 50%; background: white; transition: transform 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
.toggle-switch.on .toggle-thumb { transform: translateX(20px); }
.setting-control-small { flex-shrink: 0; width: 80px; }
.setting-input-small { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; color: #111827; text-align: center; }
.setting-input-small:focus { outline: none; border-color: #9ca3af; }
.card-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 24px; border-top: 1px solid #f0f0f0; background: #fafafa; }
.btn { display: inline-flex; align-items: center; justify-content: center; padding: 8px 18px; border-radius: 8px; font-size: 0.875rem; font-weight: 500; cursor: pointer; border: 1px solid transparent; transition: all 0.2s; }
.btn-outline { background: white; border-color: #d1d5db; color: #374151; }
.btn-outline:hover { background: #f9fafb; border-color: #9ca3af; }
.btn-save { background: #4f46e5; color: white; }
.btn-secondary { background: #f3f4f6; color: #374151; border-color: #e5e7eb; }
.btn-danger { background: #dc2626; color: white; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }
.danger-card { border-color: #fca5a5; }
.danger-header { background: #fff5f5; }
.danger-title { color: #991b1b; }
.danger-desc { color: #b91c1c; }
.danger-row { display: flex; align-items: center; justify-content: space-between; gap: 32px; padding: 20px 24px; }
.btn-primary { background: #4f46e5; color: white; border-color: #4f46e5; }
.btn-primary:hover:not(:disabled) { background: #4338ca; }
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); display: flex; align-items: center; justify-content: center; z-index: 1000; padding: 20px; backdrop-filter: blur(2px); }
.modal { background: white; border-radius: 16px; padding: 28px; width: 100%; max-width: 440px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); animation: modal-in 0.18s ease; }
@keyframes modal-in { from { transform: translateY(10px) scale(0.97); opacity: 0; } to { transform: none; opacity: 1; } }
.modal-title { font-size: 1.0625rem; font-weight: 600; color: #1e293b; margin: 0 0 8px; }
.modal-desc { font-size: 0.875rem; color: #64748b; line-height: 1.6; margin: 0 0 16px; }
.modal-changes { list-style: none; padding: 0; margin: 0 0 20px; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; }
.modal-changes li { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding: 9px 14px; font-size: 0.8375rem; border-bottom: 1px solid #f3f4f6; }
.modal-changes li:last-child { border-bottom: none; }
.change-label { color: #6b7280; flex-shrink: 0; }
.change-value { color: #111827; font-weight: 500; text-align: right; max-width: 56%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.modal-confirm-text { font-size: 0.875rem; color: #374151; margin: 0 0 8px; }
.modal-input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.875rem; margin-bottom: 20px; box-sizing: border-box; font-family: monospace; }
.modal-input:focus { outline: none; border-color: #9ca3af; }
.modal-actions { display: flex; gap: 12px; justify-content: flex-end; }
.toast-container { position: fixed; bottom: 24px; right: 24px; z-index: 9999; display: flex; flex-direction: column; gap: 8px; }
.toast { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 10px; font-size: 0.875rem; font-weight: 500; box-shadow: 0 8px 24px rgba(0,0,0,0.14); }
.toast-success { background: #1a1f2e; color: #e2e8f0; }
.toast-error { background: #7f1d1d; color: #fee2e2; }
.toast-enter-active, .toast-leave-active { transition: all 0.28s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(8px); }
@media (max-width: 900px) { .settings-page { grid-template-columns: 1fr; } }
@media (max-width: 640px) { .setting-row, .danger-row { flex-direction: column; gap: 12px; } .setting-control, .setting-control-small { width: 100%; } }
</style>
