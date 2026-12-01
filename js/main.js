// State array to manage multi-slot selections across different courts/dates
let selectedBookings = [];
let pendingBookingData = null; // Stores pending booking IDs and exact micro-cent total

const OFF_PEAK_RATE = 350; // 06:00 AM - 04:00 PM
const PEAK_RATE = 400;     // 04:00 PM - 10:00 PM

const timeSlotList = [
  "06:00 AM - 07:00 AM", "07:00 AM - 08:00 AM", "08:00 AM - 09:00 AM",
  "09:00 AM - 10:00 AM", "10:00 AM - 11:00 AM", "11:00 AM - 12:00 PM",
  "12:00 PM - 01:00 PM", "01:00 PM - 02:00 PM", "02:00 PM - 03:00 PM",
  "03:00 PM - 04:00 PM", "04:00 PM - 05:00 PM", "05:00 PM - 06:00 PM",
  "06:00 PM - 07:00 PM", "07:00 PM - 08:00 PM", "08:00 PM - 09:00 PM",
  "09:00 PM - 10:00 PM"
];

function getSlotRate(slotStr) {
  const startTimeStr = slotStr.split(' - ')[0];
  const [timePart, modifier] = startTimeStr.split(' ');
  let [hours] = timePart.split(':').map(Number);

  if (modifier === 'PM' && hours < 12) hours += 12;
  if (modifier === 'AM' && hours === 12) hours = 0;

  return hours >= 16 ? PEAK_RATE : OFF_PEAK_RATE;
}

document.addEventListener('DOMContentLoaded', function() {
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const closeMobileBtn = document.getElementById('close-mobile-menu');
  const mobileMenu = document.getElementById('mobile-menu');

  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    if (closeMobileBtn) {
      closeMobileBtn.addEventListener('click', closeMobileMenu);
    }

    document.querySelectorAll('#mobile-menu a').forEach(link => {
      link.addEventListener('click', closeMobileMenu);
    });
  }

  window.addEventListener('scroll', () => {
    const header = document.getElementById('header');
    if (header) {
      if (window.scrollY > 50) {
        header.classList.add('bg-slate-950/90', 'shadow-md', 'backdrop-blur-md');
        header.classList.remove('bg-gradient-to-b');
      } else {
        header.classList.remove('bg-slate-950/90', 'shadow-md', 'backdrop-blur-md');
        header.classList.add('bg-gradient-to-b');
      }
    }
  });

  const heroTitle = document.querySelector('#home h1');
  if (heroTitle) {
    const walker = document.createTreeWalker(heroTitle, NodeFilter.SHOW_TEXT, null, false);
    let node;
    let globalIndex = 0;
    while (node = walker.nextNode()) {
      const text = node.nodeValue;
      const fragment = document.createDocumentFragment();
      
      for (let i = 0; i < text.length; i++) {
        const char = text[i];
        if (char === ' ') {
          fragment.appendChild(document.createTextNode(' '));
        } else {
          const span = document.createElement('span');
          span.textContent = char;
          span.className = 'inline-block wave-letter';
          span.style.animationDelay = `${globalIndex * 0.05}s`;
          fragment.appendChild(span);
          globalIndex++;
        }
      }
      node.parentNode.replaceChild(fragment, node);
    }
  }

  const dateInput = document.getElementById('booking-date');
  if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;
    if (!dateInput.value) {
      dateInput.value = today;
    }
  }
  renderTimeSlots();
});

function closeMobileMenu() {
  const mobileMenu = document.getElementById('mobile-menu');
  if (mobileMenu) mobileMenu.classList.add('hidden');
}

function openModal(actionText) {
  const modalTitle = document.getElementById('modal-title');
  const bookingModal = document.getElementById('booking-modal');
  if (modalTitle) modalTitle.textContent = actionText;
  if (bookingModal) {
    bookingModal.classList.remove('hidden');
    bookingModal.classList.add('flex');
    renderTimeSlots();
  }
}

function closeModal() {
  const bookingModal = document.getElementById('booking-modal');
  if (bookingModal) {
    bookingModal.classList.add('hidden');
    bookingModal.classList.remove('flex');
  }
}

function isSlotInPast(dateStr, slotStr) {
  const now = new Date();
  const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

  if (dateStr < todayStr) return true;

  if (dateStr === todayStr) {
    const startTimeStr = slotStr.split(' - ')[0];
    const [timePart, modifier] = startTimeStr.split(' ');
    let [hours, minutes] = timePart.split(':').map(Number);

    if (modifier === 'PM' && hours < 12) hours += 12;
    if (modifier === 'AM' && hours === 12) hours = 0;

    const slotTotalMinutes = hours * 60 + minutes;
    const currentTotalMinutes = now.getHours() * 60 + now.getMinutes();

    if (slotTotalMinutes <= currentTotalMinutes) return true;
  }

  return false;
}

