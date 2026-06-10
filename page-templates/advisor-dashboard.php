<?php
/**
 * Template Name: Advisor Dashboard
 *
 * @package anup-theme
 */

if ( ! current_user_can( 'stock_advisor' ) && ! current_user_can( 'administrator' ) ) {
    wp_redirect( home_url( '/index.php?pagename=client-login' ) );
    exit;
}

get_header();

// Fetch All Stocks (Public + Client Specific)
$all_stocks = new WP_Query( array(
    'post_type' => 'wpf_client_stock',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC'
) );

// Fetch All Signals
$all_signals = new WP_Query( array(
    'post_type' => 'wpf_stock_call',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC'
) );

$user = wp_get_current_user();
?>

<!-- Horizontal Sticky Portal Nav -->
<?php get_template_part( 'template-parts/portal/portal-nav' ); ?>

<div class="container py-12">
    
    <!-- Header with Stats -->
    <div class="flex justify-between items-end mb-12 border-b border-color pb-8">
        <div>
            <div class="badge badge-blue mb-4">Stock Advisor Hub</div>
            <h1 class="text-4xl font-bold text-slate-900 m-0">Management Terminal</h1>
            <p class="text-lg text-muted mt-2">Oversee all market signals and member portfolios from one place.</p>
        </div>
        <div class="flex gap-4">
            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=wpf_stock_call' ) ); ?>" class="btn btn-secondary shadow-sm">
                <span>📡</span> Create New Signal
            </a>
            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=wpf_client_stock' ) ); ?>" class="btn btn-primary shadow-md">
                <span>📊</span> Add Stock Pick
            </a>
        </div>
    </div>

    <main class="flex flex-col gap-12">
        
        <!-- Tabbed Interface (Visual only for now) -->
        <div class="flex gap-8 border-b border-color mb-4">
            <button class="pb-4 border-b-2 border-primary text-primary font-bold text-sm uppercase tracking-widest cursor-pointer bg-transparent border-none">Active Portfolios (<?php echo $all_stocks->found_posts; ?>)</button>
            <button class="pb-4 text-muted font-bold text-sm uppercase tracking-widest cursor-pointer bg-transparent border-none hover:text-slate-700">Market Signals (<?php echo $all_signals->found_posts; ?>)</button>
        </div>

        <!-- 1. COMPREHENSIVE PORTFOLIO MANAGER -->
        <section class="card p-0 overflow-hidden shadow-lg border-color">
            <div class="p-6 border-b border-color flex justify-between items-center bg-slate-50">
                <h2 class="text-xl font-bold m-0">Global Portfolio Manager</h2>
                <div class="flex gap-2">
                    <span class="badge badge-slate">Filter: All Picks</span>
                </div>
            </div>
            
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-color">
                        <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Asset / Symbol</th>
                        <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Signal</th>
                        <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Entry & SL</th>
                        <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Assigned To</th>
                        <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider text-center">Management Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( $all_stocks->have_posts() ) : ?>
                        <?php while ( $all_stocks->have_posts() ) : $all_stocks->the_post(); 
                            $pid = get_the_ID();
                            $buy = (float) get_post_meta($pid, 'buy_price', true);
                            $sl = (float) get_post_meta($pid, 'stop_loss', true);
                            $target = (float) get_post_meta($pid, 'target_price', true);
                            $symbol = get_post_meta($pid, 'stock_symbol', true) ?: get_the_title();
                            $signal = get_post_meta($pid, 'signal_type', true) ?: 'BUY';
                            $is_public = get_post_meta($pid, 'is_public_suggestion', true);
                            $user_id = get_post_meta($pid, 'client_user_id', true);
                            $assigned_user = get_userdata($user_id);
                        ?>
                            <tr class="stock-row border-b border-color hover:bg-slate-50 transition-all">
                                <td class="p-5">
                                    <div class="font-extrabold text-slate-900 text-lg"><?php echo esc_html($symbol); ?></div>
                                    <div class="text-xs text-muted font-bold uppercase mt-1">ID: #<?php echo $pid; ?></div>
                                </td>
                                <td class="p-5">
                                    <span class="badge <?php echo $signal == 'SELL' ? 'badge-red' : 'badge-green'; ?> px-3 py-1 font-black">
                                        <?php echo esc_html($signal); ?>
                                    </span>
                                </td>
                                <td class="p-5">
                                    <div class="text-xs font-bold text-muted mb-1 uppercase tracking-tighter">Entry / Target</div>
                                    <div class="font-mono text-sm">₹<?php echo number_format($buy, 2); ?> / <span class="text-success">₹<?php echo number_format($target, 2); ?></span></div>
                                </td>
                                <td class="p-5">
                                    <?php if ($is_public == '1') : ?>
                                        <span class="badge badge-blue font-bold">★ ALL MEMBERS</span>
                                    <?php else : ?>
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold">
                                                <?php echo $assigned_user ? strtoupper(substr($assigned_user->display_name, 0, 1)) : '?'; ?>
                                            </div>
                                            <span class="text-sm font-semibold text-slate-700">
                                                <?php echo $assigned_user ? esc_html($assigned_user->display_name) : 'Unassigned'; ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-5 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="<?php echo get_edit_post_link($pid); ?>" class="btn-action edit" title="Edit Detail">
                                            <span>✏️</span> Edit
                                        </a>
                                        <?php 
                                        $del_link = get_delete_post_link($pid); 
                                        if ($del_link) : ?>
                                            <a href="<?php echo $del_link; ?>" class="btn-action delete" onclick="return confirm('Permanent delete?')" title="Delete Pick">
                                                <span>🗑️</span> Del
                                            </a>
                                        <?php else : ?>
                                            <span class="text-xs text-muted">No Delete Perms</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else : ?>
                        <tr><td colspan="5" class="p-12 text-center text-muted">No stock entries found. Click "Add Stock Pick" to start.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- 2. ACTIVE SIGNALS (Quick List) -->
        <section class="card shadow-md">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                <span class="text-danger animate-pulse">●</span> Active Market Signals
            </h2>
            <div class="grid-3 gap-6">
                <?php if ( $all_signals->have_posts() ) : ?>
                    <?php while ( $all_signals->have_posts() ) : $all_signals->the_post(); ?>
                        <div class="bg-white border border-color rounded-lg p-6 shadow-sm hover:border-primary transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-black m-0"><?php the_title(); ?></h3>
                                <a href="<?php echo get_edit_post_link(); ?>" class="text-xs font-bold text-primary hover:underline uppercase">Edit Call</a>
                            </div>
                            <div class="flex gap-4 mb-4">
                                <div class="bg-slate-50 rounded px-3 py-2 border border-color">
                                    <span class="block text-[10px] text-muted font-bold uppercase mb-1">Target</span>
                                    <span class="font-mono text-sm font-bold">₹<?php echo get_post_meta(get_the_ID(), 'target_price', true); ?></span>
                                </div>
                                <div class="bg-slate-50 rounded px-3 py-2 border border-color">
                                    <span class="block text-[10px] text-muted font-bold uppercase mb-1">Status</span>
                                    <span class="text-success text-sm font-black uppercase"><?php echo get_post_meta(get_the_ID(), 'call_status', true) ?: 'Active'; ?></span>
                                </div>
                            </div>
                            <a href="<?php echo get_delete_post_link(); ?>" class="text-xs font-bold text-danger hover:underline uppercase" onclick="return confirm('Delete call?')">Delete Signal</a>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php else : ?>
                    <div class="col-span-3 text-center text-muted p-8">No active signals found.</div>
                <?php endif; ?>
            </div>
        </section>

    </main>
</div>

<style>
.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.875rem;
    border-radius: var(--radius-md);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    transition: all 0.2s;
    border: 1px solid var(--border-color);
    background: #fff;
    color: var(--slate-700);
}
.btn-action.edit:hover { background: var(--blue-50); border-color: var(--blue-200); color: var(--primary); }
.btn-action.delete:hover { background: var(--red-50); border-color: var(--red-200); color: var(--danger); }
.col-span-3 { grid-column: span 3 / span 3; }
.tracking-tighter { letter-spacing: -0.05em; }
</style>

<?php
get_footer();
