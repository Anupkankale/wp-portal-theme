<?php
/**
 * Template Name: Client Portal
 *
 * @package anup-theme
 */

anup_theme_gate_client();

get_header();

$current_user_id = get_current_user_id();
$user = wp_get_current_user();

// Query projects for this client
$projects = new WP_Query( array(
    'post_type' => 'wpf_project',
    'meta_query' => array(
        array(
            'key' => 'client_user_id',
            'value' => $current_user_id,
        ),
    ),
) );

// Query stocks for this client
$stocks = new WP_Query( array(
    'post_type' => 'wpf_client_stock',
    'meta_query' => array(
        array(
            'key' => 'client_user_id',
            'value' => $current_user_id,
        ),
    ),
) );
?>

<!-- Horizontal Sticky Portal Nav -->
<?php get_template_part( 'template-parts/portal/portal-nav' ); ?>

<div class="container py-12">
    
    <div class="main-grid-wide" style="display: grid; grid-template-columns: 1fr 320px; gap: 2rem;">
        
        <main class="flex flex-col gap-8">
            
            <!-- My Stocks -->
            <section class="card p-0 overflow-hidden shadow-sm">
                <div class="p-6 border-b border-color flex justify-between items-center bg-slate-50">
                    <div>
                        <h2 class="text-lg m-0 font-bold">My Stock Portfolio</h2>
                        <p class="text-xs text-muted mt-1">Real-time performance of your holdings</p>
                    </div>
                    <div class="flex gap-2">
                        <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=wpf_client_stock' ) ); ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">+ Add Stock</a>
                        <?php endif; ?>
                        <span class="badge badge-green">Live Tracking</span>
                    </div>
                </div>
                
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-color">
                            <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide">Stock</th>
                            <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide">Signal</th>
                            <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide">Avg Buy</th>
                            <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide">LTP (Live)</th>
                            <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide text-right">P&L (%)</th>
                            <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                                <th class="p-4 text-xs font-bold text-muted uppercase tracking-wide text-center">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ( $stocks->have_posts() ) : ?>
                            <?php while ( $stocks->have_posts() ) : $stocks->the_post(); 
                                $post_id = get_the_ID();
                                $buy_price = get_post_meta( $post_id, 'buy_price', true ) ?: 0;
                                $symbol = get_post_meta( $post_id, 'stock_symbol', true ) ?: get_the_title();
                                $signal = get_post_meta( $post_id, 'signal_type', true ) ?: 'BUY';
                                $risk = get_post_meta( $post_id, 'risk_level', true ) ?: 'Medium';
                                $is_bonus = get_post_meta( $post_id, 'is_bonus_pick', true );
                            ?>
                                <tr class="stock-row border-b border-color hover:bg-slate-100 transition-colors <?php echo $is_bonus == '1' ? 'bonus-row' : ''; ?>" data-symbol="<?php echo esc_attr($symbol); ?>" data-buy="<?php echo esc_attr($buy_price); ?>">
                                    <td class="p-4">
                                        <div class="font-bold text-slate-900">
                                            <?php if ($is_bonus == '1') echo '<span title="Bonus Pick">🎁</span> '; ?>
                                            <?php echo esc_html($symbol); ?>
                                        </div>
                                        <div class="text-xs text-muted">Risk: <?php echo esc_html($risk); ?></div>
                                    </td>
                                    <td class="p-4"><span class="badge <?php echo $signal == 'SELL' ? 'badge-red' : 'badge-green'; ?>" style="font-size: 10px;"><?php echo esc_html($signal); ?></span></td>
                                    <td class="p-4 font-mono font-medium">₹<?php echo number_format($buy_price, 2); ?></td>
                                    <td class="p-4 live-price font-mono font-bold text-primary">Fetching...</td>
                                    <td class="p-4 stock-pnl text-right font-mono font-bold text-muted">--</td>
                                    <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                                        <td class="p-4 text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="<?php echo get_edit_post_link($post_id); ?>" class="text-primary hover:underline font-bold text-xs">Edit</a>
                                                <span class="text-slate-300">|</span>
                                                <a href="<?php echo get_delete_post_link($post_id); ?>" class="text-danger hover:underline font-bold text-xs" onclick="return confirm('Are you sure you want to delete this stock? This cannot be undone.')">Del</a>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="p-12 text-center text-muted">No stocks assigned yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <!-- My Projects -->
            <section class="card p-0 overflow-hidden shadow-sm">
                <div class="p-6 border-b border-color bg-slate-50">
                    <h2 class="text-lg m-0 font-bold">Project Milestones</h2>
                </div>
                <div class="p-6 grid gap-4">
                    <?php if ( $projects->have_posts() ) : ?>
                        <?php while ( $projects->have_posts() ) : $projects->the_post(); ?>
                            <div class="bg-white border border-color rounded-md p-4 flex justify-between items-center shadow-sm">
                                <div>
                                    <div class="font-bold text-slate-900 mb-1"><?php the_title(); ?></div>
                                    <div class="text-sm text-muted">Next Milestone: UI Review</div>
                                </div>
                                <div class="badge badge-green">Active</div>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else : ?>
                        <div class="p-8 text-center text-muted">No projects assigned.</div>
                    <?php endif; ?>
                </div>
            </section>

        </main>

        <!-- Right Column: Profile -->
        <aside class="flex flex-col gap-6">
            <div class="card text-center shadow-md">
                <div class="w-20 h-20 mx-auto rounded-full bg-blue-50 border-4 border-white shadow-sm flex items-center justify-center text-2xl font-bold text-primary mb-4 relative">
                    <?php echo strtoupper(substr($user->display_name, 0, 2)); ?>
                    <span class="absolute bottom-0 right-0 w-4 h-4 bg-success border-2 border-white rounded-full"></span>
                </div>
                <div class="text-lg font-bold text-slate-900 mb-1"><?php echo esc_html( $user->display_name ); ?></div>
                <div class="badge badge-blue mb-6">Client Partner</div>
                
                <div class="text-left mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-muted uppercase tracking-wide">Account Health</span>
                        <span class="text-xs font-bold text-success">85%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-success" style="width: 85%;"></div>
                    </div>
                </div>
                
                <a href="<?php echo esc_url( home_url( '/index.php?pagename=contact' ) ); ?>" class="btn btn-primary btn-block">Support Desk</a>
            </div>

            <div class="card shadow-sm">
                <h3 class="text-xs font-bold text-muted uppercase tracking-wide mb-4">Quick Files</h3>
                <div class="flex flex-col gap-3">
                    <a href="#" class="text-sm text-slate-700 hover:text-primary flex items-center gap-2 font-medium">📁 invoice_jun.pdf</a>
                    <a href="#" class="text-sm text-slate-700 hover:text-primary flex items-center gap-2 font-medium">📁 project_brief.docx</a>
                </div>
            </div>
        </aside>
    </div>
