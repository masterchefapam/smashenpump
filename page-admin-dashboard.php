<?php
/**
 * Template Name: Admin Dashboard
 */
get_header();

$is_authorized = is_user_logged_in() && current_user_can( 'manage_options' );
?>

<main class="min-h-screen bg-slate-950 text-slate-200 pt-28 pb-16 px-4 sm:px-6 lg:px-8">
    
    <?php if ( ! $is_authorized ) : ?>
        <!-- AUTHORIZED PERSONNEL LOGIN MODAL (Blocks Dashboard Content) -->
        <div id="admin-login-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/95 backdrop-blur-md p-4">
            <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/images/smashenpumplogo.png' ); ?>" alt="Smash En Pump Logo" class="max-h-full max-w-full object-contain drop-shadow-md">
                    </div>
                    
                    <h2 class="text-xl font-extrabold text-white text-center font-display tracking-tight mb-1">
                     RESTRICTED ACCESS ! 
                    </h2>
                    <div class="text-xs text-slate-400 text-center mb-6">
                     <h2> </h2>
                    </div>

                    <div id="admin-login-error" class="hidden mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-xs text-center"></div>

                    <form id="admin-login-form" class="space-y-4">
                        <div>
                            <label for="admin-username" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                                Username or Email
                            </label>
                            <input type="text" id="admin-username" required autocomplete="username"
                                class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white focus:outline-none focus:border-teal-400 transition-colors"
                                placeholder="admin">
                        </div>

                        <div>
                            <label for="admin-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                                Password
                            </label>
                            <input type="password" id="admin-password" required autocomplete="current-password"
                                class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-lg text-sm text-white focus:outline-none focus:border-teal-400 transition-colors"
                                placeholder="••••••••">
                        </div>

                        <button type="submit" id="admin-login-submit"
                            class="w-full py-3 px-4 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-lg shadow-teal-500/20 cursor-pointer mt-2">
                            Unlock Admin Dashboard
                        </button>
                    </form>

                    <div class="mt-6 pt-4 border-t border-slate-800 text-center">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xs text-slate-500 hover:text-teal-400 transition-colors">
                            &larr; Return to Public Booking Site
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
        document.getElementById('admin-login-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('admin-login-submit');
            const errorBox  = document.getElementById('admin-login-error');
            const username  = document.getElementById('admin-username').value;
            const password  = document.getElementById('admin-password').value;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Verifying Credentials...';
            errorBox.classList.add('hidden');

            try {
                const response = await fetch('<?php echo esc_url( rest_url( 'smp/v1/admin-login' ) ); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'same-origin',
                    body: JSON.stringify({ username, password })
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    submitBtn.textContent = 'Access Granted! Loading...';
                    submitBtn.classList.replace('bg-teal-500', 'bg-emerald-400');
                    location.reload();
                } else {
                    errorBox.textContent = result.message || 'Authentication failed.';
                    errorBox.classList.remove('hidden');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Unlock Admin Dashboard';
                }
            } catch (err) {
                errorBox.textContent = 'Network error. Please try again.';
                errorBox.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Unlock Admin Dashboard';
            }
        });
        </script>

    <?php else : ?>
        <!-- AUTHORIZED ADMIN DASHBOARD CONTENT -->
        <?php
        global $wpdb;
        $table_name = $wpdb->prefix . 'smp_bookings';
        $bookings   = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 100" );
        ?>

        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-4 border-b border-slate-800">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-display tracking-tight">
                        Booking & GCash Verification Dashboard
                    </h1>
                    <p class="text-xs text-slate-400 mt-1">
                        Logged in as <span class="text-teal-400 font-semibold"><?php echo esc_html( wp_get_current_user()->user_login ); ?></span>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-slate-900 border border-slate-700 text-slate-300 hover:border-teal-400 transition-colors">
                        View Live Site
                    </a>
                    <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 hover:bg-red-500/20 transition-colors">
                        Lock / Logout
                    </a>
                </div>
            </div>

            <!-- Bookings Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-950/60 border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 px-4">ID</th>
                                <th class="py-3.5 px-4">Customer</th>
                                <th class="py-3.5 px-4">Court & Schedule</th>
                                <th class="py-3.5 px-4">Exact GCash Amount</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80 text-xs">
                            <?php if ( empty( $bookings ) ) : ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500 italic">No bookings found yet.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ( $bookings as $row ) : ?>
                                    <tr class="hover:bg-slate-800/30 transition-colors" id="booking-row-<?php echo intval( $row->id ); ?>">
                                        <td class="py-3.5 px-4 font-mono text-slate-500">#<?php echo intval( $row->id ); ?></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-white"><?php echo esc_html( $row->customer_name ); ?></div>
                                            <div class="text-slate-400 text-[11px]"><?php echo esc_html( $row->customer_email ); ?></div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="font-semibold text-teal-400"><?php echo esc_html( $row->court ); ?></span>
                                            <div class="text-slate-300"><?php echo esc_html( $row->booking_date ); ?> • <?php echo esc_html( $row->time_slot ); ?></div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-1 rounded bg-slate-950 border border-teal-500/30 text-teal-300 font-mono font-bold text-sm">
                                                ₱<?php echo number_format( (float) $row->rate, 2 ); ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <?php if ( $row->status === 'confirmed' ) : ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                                    Confirmed
                                                </span>
                                            <?php else : ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30">
                                                    <?php echo esc_html( ucfirst( $row->status ) ); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-4 text-right space-x-2">
                                            <?php if ( $row->status !== 'confirmed' ) : ?>
                                                <button type="button" onclick="adminApproveBooking(<?php echo intval( $row->id ); ?>)"
                                                    class="px-3 py-1.5 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold rounded-md transition-colors cursor-pointer">
                                                    Approve Payment
                                                </button>
                                            <?php else : ?>
                                                <span class="text-slate-600 text-[11px] italic">Verified</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
        async function adminApproveBooking(bookingId) {
            if (!confirm('Confirm that you received the exact GCash payment for Booking #' + bookingId + '?')) {
                return;
            }

            try {
                const response = await fetch('<?php echo esc_url( rest_url( 'smp/v1/confirm-payment' ) ); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': '<?php echo wp_create_nonce( 'wp_rest' ); ?>'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ booking_ids: [bookingId] })
                });

                const result = await response.json();
                if (response.ok && result.success) {
                    location.reload();
                } else {
                    alert('Error approving booking: ' + (result.message || 'Unknown error'));
                }
            } catch (err) {
                alert('Network error while approving booking.');
            }
        }
        </script>

    <?php endif; ?>
</main>

<?php get_footer(); ?>