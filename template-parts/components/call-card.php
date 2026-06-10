<div class="card p-0 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
    <div class="p-6 border-b border-color bg-white flex justify-between items-start">
        <div>
            <h3 class="text-xl font-bold text-slate-900 mb-1"><?php the_title(); ?></h3>
            <div class="text-xs text-muted font-medium">Published: <?php echo get_the_date('M j, Y • g:i A'); ?></div>
        </div>
        <span class="badge badge-green px-3 py-1 text-xs">LIVE CALL</span>
    </div>
    
    <div class="p-6 bg-slate-50">
        <!-- Technical Indicators Row -->
        <div class="flex flex-wrap gap-4 mb-6">
            <div class="bg-white px-4 py-2 rounded-md border border-color shadow-sm">
                <span class="text-xs text-muted font-bold uppercase tracking-wide">PCR:</span>
                <span class="font-mono font-bold ml-2 text-success">1.25 (Bullish)</span>
            </div>
            <div class="bg-white px-4 py-2 rounded-md border border-color shadow-sm">
                <span class="text-xs text-muted font-bold uppercase tracking-wide">OI Support:</span>
                <span class="font-mono font-bold ml-2 text-primary">24400</span>
            </div>
        </div>

        <div class="grid-3 gap-4 mb-6">
            <div class="bg-green-50 border border-green-100 p-4 rounded-md text-center shadow-sm">
                <span class="block text-xs text-green-700 font-bold uppercase tracking-wide mb-2">Entry Price</span>
                <span class="text-2xl font-bold text-success font-mono">₹<?php echo esc_html( get_post_meta( get_the_ID(), 'entry_price', true ) ); ?></span>
            </div>
            <div class="bg-blue-50 border border-blue-100 p-4 rounded-md text-center shadow-sm">
                <span class="block text-xs text-blue-700 font-bold uppercase tracking-wide mb-2">Target</span>
                <span class="text-2xl font-bold text-primary font-mono">₹<?php echo esc_html( get_post_meta( get_the_ID(), 'target_price', true ) ); ?></span>
            </div>
            <div class="bg-red-50 border border-red-100 p-4 rounded-md text-center shadow-sm">
                <span class="block text-xs text-red-700 font-bold uppercase tracking-wide mb-2">Stop Loss</span>
                <span class="text-2xl font-bold text-danger font-mono">₹<?php echo esc_html( get_post_meta( get_the_ID(), 'stop_loss', true ) ); ?></span>
            </div>
        </div>
        
        <div class="bg-white p-5 rounded-md border border-color shadow-sm">
            <div class="font-bold text-sm mb-2 uppercase tracking-wide text-slate-900">Analysis / Logic:</div>
            <div class="text-slate-700 text-sm leading-relaxed">
                <?php the_excerpt(); ?>
            </div>
        </div>
    </div>
</div>

<style>
.px-3 { padding-left: 0.75rem; padding-right: 0.75rem; }
.py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
.px-4 { padding-left: 1rem; padding-right: 1rem; }
.py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
.p-4 { padding: 1rem; }
.p-5 { padding: 1.25rem; }
.ml-2 { margin-left: 0.5rem; }
.text-blue-700 { color: var(--blue-700); }
.border-blue-100 { border-color: var(--blue-100); }
.text-red-700 { color: var(--red-600); }
.border-red-100 { border-color: var(--red-100); }
.leading-relaxed { line-height: 1.625; }
.shadow-sm { box-shadow: var(--shadow-sm); }
.hover\:shadow-md:hover { box-shadow: var(--shadow-md); }
.transition-shadow { transition: box-shadow 0.2s; }
.flex-wrap { flex-wrap: wrap; }
</style>
