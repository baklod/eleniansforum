<template>
    <div class="verify-page">
        <Head>
            <title>Verifying Location</title>
            <component is="script" src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></component>
        </Head>
        <div class="verify-container">
            <div class="logo-area">
                <h1>Elenians Thread</h1>
            </div>

            <div v-if="state === 'initializing'" class="status-box initializing">
                <lottie-player 
                    src="/animations/search.json" 
                    background="transparent" 
                    speed="1" 
                    style="width: 300px; height: 300px" 
                    loop 
                    autoplay
                ></lottie-player>
                <h2>Verifying Location...</h2>
                <p>Please allow location access when prompted.</p>
                <p class="subtext">This forum is exclusively for residents of Brgy. Santa Elena, Bula, Camarines Sur.</p>

                <button class="btn btn-primary mt-4" @click="requestLocation">
                    Initialize Location
                </button>
            </div>

            <div v-if="state === 'locating'" class="status-box locating">
                <lottie-player 
                    src="/animations/search.json" 
                    background="transparent" 
                    speed="1.5" 
                    style="width: 150px; height: 150px" 
                    loop 
                    autoplay
                ></lottie-player>
                <h2>Acquiring GPS Signal...</h2>
                <p>This may take a few seconds depending on your device.</p>
            </div>

            <div v-if="state === 'failed'" class="status-box failed">
                <lottie-player 
                    src="/animations/Access%20location.json" 
                    background="transparent" 
                    speed="1" 
                    style="width: 110px; height: 110px" 
                    loop 
                    autoplay
                ></lottie-player>
                <h2>Access Denied</h2>
                <p class="error-msg">{{ errorMessage }}</p>
                <p class="subtext mt-4">This website is exclusively for residents of Brgy. Santa Elena, Bula.</p>
                
                <button class="btn btn-outline mt-4" @click="requestLocation">
                    Try Again
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { MapPinOff } from 'lucide-vue-next';

const props = defineProps({
    status: String,
    errors: Object,
});

// state can be: 'initializing', 'locating', 'failed'
const state = ref(props.status === 'failed' ? 'failed' : 'initializing');
const errorMessage = ref(props.errors?.location || 'Your location could not be verified.');

const requestLocation = () => {
    state.value = 'locating';
    errorMessage.value = '';

    if (!navigator.geolocation) {
        state.value = 'failed';
        errorMessage.value = 'Geolocation is not supported by your browser.';
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            const { latitude, longitude } = position.coords;
            
            router.post('/verify-location', {
                latitude,
                longitude,
            }, {
                preserveState: true,
                onSuccess: () => {
                    // if it fails server-side, it will redirect back with errors
                    // if successful, it redirects to forum.index
                },
                onError: (errors) => {
                    state.value = 'failed';
                    if (errors.location) {
                        errorMessage.value = errors.location;
                    }
                }
            });
        },
        (error) => {
            state.value = 'failed';
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage.value = "You denied the request for Geolocation. Please allow location access in your browser settings to enter.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage.value = "Location information is unavailable.";
                    break;
                case error.TIMEOUT:
                    errorMessage.value = "The request to get user location timed out.";
                    break;
                default:
                    errorMessage.value = "An unknown error occurred while retrieving location.";
                    break;
            }
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
};

// Auto-trigger on mount if not already failed
onMounted(() => {
    if (state.value === 'initializing') {
        // We wait for user to click to avoid annoying pop-up block on some strict browsers,
        // but since they explicitly want it to block in front, automatic prompting is fine.
        requestLocation();
    }
});
</script>

<style scoped>
.verify-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    font-family: 'Inter', system-ui, sans-serif;
}

.verify-container {
    width: 100%;
    max-width: 480px;
    padding: 40px;
    text-align: center;
}

.logo-area {
    margin-bottom: 40px;
}

.logo-area h1 {
    font-size: 2rem;
    font-weight: 800;
    color: #111827;
    margin: 0;
    letter-spacing: -0.05em;
}

.status-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 32px;
    background: #fdfdfd;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
}

.status-box h2 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    margin: 24px 0 12px 0;
}

.status-box p {
    font-size: 0.9375rem;
    color: #4b5563;
    line-height: 1.6;
    margin: 0 0 8px 0;
}

.status-box .subtext {
    font-size: 0.8125rem;
    color: #9ca3af;
}

.error-msg {
    color: #dc2626 !important;
    font-weight: 500;
}

.icon-spin {
    animation: spin 1.5s linear infinite;
    color: #4b5563;
}

.text-blue {
    color: #3b82f6;
}

.icon-danger {
    color: #ef4444;
}

.mt-4 {
    margin-top: 16px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 0.9375rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    border: none;
    font-family: inherit;
}

.btn-primary {
    background-color: #4f46e5;
    color: white;
}

.btn-primary:hover {
    background-color: #4338ca;
}

.btn-outline {
    background-color: transparent;
    border: 1px solid #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background-color: #f3f4f6;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@media (max-width: 480px) {
    .verify-container {
        padding: 24px;
    }
    .status-box {
        padding: 24px 16px;
    }
}
</style>
