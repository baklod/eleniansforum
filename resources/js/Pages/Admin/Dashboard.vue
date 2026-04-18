<template>
    <AdminLayout title="Dashboard">
        <template #header-actions>
            <button class="btn btn-outline" style="margin-right: 12px;">Export report</button>
            <Link href="/admin/announcements/create" class="btn btn-outline">+ New announcement</Link>
        </template>

        <div class="dashboard">
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-label">Total threads</div>
                        <div class="stat-value">{{ stats?.total_threads || 0 }}</div>
                        <div class="stat-trend trend-up">+{{ stats?.threads_this_week || 0 }} this week</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-label">Total replies</div>
                        <div class="stat-value">{{ stats?.total_replies || 0 }}</div>
                        <div class="stat-trend trend-up">+{{ stats?.replies_this_week || 0 }} this week</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-label">Active devices</div>
                        <div class="stat-value">{{ stats?.active_devices || 0 }}</div>
                        <div class="stat-trend trend-up">+{{ stats?.devices_today || 0 }} today</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-label">Pending reports</div>
                        <div class="stat-value">{{ stats?.pending_reports || 0 }}</div>
                        <div class="stat-trend trend-down">{{ stats?.pending_reports > 0 ? 'Needs review' : 'All clear' }}</div>
                    </div>
                </div>
            </div>

            <!-- Recent threads -->
            <div class="table-card">
                <div class="card-header">
                    <h3 class="card-title">Recent threads</h3>
                    <Link href="/admin/threads" class="btn btn-outline">View all</Link>
                </div>
                
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>TITLE</th>
                            <th>CATEGORY</th>
                            <th>REPLIES</th>
                            <th>POSTED</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="thread in recentThreads" :key="thread.id">
                            <td class="title-cell">{{ thread.title }}</td>
                            <td>
                                <span class="category-badge" :style="{ color: thread.category?.color || '#3b82f6', backgroundColor: (thread.category?.color || '#3b82f6') + '20' }">
                                    {{ thread.category?.name || 'Uncategorized' }}
                                </span>
                            </td>
                            <td>{{ thread.replies_count || 0 }}</td>
                            <td class="time-cell">{{ formatTime(thread.created_at) }}</td>
                            <td>
                                <a :href="`/threads/${thread.id}`" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">View</a>
                            </td>
                        </tr>
                        <tr v-if="!recentThreads || recentThreads.length === 0">
                            <td colspan="5" style="text-align: center; color: #6b7280; padding: 24px;">No threads yet</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Bottom Section -->
            <div class="bottom-grid">
                <!-- Reported content -->
                <div class="table-card">
                    <div class="card-header">
                        <h3 class="card-title">Reported content <span class="badge-red">{{ stats?.pending_reports || 0 }} open</span></h3>
                    </div>
                    
                    <div class="report-list">
                        <div v-if="!recentReports || recentReports.length === 0" style="padding: 24px; text-align: center; color: #6b7280;">
                            No pending reports
                        </div>
                        <div v-for="report in recentReports" :key="report.id" class="report-row">
                            <div class="report-dot"></div>
                            <div class="report-info">
                                <div class="report-meta">Reported {{ formatTime(report.created_at) }}</div>
                                <div class="report-reason">- {{ report.reason }}</div>
                            </div>
                            <div class="report-actions">
                                <button class="btn btn-outline btn-sm" style="margin-right: 8px;">Dismiss</button>
                                <button class="btn btn-outline btn-sm">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Categories activity -->
                <div class="table-card">
                    <div class="card-header">
                        <h3 class="card-title">Categories activity</h3>
                        <Link href="/admin/categories" class="btn btn-outline">Manage</Link>
                    </div>
                    
                    <div class="category-list">
                        <div v-if="!categoriesActivity || categoriesActivity.length === 0" style="padding: 24px; text-align: center; color: #6b7280;">
                            No categories
                        </div>
                        <div v-for="category in categoriesActivity" :key="category.id" class="cat-row">
                            <div class="cat-name">{{ category.name }}</div>
                            <div class="cat-progress-container">
                                <div class="cat-progress-bar" :style="{ width: ((category.threads_count / maxCategoryThreads) * 100) + '%' }"></div>
                            </div>
                            <div class="cat-count">{{ category.threads_count }} threads</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    stats: Object,
    recentThreads: Array,
    recentReports: Array,
    categoriesActivity: Array
});

