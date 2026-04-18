<template>
    <ForumLayout>
        <Head>
            <component is="script" src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></component>
        </Head>
        <div class="about-container">
            <div class="about-header">
                <div class="lottie-wrapper">
                    <lottie-player 
                        src="/animations/About%20Us%20Team.json" 
                        background="transparent" 
                        speed="1" 
                        style="width: 300px; height: 300px; margin: 0 auto;" 
                        loop 
                        autoplay
                    ></lottie-player>
                </div>
                <h1 class="page-title">About Elenians</h1>
                <p class="page-subtitle">The platform for open, anonymous discussions.</p>
            </div>

            <div class="about-content">
                <div class="content-section">
                    <h2>Our Mission</h2>
                    <p>
                        Elenians is designed to be a safe, accessible, and completely anonymous 
                        platform where individuals can share their thoughts, ask questions, and 
                        engage in meaningful discussions without the need for an account.
                    </p>
                </div>

                <div class="content-section">
                    <h2>How It Works</h2>
                    <ul class="features-list">
                        <li>
                            <div class="feature-icon">👤</div>
                            <div class="feature-text">
                                <strong>Complete Anonymity</strong>
                                <p>No sign-ups, no tracking. We use secure device identifiers to ensure your experience remains anonymous yet functional.</p>
                            </div>
                        </li>
                        <li>
                            <div class="feature-icon">💬</div>
                            <div class="feature-text">
                                <strong>Start Discussions</strong>
                                <p>Create threads on various topics, share your opinions, and connect with other users in a safe environment.</p>
                            </div>
                        </li>
                        <li>
                            <div class="feature-icon">🛡️</div>
                            <div class="feature-text">
                                <strong>Community Moderated</strong>
                                <p>Our community helps keep the platform clean through a comprehensive reporting and moderation system.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="content-section info-card">
                    <h3>Community Guidelines</h3>
                    <p>To maintain a healthy environment for everyone, we ask all users to follow basic guidelines:</p>
                    <ul>
                        <li>Be respectful to others.</li>
                        <li>Do not post spam, malicious links, or illegal content.</li>
                        <li>Avoid hate speech, harassment, and personal attacks.</li>
                        <li>Help us out by reporting inappropriate content using the flag button.</li>
                    </ul>
                </div>
                
                <div class="back-action">
                    <Link href="/" class="btn btn-primary">Back to Forum</Link>
                </div>
            </div>
        </div>
    </ForumLayout>
</template>

<script setup>
import { Link, Head } from '@inertiajs/vue3';
import ForumLayout from '../../Layouts/ForumLayout.vue';
</script>

<style scoped>
.about-container {
    width: 100%;
    padding: 32px 40px;
    box-sizing: border-box;
    max-width: 800px;
    margin: 0 auto;
}

.about-header {
    text-align: center;
    margin-bottom: 48px;
    padding-bottom: 32px;
    border-bottom: 1px solid #e5e5e5;
    position: relative;
}

.lottie-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 16px;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #111827;
    margin: 0 0 12px 0;
    letter-spacing: -0.025em;
}

.page-subtitle {
    font-size: 1.125rem;
    color: #6b7280;
    margin: 0;
}

.about-content {
    display: flex;
    flex-direction: column;
    gap: 40px;
}

.content-section h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 16px 0;
}

.content-section p {
    font-size: 1.0625rem;
    line-height: 1.7;
    color: #4b5563;
    margin: 0;
}

.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.features-list li {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.feature-icon {
    font-size: 1.5rem;
    background: #f3f4f6;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    flex-shrink: 0;
}

.feature-text strong {
    display: block;
    font-size: 1.125rem;
    color: #1f2937;
    margin-bottom: 4px;
}

.feature-text p {
    font-size: 0.9375rem;
    color: #6b7280;
    margin: 0;
}

.info-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 32px;
}

.info-card h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 16px 0;
}

.info-card ul {
    margin: 16px 0 0 0;
    padding-left: 20px;
    color: #4b5563;
}

.info-card li {
    margin-bottom: 8px;
    line-height: 1.5;
}

.info-card li:last-child {
    margin-bottom: 0;
}

.back-action {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.btn-primary {
    background: #4f46e5;
    color: white;
}

.btn-primary:hover {
    background: #4338ca;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

@media (max-width: 640px) {
    .about-container {
        padding: 24px 20px;
    }
    
    .page-title {
        font-size: 2rem;
    }
}
</style>
