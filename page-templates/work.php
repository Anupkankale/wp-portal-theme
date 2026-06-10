<?php
/**
 * Template Name: Work
 *
 * @package anup-theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="container">
            <h1>Things I've Built</h1>
            <p>A showcase of my engineering projects, from custom WordPress ecosystems to AI-powered automation tools.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-3">
                <div class="card flex flex-col">
                    <div class="text-5xl mb-6 bg-slate-50 p-8 text-center rounded-md border border-color">🚀</div>
                    <h3 class="text-xl mb-2">Saasinator</h3>
                    <p class="text-muted mb-4 flex-grow">A comprehensive SaaS framework built on top of WordPress, featuring subscription management, automated billing, and a custom user dashboard.</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="badge badge-blue">WordPress</span>
                        <span class="badge badge-blue">PHP</span>
                        <span class="badge badge-blue">SaaS</span>
                    </div>
                    <a href="#" class="btn btn-secondary btn-block">View Case Study</a>
                </div>

                <div class="card flex flex-col">
                    <div class="text-5xl mb-6 bg-slate-50 p-8 text-center rounded-md border border-color">🤖</div>
                    <h3 class="text-xl mb-2">AI Chatbot Plugin</h3>
                    <p class="text-muted mb-4 flex-grow">A custom WordPress plugin that integrates OpenAI's GPT-4 to provide intelligent customer support and content generation directly within the dashboard.</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="badge badge-green">AI</span>
                        <span class="badge badge-green">React</span>
                        <span class="badge badge-green">LLM</span>
                    </div>
                    <a href="#" class="btn btn-secondary btn-block">View Case Study</a>
                </div>

                <div class="card flex flex-col">
                    <div class="text-5xl mb-6 bg-slate-50 p-8 text-center rounded-md border border-color">✈️</div>
                    <h3 class="text-xl mb-2">TrendzyTours</h3>
                    <p class="text-muted mb-4 flex-grow">A high-traffic travel booking engine with real-time API integrations, custom search algorithms, and a seamless checkout experience.</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="badge badge-amber">Vue.js</span>
                        <span class="badge badge-amber">Laravel</span>
                        <span class="badge badge-amber">API</span>
                    </div>
                    <a href="#" class="btn btn-secondary btn-block">View Case Study</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-white border-t border-color">
        <div class="container text-center">
            <div class="text-5xl mb-6 bg-slate-50 p-6 inline-block rounded-full border border-color">🌟</div>
            <h2 class="text-3xl mb-4">Open Source & Core Contributions</h2>
            <p class="text-lg text-muted max-w-2xl mx-auto mb-8">I am a proud contributor to the WordPress Core project, helping to build the software that powers over 40% of the web.</p>
            
            <div class="flex justify-center gap-6 flex-wrap mb-12">
                <div class="card bg-slate-50 px-8 py-4 text-center">
                    <span class="block text-3xl font-bold text-primary mb-1">25+</span>
                    <span class="text-xs font-bold text-muted uppercase tracking-wide">Patches Merged</span>
                </div>
                <div class="card bg-slate-50 px-8 py-4 text-center">
                    <span class="block text-3xl font-bold text-primary mb-1">WP 6.4</span>
                    <span class="text-xs font-bold text-muted uppercase tracking-wide">Core Contributor</span>
                </div>
            </div>
            
            <a href="https://profiles.wordpress.org/anupkankale/" target="_blank" class="btn btn-primary text-lg px-8 py-3">View WordPress.org Profile</a>
        </div>
    </section>
</main>

<?php
get_footer();