async function renderTimeSlots() {
  const grid = document.getElementById('time-slots-grid');
  const courtSelect = document.getElementById('court-select');
  const dateInput = document.getElementById('booking-date');

  if (!grid || !courtSelect || !dateInput) return;

  const currentCourt = courtSelect.value;
  const currentDate = dateInput.value;

  grid.innerHTML = '<p class="col-span-full text-xs text-slate-500 text-center py-2">Checking availability...</p>';

  let bookedSlotsFromDB = [];
  try {
    const apiUrl = `${window.location.origin}/wp-json/smp/v1/booked-slots?date=${currentDate}&court=${encodeURIComponent(currentCourt)}`;
    const response = await fetch(apiUrl);
    const result = await response.json();
    if (response.ok && result.success) {
      bookedSlotsFromDB = result.booked;
    }
  } catch (error) {
    console.error('Error fetching slot availability:', error);
  }

  grid.innerHTML = '';

  timeSlotList.forEach(slot => {
    const isBookedInDB = bookedSlotsFromDB.includes(slot);
    const isPastTime = isSlotInPast(currentDate, slot);
    const rate = getSlotRate(slot);
    const isSelectedInCart = selectedBookings.some(
      b => b.date === currentDate && b.court === currentCourt && b.slot === slot
    );

    const btn = document.createElement('button');
    btn.type = 'button';

    if (isBookedInDB || isPastTime) {
      btn.className = 'py-2 px-3 text-xs font-medium rounded-lg border bg-slate-900 border-slate-800 text-slate-600 cursor-not-allowed line-through';
      btn.textContent = isBookedInDB ? `${slot} (Booked)` : `${slot} (Passed)`;
      btn.disabled = true;
    } else {
      btn.className = `py-2 px-3 text-xs font-medium rounded-lg border transition-all flex flex-col items-center justify-center gap-0.5 ${
        isSelectedInCart
          ? 'bg-teal-400 text-slate-950 border-teal-400 font-bold shadow-md shadow-teal-400/20'
          : 'bg-slate-950 border-slate-700 text-slate-300 hover:border-teal-400 hover:text-white'
      }`;
      btn.innerHTML = `
        <span>${slot}</span>
        <span class="text-[10px] ${isSelectedInCart ? 'text-slate-900 font-extrabold' : 'text-teal-400'}">₱${rate}</span>
      `;
      btn.onclick = () => toggleTimeSlot(currentDate, currentCourt, slot, rate);
    }

    grid.appendChild(btn);
  });
}

function toggleTimeSlot(date, court, slot, rate) {
  const index = selectedBookings.findIndex(
    b => b.date === date && b.court === court && b.slot === slot
  );

  if (index > -1) {
    selectedBookings.splice(index, 1);
  } else {
    selectedBookings.push({ date, court, slot, rate });
  }

  renderTimeSlots();
  updateSummaryUI();
}

function removeBookingItem(index) {
  selectedBookings.splice(index, 1);
  renderTimeSlots();
  updateSummaryUI();
}

function updateSummaryUI() {
  const summaryList = document.getElementById('selected-summary-list');
  const countSpan = document.getElementById('total-slots-count');

  if (!summaryList || !countSpan) return;

  const totalAmount = selectedBookings.reduce((sum, item) => sum + item.rate, 0);
  countSpan.textContent = `${selectedBookings.length} Slot${selectedBookings.length === 1 ? '' : 's'} • Total: ₱${totalAmount.toLocaleString()}`;

  if (selectedBookings.length === 0) {
    summaryList.innerHTML = '<p id="empty-summary-msg" class="text-slate-500 italic">No time slots added yet.</p>';
    return;
  }

  summaryList.innerHTML = selectedBookings.map((b, idx) => `
    <div class="flex items-center justify-between bg-slate-900 px-3 py-1.5 rounded-md border border-slate-800">
      <div>
        <span class="font-semibold text-teal-300">${b.court}</span> 
        <span class="text-slate-400">(${b.date})</span>: 
        <span class="text-white font-medium">${b.slot}</span>
      </div>
      <button type="button" onclick="removeBookingItem(${idx})" class="text-slate-500 hover:text-red-400 ml-2 font-bold text-base leading-none">&times;</button>
    </div>
  `).join('');
}

// FORM SUBMISSION -> CREATES PENDING BOOKING & SHOWS GCASH MICRO-CENTS PAYMENT SCREEN
async function handleFormSubmit(e) {
  e.preventDefault();

  if (selectedBookings.length === 0) {
    alert('Please select at least one time slot before confirming your reservation.');
    return;
  }

  const userName = document.getElementById('booking-name').value;
  const userEmail = document.getElementById('booking-email').value;

  const payload = {
    name: userName,
    email: userEmail,
    bookings: selectedBookings
  };

  try {
    const apiUrl = `${window.location.origin}/wp-json/smp/v1/book-pending`;
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await response.json();

    if (response.ok && result.success) {
      pendingBookingData = {
        ids: result.booking_ids,
        exactTotal: result.exact_total,
        userName: userName,
        bookings: [...selectedBookings]
      };

      selectedBookings = [];
      updateSummaryUI();

      // Switch Modal to GCash Micro-Cents Payment Instructions View
      showGcashPaymentModal(pendingBookingData);
      renderTimeSlots();
    } else {
      alert('Booking error: ' + (result.message || 'Could not process reservation.'));
    }
  } catch (error) {
    console.error('Database submission error:', error);
    alert('A network error occurred while connecting to the server.');
  }
}

