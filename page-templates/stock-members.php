<?php
/**
 * Template Name: Stock Members
 *
 * @package anup-theme
 */

anup_theme_gate_stock();

get_header();

// 1. Query Advisor's Suggested Portfolio
$advisor_stocks = new WP_Query( array(
    'post_type' => 'wpf_client_stock',
    'posts_per_page' => 20,
    'meta_query' => array(
        'relation' => 'OR',
        array(
            'key' => 'is_public_suggestion',
            'value' => '1',
        ),
        array(
            'key' => 'client_user_id',
            'value' => '0',
        )
    )
) );

// 2. Query live stock calls (signals)
$calls = new WP_Query( array(
    'post_type' => 'wpf_stock_call',
    'posts_per_page' => 10,
    'meta_query' => array(
        array(
            'key' => 'call_status',
            'value' => 'open',
        ),
    ),
) );

$user = wp_get_current_user();
?>

<!-- Horizontal Sticky Portal Nav -->
<?php get_template_part( 'template-parts/portal/portal-nav' ); ?>

<div class="container py-12">
    
    <!-- Dashboard Header -->
    <div class="flex justify-between items-end mb-12 border-b border-color pb-6">
        <div>
            <h1 class="text-4xl font-bold text-slate-900 m-0">Trading Terminal</h1>
            <p class="text-lg text-muted mt-2">Exclusive market insights and high-conviction picks</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="bg-white px-4 py-2 rounded-lg border border-color shadow-sm flex items-center gap-3">
                <span class="w-3 h-3 bg-success rounded-full animate-pulse"></span>
                <span class="text-sm font-bold text-slate-900 uppercase tracking-wide">Market Open</span>
            </div>
            <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=wpf_client_stock' ) ); ?>" class="btn btn-primary shadow-md">+ New Signal</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Two-Column Grid -->
    <div class="main-grid-wide" style="display: grid; grid-template-columns: 1fr 320px; gap: 2.5rem;">
        
        <main class="flex flex-col gap-12">
            
            <!-- Advisor's Suggested Portfolio -->
            <section>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-slate-900 m-0 flex items-center gap-3">
                        <span class="text-primary">★</span> Advisor Portfolio
                    </h2>
                    <span class="text-sm font-semibold text-muted tracking-wide uppercase">Community Picks</span>
                </div>

                <div class="card p-0 overflow-hidden shadow-lg border-color">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-color">
                                <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Asset</th>
                                <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Signal</th>
                                <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Entry Target</th>
                                <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider">Market Price</th>
                                <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider text-right">Returns</th>
                                <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                                    <th class="p-5 text-xs font-bold text-muted uppercase tracking-wider text-center">Manage</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ( $advisor_stocks->have_posts() ) : ?>
                                <?php while ( $advisor_stocks->have_posts() ) : $advisor_stocks->the_post(); 
                                    $post_id = get_the_ID();
                                    $buy_price = (float) get_post_meta( $post_id, 'buy_price', true ) ?: 0;
                                    $symbol = get_post_meta( $post_id, 'stock_symbol', true ) ?: get_the_title();
                                    $signal = get_post_meta( $post_id, 'signal_type', true ) ?: 'BUY';
                                    $risk = get_post_meta( $post_id, 'risk_level', true ) ?: 'Medium';
                                    $is_bonus = get_post_meta( $post_id, 'is_bonus_pick', true );
                                ?>
                                    <tr class="stock-row border-b border-color hover:bg-blue-50/30 transition-all <?php echo $is_bonus == '1' ? 'bonus-row' : ''; ?>" data-symbol="<?php echo esc_attr($symbol); ?>" data-buy="<?php echo esc_attr($buy_price); ?>">
                                        <td class="p-5">
                                            <div class="font-extrabold text-slate-900 text-lg">
                                                <?php if ($is_bonus == '1') echo '<span title="Bonus Pick">🎁</span> '; ?>
                                                <?php echo esc_html($symbol); ?>
                                            </div>
                                            <div class="text-xs font-bold <?php echo $risk == 'High' ? 'text-danger' : 'text-muted'; ?> uppercase mt-1">Risk: <?php echo esc_html($risk); ?></div>
                                        </td>
                                        <td class="p-5"><span class="badge <?php echo $signal == 'SELL' ? 'badge-red' : 'badge-green'; ?> px-3 py-1"><?php echo esc_html($signal); ?></span></td>
                                        <td class="p-5 font-mono font-bold text-slate-700">₹<?php echo number_format($buy_price, 2); ?></td>
                                        <td class="p-5 live-price font-mono font-bold text-primary">Fetching...</td>
                                        <td class="p-5 stock-pnl text-right font-mono font-extrabold">--</td>
                                        <?php if ( current_user_can( 'edit_others_wpf_client_stocks' ) ) : ?>
                                            <td class="p-5 text-center">
                                                <div class="flex justify-center gap-3">
                                                    <a href="<?php echo get_edit_post_link($post_id); ?>" class="text-primary hover:text-primary-hover font-bold text-xs border border-primary/20 px-2 py-1 rounded hover:bg-primary/10 transition-colors">EDIT</a>
                                                    <a href="<?php echo get_delete_post_link($post_id); ?>" class="text-danger hover:text-red-700 font-bold text-xs border border-red-200 px-2 py-1 rounded hover:bg-red-50 transition-colors" onclick="return confirm('Delete this signal?')">DEL</a>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; wp_reset_postdata(); ?>
                            <?php else : ?>
                                <tr class="stock-row border-b border-color" data-symbol="TCS" data-buy="3850">
                                    <td class="p-5"><div class="font-extrabold text-slate-900 text-lg">TCS</div><div class="text-xs font-bold text-muted uppercase mt-1">Risk: Low</div></td>
                                    <td class="p-5"><span class="badge badge-green px-3 py-1">BUY</span></td>
                                    <td class="p-5 font-mono font-bold text-slate-700">₹3,850.00</td>
                                    <td class="p-5 live-price font-mono font-bold text-primary">Fetching...</td>
                                    <td class="p-5 stock-pnl text-right font-mono font-extrabold">--</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <!-- Live Signals -->
            <section>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 m-0 flex items-center gap-3">
                        <span class="text-success">●</span> Live Market Signals
                    </h2>
                    <span class="badge badge-blue">Real-time Analysis</span>
                </div>
                
                <div class="flex flex-col gap-8">
                    <?php if ( $calls->have_posts() ) : ?>
                        <?php while ( $calls->have_posts() ) : $calls->the_post(); ?>
                            <?php get_template_part( 'template-parts/components/call-card' ); ?>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else : ?>
                        <div class="card bg-white border-dashed text-center p-16 shadow-inner">
                            <div class="text-5xl mb-4 opacity-20">📡</div>
                            <h3 class="text-xl font-bold text-slate-700 mb-2">No active signals right now</h3>
                            <p class="text-muted max-w-sm mx-auto">We're scanning for high-probability setups. You'll see new calls here as soon as they trigger.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

        </main>

        <!-- Right: Sidebar -->
        <aside class="flex flex-col gap-8">
            
            <div class="card shadow-md p-6 bg-slate-900 text-white border-none">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Market Sentiment</h3>
                <div class="w-full h-3 bg-slate-800 rounded-full overflow-hidden flex mb-4">
                    <div class="h-full bg-success shadow-[0_0_10px_rgba(22,163,74,0.5)]" style="width: 65%;"></div>
                    <div class="h-full bg-danger" style="width: 35%;"></div>
                </div>
                <div class="flex justify-between text-sm font-black">
                    <span class="text-success">BULLISH 65%</span>
                    <span class="text-danger">BEARISH 35%</span>
                </div>
                <p class="text-xs text-slate-400 mt-6 leading-relaxed">Based on real-time OI and PCR volume analysis across Nifty and BankNifty options.</p>
            </div>

            <div class="card shadow-sm p-6 border-color">
                <h3 class="text-xs font-bold text-muted uppercase tracking-wider mb-4">Quick Resources</h3>
                <ul class="flex flex-col gap-4">
                    <li><a href="#" class="flex items-center gap-3 text-sm font-bold text-slate-700 hover:text-primary group">
                        <span class="w-8 h-8 rounded bg-slate-50 flex items-center justify-center group-hover:bg-blue-50 transition-colors">📘</span> Trading Psychology
                    </a></li>
                    <li><a href="#" class="flex items-center gap-3 text-sm font-bold text-slate-700 hover:text-primary group">
                        <span class="w-8 h-8 rounded bg-slate-50 flex items-center justify-center group-hover:bg-blue-50 transition-colors">📊</span> Risk Management
                    </a></li>
                    <li><a href="#" class="flex items-center gap-3 text-sm font-bold text-slate-700 hover:text-primary group">
                        <span class="w-8 h-8 rounded bg-slate-50 flex items-center justify-center group-hover:bg-blue-50 transition-colors">📡</span> PCR/OI Guide
                    </a></li>
                </ul>
            </div>

        </aside>
    </div>
