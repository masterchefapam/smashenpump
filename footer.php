<!-- FOOTER -->
  <footer class="bg-slate-950 border-t border-slate-800/80 py-10 text-center text-xs text-slate-500">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
      <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved. Powered by I.D.E.A.</p>
      <div class="flex gap-6">
        <a href="#" class="hover:text-slate-300 transition-colors">Privacy Policy</a>
        <a href="#" class="hover:text-slate-300 transition-colors">Terms of Service</a>
        <a href="#" class="hover:text-slate-300 transition-colors">Court Rules</a>
      </div>
    </div>
  </footer>

<!-- ACTION MODAL -->
  <div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-lg w-full p-6 sm:p-8 relative shadow-2xl max-h-[90vh] overflow-y-auto">
      <button type="button" onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white p-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <h3 id="modal-title" class="font-display font-bold text-2xl text-white mb-2">Book Courts</h3>
      <p class="text-slate-400 text-sm mb-6">Select your date, choose a court, and add multiple hourly time slots.</p>

      <form onsubmit="handleFormSubmit(event)" class="space-y-5">
        
        <!-- 1. UNIFIED CALENDAR AT THE TOP -->
        <div>
          <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">1. Select Date</label>
          <input type="date" id="booking-date" required onchange="renderTimeSlots()" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-teal-400 text-sm">
        </div>

        <!-- 2. COURT SELECTION -->
        <div>
          <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">2. Select Court</label>
          <select id="court-select" onchange="renderTimeSlots()" required class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-teal-400 text-sm">
            <option value="Court 1 (Premier Garden Turf)">Court 1 - Premier Garden Turf</option>
            <option value="Court 2 (Championship Arena)">Court 2 - Championship Arena</option>
          </select>
        </div>

        <!-- 3. HOURLY TIME SLOTS (MULTI-SELECT TOGGLE) -->
        <div>
          <div class="flex items-center justify-between mb-2">
            <label class="block text-xs font-semibold uppercase text-slate-400">3. Select Time Slots</label>
            <span class="text-[10px] text-teal-400 uppercase tracking-wider font-semibold">Click multiple slots to add</span>
          </div>
          <div id="time-slots-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-40 overflow-y-auto pr-1">
            <!-- Dynamically populated via JS -->
          </div>
        </div>

        <!-- 4. BOOKING SUMMARY BASKET -->
        <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-4 space-y-2">
          <div class="flex justify-between items-center border-b border-slate-800 pb-2">
            <span class="text-xs font-semibold uppercase text-slate-400">Your Booking Summary</span>
            <span id="total-slots-count" class="text-xs font-bold text-teal-400">0 Slots Selected</span>
          </div>
          <div id="selected-summary-list" class="space-y-1.5 max-h-32 overflow-y-auto pr-1 text-xs text-slate-300">
            <p id="empty-summary-msg" class="text-slate-500 italic">No time slots added yet.</p>
          </div>
        </div>

        <!-- 5. USER DETAILS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
          <div>
            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Full Name</label>
            <input type="text" id="booking-name" required placeholder="Alex Morgan" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2.5 text-white placeholder-slate-600 focus:outline-none focus:border-teal-400 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">Email Address</label>
            <input type="email" id="booking-email" required placeholder="alex@example.com" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-2.5 text-white placeholder-slate-600 focus:outline-none focus:border-teal-400 text-sm">
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 mt-2 rounded-full bg-teal-400 hover:bg-teal-300 text-slate-950 font-bold uppercase tracking-wider text-sm transition-all shadow-lg">
          Confirm All Reservations
        </button>
      </form>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>

  <?php wp_footer(); ?>
</body>
</html>