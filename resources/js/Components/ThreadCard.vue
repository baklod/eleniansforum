<template>
    <div class="thread-row">
        <div class="thread-main">
            <div class="thread-top-meta">
                <CategoryBadge :category="thread.category" />
            </div>

            <h3 class="thread-title-container">
                <Link :href="`/threads/${thread.id}`" class="thread-title">
                    {{ thread.title }}
                </Link>
                <span v-if="thread.is_pinned" class="badge badge-pinned"><Pin :size="10" />Pinned</span>
            </h3>

            <p class="thread-excerpt">{{ excerpt }}</p>

            <div class="thread-meta">
                <span class="meta-text"><Clock :size="12" /> {{ formattedDate }}</span>
                <span class="meta-dot">·</span>
                <span class="meta-text"><MessageCircle :size="12" /> {{ thread.replies_count || 0 }} replies</span>
                
                <span class="meta-dot reaction-divider">·</span>
                <button @click.prevent="toggleReaction('heart')" class="meta-text reaction-btn heart-btn" :class="{ 'active': thread.user_reaction === 'heart' }">
                    <Heart :size="12" class="meta-icon" :fill="thread.user_reaction === 'heart' ? 'currentColor' : 'none'" />
                    {{ thread.hearts_count || 0 }}
                </button>
                <button @click.prevent="toggleReaction('up')" class="meta-text reaction-btn up-btn" :class="{ 'active': thread.user_reaction === 'up' }">
                    <ThumbsUp :size="12" class="meta-icon" :fill="thread.user_reaction === 'up' ? 'currentColor' : 'none'" />
                    {{ thread.upvotes_count || 0 }}
                </button>
                <button @click.prevent="toggleReaction('down')" class="meta-text reaction-btn down-btn" :class="{ 'active': thread.user_reaction === 'down' }">
                    <ThumbsDown :size="12" class="meta-icon" :fill="thread.user_reaction === 'down' ? 'currentColor' : 'none'" />
                    {{ thread.downvotes_count || 0 }}
                </button>
            </div>
        </div>
        <div class="thread-stats">
            <span class="views-text"><Eye :size="12" /> {{ thread.views_count || 0 }} views</span>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Pin, MessageCircle, Eye, Clock } from 'lucide-vue-next';
import { Heart, ThumbsUp, ThumbsDown } from 'lucide-vue-next';
import CategoryBadge from './CategoryBadge.vue';

const props = defineProps({
    thread: {
        type: Object,
        required: true
    }
});

const excerpt = computed(() => {
    const text = props.thread.body || '';
    return text.length > 120 ? text.substring(0, 120) + '...' : text;
});

const toggleReaction = (type) => {
    router.post(`/threads/${props.thread.id}/react`, { type }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const formattedDate = computed(() => {
    const date = new Date(props.thread.created_at);
    const now = new Date();
    const diff = now - date;
    
    // Less than 1 hour
    if (diff < 3600000) {
        const minutes = Math.floor(diff / 60000);
        return minutes < 1 ? 'Just now' : `${minutes}m ago`;
    }
    
    // Less than 24 hours
    if (diff < 86400000) {
        const hours = Math.floor(diff / 3600000);
        return `${hours}h ago`;
    }
    
    // Less than 7 days
    if (diff < 604800000) {
        const days = Math.floor(diff / 86400000);
        return `${days}d ago`;
    }
    
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
    });
});
</script>

<style scoped>
.thread-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 32px;
    border-bottom: 1px solid #e5e5e5;
    background: #ffffff;
    transition: background 0.15s ease;
}

.thread-row:hover {
    background: #fdfdfc;
}

.thread-main {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.thread-excerpt {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.5;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-width: 680px;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.thread-title-container {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
}

.thread-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    text-decoration: none;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.thread-title:hover {
    text-decoration: underline;
}

.badge-pinned {
    background-color: #ffedd5;
    color: #c2410c;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 500;
}

.thread-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.meta-text {
    font-size: 0.875rem;
    color: #6b7280;
}

.meta-dot {
    color: #d1d5db;
    font-size: 0.875rem;
}

.thread-stats {
    display: flex;
    align-items: center;
}

.views-text {
    font-size: 0.875rem;
    color: #6b7280;
}

.reaction-divider {
    margin-left: 8px;
}

.reaction-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-family: inherit;
    transition: color 0.15s ease;
    padding: 0;
}

.reaction-btn .meta-icon {
    color: #9ca3af;
    transition: color 0.15s ease;
}

.reaction-btn { color: #6b7280; }
.reaction-btn .meta-icon { color: #9ca3af; transition: color 0.15s ease; }

/* Heart — rose */
.reaction-btn.heart-btn.active { color: #e11d48; }
.reaction-btn.heart-btn.active .meta-icon { color: #e11d48; }
.reaction-btn.heart-btn:hover { color: #be123c; }
.reaction-btn.heart-btn:hover .meta-icon { color: #be123c; }

/* ThumbsUp — emerald */
.reaction-btn.up-btn.active { color: #10b981; }
.reaction-btn.up-btn.active .meta-icon { color: #10b981; }
.reaction-btn.up-btn:hover { color: #059669; }
.reaction-btn.up-btn:hover .meta-icon { color: #059669; }

/* ThumbsDown — red */
.reaction-btn.down-btn.active { color: #ef4444; }
.reaction-btn.down-btn.active .meta-icon { color: #ef4444; }
.reaction-btn.down-btn:hover { color: #dc2626; }
.reaction-btn.down-btn:hover .meta-icon { color: #dc2626; }

@media (max-width: 640px) {
    .thread-row {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px;
        gap: 12px;
    }
    
    .thread-stats {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>