</div>

<!-- Live tracking script -->
<script src="<?php echo get_template_directory_uri(); ?>/js/client-portal.js"></script>

<style>
.py-12 { padding-top: 3rem; padding-bottom: 3rem; }
.w-12 { width: 3rem; }
.h-12 { height: 3rem; }
.w-3 { width: 0.75rem; }
.h-3 { height: 0.75rem; }
.w-8 { width: 2rem; }
.h-8 { height: 2rem; }
.mx-auto { margin-left: auto; margin-right: auto; }
.border-b { border-bottom-width: 1px; border-bottom-style: solid; }
.border-t { border-top-width: 1px; border-top-style: solid; }
.border-y { border-top-width: 1px; border-bottom-width: 1px; border-style: solid; }
.border-l-4 { border-left-width: 4px; border-left-style: solid; }
.tracking-wide { letter-spacing: 0.05em; }
.tracking-wider { letter-spacing: 0.08em; }
.tracking-widest { letter-spacing: 0.12em; }
.uppercase { text-transform: uppercase; }
.w-full { width: 100%; }
.h-full { height: 100%; }
.overflow-hidden { overflow: hidden; }
.border-collapse { border-collapse: collapse; }
.hover\:bg-blue-50\/30:hover { background-color: rgba(239, 246, 255, 0.3); }
.transition-all { transition: all 0.2s ease-in-out; }
.transition-colors { transition: background-color 0.2s, color 0.2s; }
.grid { display: grid; }
.shadow-sm { box-shadow: var(--shadow-sm); }
.shadow-md { box-shadow: var(--shadow-md); }
.shadow-lg { box-shadow: var(--shadow-lg); }
.shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06); }
.text-right { text-align: right; }
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
.bonus-row { background-color: #fffbeb !important; }
.bonus-row:hover { background-color: #fef3c7 !important; }
.opacity-20 { opacity: 0.2; }
.gap-12 { gap: 3rem; }
</style>

<?php
get_footer();
