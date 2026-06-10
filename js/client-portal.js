/**
 * Client Portal - Stock Portfolio Logic
 */
document.addEventListener('DOMContentLoaded', function() {
    const stockRows = document.querySelectorAll('.stock-row');
    
    if (stockRows.length === 0) return;

    /**
     * Simulation of live price updates
     * In a production environment, you would replace this with a real API call
     * to a service like Alpha Vantage, Upstox, or Yahoo Finance.
     */
    function updateStockPrices() {
        stockRows.forEach(row => {
            const symbol = row.getAttribute('data-symbol');
            const buyPrice = parseFloat(row.getAttribute('data-buy'));
            const priceCell = row.querySelector('.live-price');
            const pnlCell = row.querySelector('.stock-pnl');

            // Simulate a price movement (-2% to +5%)
            // This logic would be replaced by: const livePrice = await fetchPrice(symbol);
            const variation = 1 + (Math.random() * 0.07 - 0.02); 
            const simulatedPrice = buyPrice * variation;
            
            const pnlValue = simulatedPrice - buyPrice;
            const pnlPercent = ((simulatedPrice - buyPrice) / buyPrice) * 100;

            // Update LTP
            priceCell.textContent = '₹' + simulatedPrice.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            
            // Update P&L
            const pnlText = `${pnlValue > 0 ? '+' : ''}${pnlValue.toFixed(2)} (${pnlPercent.toFixed(2)}%)`;
            pnlCell.textContent = pnlText;
            
            // Apply color coding
            if (pnlValue > 0) {
                pnlCell.style.color = 'var(--success)';
                priceCell.style.color = 'var(--success)';
            } else if (pnlValue < 0) {
                pnlCell.style.color = 'var(--danger)';
                priceCell.style.color = 'var(--danger)';
            } else {
                pnlCell.style.color = 'var(--text-main)';
                priceCell.style.color = 'var(--text-main)';
            }
        });
    }

    // Initial update
    updateStockPrices();

    // Update every 5 seconds to simulate "Live" market data
    setInterval(updateStockPrices, 5000);
});