</div>

<style>
.py-12 { padding-top: 3rem; padding-bottom: 3rem; }
.w-12 { width: 3rem; }
.h-12 { height: 3rem; }
.w-20 { width: 5rem; }
.h-20 { height: 5rem; }
.w-4 { width: 1rem; }
.h-4 { height: 1rem; }
.h-2 { height: 0.5rem; }
.mx-auto { margin-left: auto; margin-right: auto; }
.border-b { border-bottom-width: 1px; border-bottom-style: solid; }
.border-4 { border-width: 4px; border-style: solid; }
.border-2 { border-width: 2px; border-style: solid; }
.border-white { border-color: #fff; }
.absolute { position: absolute; }
.bottom-0 { bottom: 0; }
.right-0 { right: 0; }
.tracking-wide { letter-spacing: 0.05em; }
.uppercase { text-transform: uppercase; }
.w-full { width: 100%; }
.h-full { height: 100%; }
.overflow-hidden { overflow: hidden; }
.border-collapse { border-collapse: collapse; }
.hover\:bg-slate-100:hover { background-color: var(--slate-100); }
.transition-colors { transition: background-color 0.2s, color 0.2s; }
.grid { display: grid; }
.shadow-sm { box-shadow: var(--shadow-sm); }
.text-right { text-align: right; }
.bonus-row { background-color: #fffbeb !important; }
.bonus-row:hover { background-color: #fef3c7 !important; }
</style>

<?php
get_footer();