const formatTime = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = Math.max(0, now - date);
    
    if (diff < 3600000) {
        const minutes = Math.floor(diff / 60000);
        return minutes < 1 ? 'Just now' : `${minutes} m ago`;
    }
    
    if (diff < 86400000) {
        const hours = Math.floor(diff / 3600000);
        return `${hours} hrs ago`;
    }
    
    const days = Math.floor(diff / 86400000);
    return `${days} day${days > 1 ? 's' : ''} ago`;
};

const maxCategoryThreads = props.categoriesActivity?.length > 0 
    ? Math.max(...props.categoriesActivity.map(c => c.threads_count)) 
    : 1;
</script>

<style scoped>
.dashboard {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 24px;
    border: 1px solid #e5e5e5;
}

.stat-content {
    display: flex;
    flex-direction: column;
}

.stat-label {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 8px;
}

.stat-value {
    font-size: 2.25rem;
    font-weight: 700;
    color: #111827;
    line-height: 1;
    margin-bottom: 8px;
}

.stat-trend {
    font-size: 0.75rem;
    font-weight: 600;
}

.trend-up {
    color: #16a34a;
}

.trend-down {
    color: #dc2626;
}

/* Table Card */
.table-card {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e5e5;
    overflow: hidden;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-bottom: 1px solid #e5e5e5;
}

.card-title {
    font-size: 1rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.badge-red {
    background: #fee2e2;
    color: #dc2626;
    font-size: 0.7rem;
    padding: 2px 8px;
    border-radius: 9999px;
    font-weight: 600;
}

/* Table */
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

.recent-table tr:last-child td {
    border-bottom: none;
}

.title-cell {
    font-weight: 600;
    color: #111827;
    max-width: 250px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.category-badge {
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
}

.time-cell {
    color: #6b7280;
}

/* Bottom Grid */
.bottom-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

/* Report List */
.report-row {
    display: flex;
    align-items: flex-start;
    padding: 16px 24px;
    border-bottom: 1px solid #f3f4f6;
    gap: 16px;
}

.report-row:last-child {
    border-bottom: none;
}

.report-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #ef4444;
    margin-top: 6px;
    flex-shrink: 0;
}

.report-info {
    flex: 1;
}

.report-meta {
    font-size: 0.8125rem;
    color: #6b7280;
    margin-bottom: 4px;
    line-height: 1.4;
}

.report-reason {
    font-size: 0.8125rem;
    color: #111827;
    display: block;
}

.report-actions {
    display: flex;
    flex-shrink: 0;
}

/* Category List */
.cat-row {
    display: flex;
    align-items: center;
    padding: 16px 24px;
    border-bottom: 1px solid #f3f4f6;
    gap: 16px;
}

.cat-row:last-child {
    border-bottom: none;
}

.cat-name {
    width: 120px;
    font-weight: 600;
    font-size: 0.875rem;
    color: #111827;
}

.cat-progress-container {
    flex: 1;
    height: 6px;
    background: #f3f4f6;
    border-radius: 9999px;
    overflow: hidden;
}

.cat-progress-bar {
    height: 100%;
    background: #2563eb;
    border-radius: 9999px;
}

.cat-count {
    width: 80px;
    text-align: right;
    font-size: 0.8125rem;
    color: #6b7280;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 16px;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-outline {
    background: white;
    border: 1px solid #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 0.8125rem;
}

/* Responsive */
@media (max-width: 1024px) {
    .bottom-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .recent-table {
        display: block;
        overflow-x: auto;
    }
}
</style>
