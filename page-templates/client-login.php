<?php
/**
 * Template Name: Client Login
 *
 * @package anup-theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="section flex items-center justify-center min-h-screen bg-slate-50">
        <div class="card w-full max-w-md shadow-md" style="max-width: 420px; width: 100%;">
            <div class="text-center mb-8">
                <h1 class="text-2xl mb-2">Welcome Back</h1>
                <p class="text-muted text-sm">Please sign in to your account.</p>
            </div>
            
            <?php
            if ( isset( $_GET['login'] ) && $_GET['login'] == 'failed' ) {
                echo '<div class="bg-red-50 text-danger p-4 rounded-md border border-red-100 mb-6 text-sm text-center">Invalid username or password. Please try again.</div>';
            }

            if ( ! is_user_logged_in() ) {
                wp_login_form( array(
                    'redirect' => home_url( '/index.php?pagename=client-portal' ),
                    'form_id' => 'custom-login-form',
                    'label_username' => 'Email / Username',
                    'label_password' => 'Password',
                    'label_log_in' => 'Sign In',
                    'remember' => true,
                ) );
            }
            ?>
        </div>
    </section>
</main>

<style>
.min-h-screen { min-height: 80vh; }
#custom-login-form p { margin-bottom: 1.25rem; }
#custom-login-form label { display: block; font-size: 0.875rem; font-weight: 600; color: var(--slate-700); margin-bottom: 0.5rem; }
#custom-login-form input[type="text"],
#custom-login-form input[type="password"] { width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--slate-300); border-radius: var(--radius-md); font-family: inherit; font-size: 1rem; transition: all 0.2s ease; }
#custom-login-form input[type="text"]:focus,
#custom-login-form input[type="password"]:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--blue-100); }
#custom-login-form input[type="submit"] { width: 100%; display: inline-flex; justify-content: center; padding: 0.75rem 1.5rem; background: var(--primary); color: #fff; border: none; border-radius: var(--radius-md); font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.2s; box-shadow: var(--shadow-sm); margin-top: 1rem; }
#custom-login-form input[type="submit"]:hover { background: var(--primary-hover); transform: translateY(-1px); box-shadow: var(--shadow-md); }
.login-remember { display: flex; align-items: center; gap: 0.5rem; }
.login-remember input { width: auto !important; margin: 0; }
.login-remember label { margin: 0 !important; font-weight: normal !important; }
</style>

<?php
get_footer();
