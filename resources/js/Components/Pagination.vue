<template>
    <nav v-if="links.length > 3" class="pagination">
        <div class="pagination-container">
            <!-- Previous Button -->
            <Link
                v-if="prevUrl"
                :href="prevUrl"
                class="page-btn page-nav"
                preserve-scroll
            >
                ← Previous
            </Link>
            <span v-else class="page-btn page-nav disabled">
                ← Previous
            </span>

            <!-- Page Numbers -->
            <div class="page-numbers">
                <template v-for="(link, index) in visibleLinks" :key="index">
                    <Link
                        v-if="link.url && !link.active"
                        :href="link.url"
                        class="page-btn page-number"
                        preserve-scroll
                    >
                        {{ link.label }}
                    </Link>
                    <span
                        v-else-if="link.active"
                        class="page-btn page-number active"
                    >
                        {{ link.label }}
                    </span>
                    <span
                        v-else-if="link.label === '...'"
                        class="page-ellipsis"
                    >
                        ...
                    </span>
                </template>
            </div>

            <!-- Next Button -->
            <Link
                v-if="nextUrl"
                :href="nextUrl"
                class="page-btn page-nav"
                preserve-scroll
            >
                Next →
            </Link>
            <span v-else class="page-btn page-nav disabled">
                Next →
            </span>
        </div>

        <!-- Info -->
        <div class="pagination-info">
            Showing {{ from }} to {{ to }} of {{ total }} results
        </div>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true
    },
    from: {
        type: Number,
        default: 0
    },
    to: {
        type: Number,
        default: 0
    },
    total: {
        type: Number,
        default: 0
    }
});

// Filter out the prev/next links from the main array
const visibleLinks = computed(() => {
    return props.links.filter((link, index) => {
        // Skip first (prev) and last (next) links
        return index !== 0 && index !== props.links.length - 1;
    });
});

const prevUrl = computed(() => {
    const prevLink = props.links[0];
    return prevLink?.url || null;
});

const nextUrl = computed(() => {
    const nextLink = props.links[props.links.length - 1];
    return nextLink?.url || null;
});
</script>

<style scoped>
.pagination {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #e2e8f0;
}

.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.page-numbers {
    display: flex;
    gap: 4px;
}

.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
    border: 1px solid transparent;
    background: transparent;
    color: #09090b;
}

.page-nav {
    color: #09090b;
}

.page-nav:hover:not(.disabled) {
    background: #f4f4f5;
}

.page-nav.disabled {
    color: #a1a1aa;
    cursor: not-allowed;
    opacity: 0.5;
}

.page-number {
    min-width: 36px;
    height: 36px;
    padding: 0;
    color: #09090b;
    background: transparent;
    border: 1px solid transparent;
}

.page-number:hover {
    background: #f4f4f5;
}

.page-number.active {
    background: #ffffff;
    color: #09090b;
    border: 1px solid #e4e4e7;
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
}

.page-ellipsis {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    color: #94a3b8;
    font-size: 0.875rem;
}

.pagination-info {
    text-align: center;
    margin-top: 16px;
    font-size: 0.8125rem;
    color: #64748b;
}

/* Responsive */
@media (max-width: 640px) {
    .pagination-container {
        gap: 4px;
    }

    .page-nav {
        padding: 8px 12px;
        font-size: 0.8125rem;
    }

    .page-number {
        min-width: 36px;
        height: 36px;
        font-size: 0.8125rem;
    }

    .page-ellipsis {
        min-width: 36px;
        height: 36px;
    }
}
</style>