// Display GCash Micro-Cents Payment Screen inside Modal
function showGcashPaymentModal(data) {
  const modalContainer = document.querySelector('#booking-modal > div');
  if (!modalContainer) return;

  modalContainer.innerHTML = `
    <div class="p-6 text-center">
      <div class="w-12 h-12 bg-teal-500/10 border border-teal-500/30 text-teal-400 rounded-full flex items-center justify-center mx-auto mb-3 text-lg font-bold">
        📱
      </div>
      <h3 class="text-lg font-bold text-white mb-1">GCash Express Payment</h3>
      <p class="text-xs text-slate-400 mb-4">Transfer the <strong class="text-white">exact amount</strong> below so our system automatically matches your payment.</p>
      
      <!-- Highlighted Micro-Cent Exact Amount Box -->
      <div class="bg-slate-900 border-2 border-teal-400/80 rounded-xl p-4 mb-4 shadow-lg shadow-teal-500/10">
        <span class="block text-[10px] uppercase tracking-wider text-slate-400 mb-1">Exact Amount to Pay (Includes the cents)</span>
        <span class="text-3xl font-extrabold text-teal-300 font-display">₱${data.exactTotal}</span>
      </div>

      <div class="bg-slate-900 border border-slate-800 rounded-lg p-3 text-left text-xs space-y-1.5 mb-5 text-slate-300">
        <div class="flex justify-between">
          <span class="text-slate-400">GCash Account Name:</span>
          <span class="font-bold text-white">Smash En Pump</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">GCash Number:</span>
          <span class="font-bold text-teal-400">0917-XXX-XXXX</span>
        </div>
        <div class="text-[10px] text-amber-300/90 pt-1 border-t border-slate-800 italic">
          ⚠️ Note: You must send the exact centavos (e.g. .43) to secure your slot instantly.
        </div>
      </div>

      <button type="button" onclick="confirmGcashPayment()" class="w-full py-3 px-4 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-lg shadow-teal-500/20 cursor-pointer mb-2">
        I Have Sent the Payment
      </button>
      <button type="button" onclick="closeModalAndReset()" class="text-[11px] text-slate-500 hover:text-slate-400 underline">
        Cancel / Close
      </button>
    </div>
  `;
}

// Confirm Payment Action
async function confirmGcashPayment() {
  if (!pendingBookingData) return;

  try {
    const apiUrl = `${window.location.origin}/wp-json/smp/v1/confirm-payment`;
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ booking_ids: pendingBookingData.ids })
    });

    const result = await response.json();
    if (response.ok && result.success) {
      showSuccessModalView(pendingBookingData.userName, pendingBookingData.bookings);
    } else {
      alert('Confirmation error. Please contact support.');
    }
  } catch (err) {
    console.error('Payment confirmation error:', err);
    alert('Network error confirming payment.');
  }
}

function showSuccessModalView(userName, bookings) {
  const modalContainer = document.querySelector('#booking-modal > div');
  if (!modalContainer) {
    closeModal();
    alert(`Success, ${userName}! Your reservation is confirmed.`);
    return;
  }

  const bookingsHtml = bookings.map(b => `
    <div class="flex items-center justify-between bg-slate-900 px-3 py-2 rounded-lg border border-slate-800 text-xs">
      <div>
        <span class="font-semibold text-teal-400">${b.court}</span> 
        <span class="text-slate-400">(${b.date})</span>
        <div class="text-white font-medium mt-0.5">${b.slot}</div>
      </div>
      <span class="text-teal-300 font-bold">₱${b.rate}</span>
    </div>
  `).join('');

  // Uses smpThemeData.templateUrl safely provided by functions.php localization
  const logoUrl = (typeof smpThemeData !== 'undefined' && smpThemeData.templateUrl) 
    ? `${smpThemeData.templateUrl}/images/smashenpumplogo.png` 
    : '/wp-content/themes/editedwordpress/images/smashenpumplogo.png';

  modalContainer.innerHTML = `
    <div class="p-6 text-center">
      <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
        <img src="${logoUrl}" alt="Smash En Pump Logo" class="max-h-full max-w-full object-contain drop-shadow-md">
      </div>
      <h3 class="text-lg font-bold text-white mb-1">Reservation Confirmed!</h3>
      <p class="text-xs text-slate-400 mb-4">Thank you, <span class="text-teal-300 font-medium">${userName}</span>. Your payment has been matched and slots are locked in.</p>
      
      <div class="space-y-2 text-left max-h-48 overflow-y-auto mb-5 pr-1">
        ${bookingsHtml}
      </div>

      <button type="button" onclick="closeModalAndReset()" class="w-full py-2.5 px-4 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-lg shadow-teal-500/20 cursor-pointer">
        Done / Close
      </button>
    </div>
  `;
}

function closeModalAndReset() {
  closeModal();
  setTimeout(() => {
    location.reload();
  }, 300);
}