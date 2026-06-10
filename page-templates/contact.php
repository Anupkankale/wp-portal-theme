<?php
/**
 * Template Name: Contact
 *
 * @package anup-theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="container">
            <h1>Let's Work Together</h1>
            <p>Have a project in mind or want to join the trading community? I'd love to hear from you. I typically respond within 24 hours.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-2">
                <div>
                    <h2 class="text-2xl mb-6">Send a Message</h2>
                    <div class="card">
                        <form id="contact-form">
                            <div class="grid-2 gap-4 mb-4">
                                <div class="form-group mb-0">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text" id="name" name="name" class="form-input" placeholder="John Doe" required>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" id="email" name="email" class="form-input" placeholder="john@example.com" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="subject">Project Type</label>
                                <select id="subject" name="subject" class="form-input">
                                    <option value="wordpress">WordPress Development</option>
                                    <option value="ai">AI Integration</option>
                                    <option value="trading">Trading Membership</option>
                                    <option value="other">Other Inquiry</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="message">Message</label>
                                <textarea id="message" name="message" class="form-input" placeholder="Tell me about your project..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block text-lg py-3">Send Message</button>
                        </form>
                    </div>
                </div>

                <div class="flex flex-col gap-8">
                    <div class="card">
                        <h2 class="text-xl mb-6">Contact Details</h2>
                        <ul class="flex flex-col gap-6">
                            <li class="flex items-start gap-4">
                                <div class="text-2xl bg-slate-50 p-3 rounded-md border border-color">📍</div>
                                <div>
                                    <span class="block font-bold text-primary mb-1">Location</span>
                                    <span class="text-muted">Mumbai, Maharashtra, India</span>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="text-2xl bg-slate-50 p-3 rounded-md border border-color">✉️</div>
                                <div>
                                    <span class="block font-bold text-primary mb-1">Email</span>
                                    <span class="text-muted">hello@anupkankale.com</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="card bg-green-50 border-green-100 shadow-none">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-3 h-3 bg-green-500 rounded-full inline-block animate-pulse"></span>
                            <h3 class="text-success m-0 uppercase tracking-wide text-sm font-bold">Currently Available</h3>
                        </div>
                        <p class="text-green-700 text-sm m-0">I'm currently accepting new freelance projects and consulting inquiries.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.w-3 { width: 0.75rem; }
.h-3 { height: 0.75rem; }
.bg-green-500 { background-color: var(--green-500); }
.text-green-700 { color: var(--green-700); }
.rounded-full { border-radius: 9999px; }
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
</style>

<?php
get_footer();
