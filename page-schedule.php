<?php
/**
 * Template Name: Schedule Dashboard
 */
get_header();
?>

<div class="min-h-screen bg-slate-950 text-slate-100 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto pt-16">
        <!-- Sticky Header Section (Sticks neatly below the 130px header navbar) -->
        <div style="top: 130px;" class="sticky z-30 bg-slate-950/95 backdrop-blur-md py-4 mb-8 border-b border-slate-800 transition-all">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-white tracking-tight antialiased">Court Schedule Calendar</h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-0.5">4-Week overview of all court reservations.</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="<?php echo home_url(); ?>" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-teal-400 hover:text-teal-300 transition-colors">
                        &larr; Back to Home
                    </a>
                </div>
            </div>
        </div>

        <!-- Dashboard App Container -->
        <div id="schedule-calendar-app">
            <div class="text-center py-12 text-slate-500 text-sm">Loading calendar grid...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const container = document.getElementById('schedule-calendar-app');
    
    try {
        const apiUrl = `${window.location.origin}/wp-json/smp/v1/all-bookings`;
        const response = await fetch(apiUrl);
        const result = await response.json();

        if (!response.ok || !result.success) {
            container.innerHTML = '<div class="bg-red-950/50 border border-red-800 text-red-300 p-4 rounded-xl text-center text-xs">Failed to load bookings from database.</div>';
            return;
        }

        const bookings = result.bookings;

        // Group bookings by date (YYYY-MM-DD)
        const bookingsByDate = {};
        bookings.forEach(b => {
            if (!bookingsByDate[b.booking_date]) {
                bookingsByDate[b.booking_date] = [];
            }
            bookingsByDate[b.booking_date].push(b);
        });

        // Generate an array of the next 28 days (4 weeks starting from today)
        const daysList = [];
        const today = new Date();
        for (let i = 0; i < 28; i++) {
            const d = new Date(today);
            d.setDate(today.getDate() + i);
            const dateString = d.toISOString().split('T')[0];
            const displayDateStr = d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
            daysList.push({ dateString, displayDateStr });
        }

        // Render Calendar Grid Layout
        container.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                ${daysList.map(day => {
                    const dayBookings = bookingsByDate[day.dateString] || [];

                    return `
                        <div class="bg-slate-900 border ${dayBookings.length > 0 ? 'border-teal-500/40 shadow-lg shadow-teal-500/5' : 'border-slate-800'} rounded-xl p-4 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-800/80">
                                    <span class="text-xs font-bold text-white tracking-wide">${day.displayDateStr}</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full ${dayBookings.length > 0 ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'bg-slate-800 text-slate-500'}">
                                        ${dayBookings.length} Slot${dayBookings.length === 1 ? '' : 's'}
                                    </span>
                                </div>

                                <div class="space-y-2 mb-4">
                                    ${dayBookings.length === 0 ? `
                                        <p class="text-[11px] text-slate-600 italic py-2 text-center">No reservations</p>
                                    ` : dayBookings.map(b => `
                                        <div class="bg-slate-950 p-2.5 rounded-lg border border-slate-800 text-xs">
                                            <div class="flex items-center justify-between text-[11px] mb-1">
                                                <span class="font-semibold text-teal-300 truncate max-w-[120px]" title="${b.court}">${b.court}</span>
                                                <span class="text-slate-400 font-medium">${b.time_slot}</span>
                                            </div>
                                            <div class="text-[11px] text-white font-medium truncate" title="${b.customer_name}">
                                                👤 ${b.customer_name}
                                            </div>
                                            <div class="text-[10px] text-slate-500 truncate" title="${b.customer_email}">
                                                ✉️ ${b.customer_email}
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    } catch (error) {
        console.error('Error fetching calendar schedule:', error);
        container.innerHTML = '<div class="bg-red-950/50 border border-red-800 text-red-300 p-4 rounded-xl text-center text-xs">Error connecting to the server.</div>';
    }
});
</script>

<?php
get_footer();
?>