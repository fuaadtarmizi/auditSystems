<div class="max-w-sm p-3">
  {{-- Calendar Card --}}
  <div class="rounded-xl border border-slate-200 bg-white shadow-sm p-4">
    <div class="flex items-center justify-between mb-4">
      <button id="prevBtn" class="h-8 w-8 grid place-items-center rounded-md text-slate-500 hover:bg-slate-100">&lsaquo;</button>
      <div id="monthTitle" class="font-semibold text-slate-800">September 2025</div>
      <button id="nextBtn" class="h-8 w-8 grid place-items-center rounded-md text-slate-500 hover:bg-slate-100">&rsaquo;</button>
    </div>

    <!-- Week headers -->
    <div class="grid grid-cols-7 gap-1 mb-2 text-center text-xs text-slate-500">
      <div>S</div><div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div>
    </div>

    <!-- Grid -->
    <div id="daysGrid" class="grid grid-cols-7 gap-1"></div>
  </div>

  {{-- Activities Card --}}
  <div class="rounded-xl border border-slate-200 bg-white shadow-sm mt-4">
    <div class="flex items-center justify-between px-4 py-3">
      <div class="font-semibold text-slate-800">Activities List</div>
      <div id="pendingCount" class="text-xs text-slate-400">Pending 0</div>
    </div>
    <div id="listContainer" class="divide-y divide-slate-100">
      <div class="px-4 py-5 text-sm text-slate-400">No activities.</div>
    </div>
  </div>
</div>

<script>
/**
 * All activities live here (one place).
 * Key by ISO date ("YYYY-MM-DD"). Each entry is an array of { text }.
 * Add / edit freely.
 */
const EVENTS = {
  // Examples you asked for:
  "2025-09-02": [
    { text: "Mr. A has been sent all reminders" }
  ],
  "2025-09-05": [
    { text: "Mr. B has been sent reminder on the Tax chapter" }
  ],
  "2025-09-10": [
    { text: "Mr. B has been scheduled a reminder on 10 Oct 2025" }
  ],
  "2025-09-17": [
    { text: "Mr. A has been sent reminders for Audit and Secretary" }
  ],

  // From your screenshot:
  "2025-09-26": [
    { text: "Mr. C have send reminder by whatsApp" }
  ],
  "2025-09-27": [
    { text: "Mr. D have send reminder all chapters by email" },
    { text: "Mr. A have sent reminder on chapter scretary by email" },
    { text: "Mr. A have sent reminder all chapters in email and whatsApp" }
  ],
};

// ---------- helpers ----------
const pad = n => String(n).padStart(2, "0");
const iso = (y, m, d) => `${y}-${pad(m)}-${pad(d)}`;

// Sunday = 0, Monday = 1, ... JS default
function firstDayOfMonthDow(year, month) {
  return new Date(year, month - 1, 1).getDay();
}
function daysInMonth(year, month) {
  return new Date(year, month, 0).getDate();
}

// ---------- state ----------
let current = new Date(2025, 8, 1); // Sep 2025 (0-indexed month)
let selectedDay = 1;

// ---------- DOM ----------
const monthTitle = document.getElementById('monthTitle');
const grid = document.getElementById('daysGrid');
const listContainer = document.getElementById('listContainer');
const pendingCount = document.getElementById('pendingCount');
document.getElementById('prevBtn').addEventListener('click', () => { shiftMonth(-1); });
document.getElementById('nextBtn').addEventListener('click', () => { shiftMonth(+1); });

// ---------- render ----------
function render() {
  const y = current.getFullYear();
  const m = current.getMonth() + 1;
  monthTitle.textContent = current.toLocaleString('en', { month: 'long', year: 'numeric' });

  grid.innerHTML = '';
  const leading = firstDayOfMonthDow(y, m); // blanks before day 1 (Sun-based)
  const total = daysInMonth(y, m);

  // leading blanks
  for (let i = 0; i < leading; i++) {
    const b = document.createElement('div');
    b.className = 'h-10 rounded-md bg-slate-50';
    grid.appendChild(b);
  }

  for (let d = 1; d <= total; d++) {
    const dateISO = iso(y, m, d);
    const hasEvents = !!EVENTS[dateISO];
    const isSelected = d === selectedDay;

    const a = document.createElement('button');
    a.type = 'button';
    a.className =
      'relative h-10 rounded-md text-center flex items-center justify-center transition-colors w-full ' +
      (isSelected
        ? 'bg-sky-600 text-white border-sky-600'
        : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50');

    a.textContent = d;
    a.addEventListener('click', () => {
      selectedDay = d;
      render(); // re-render to update highlight + list
    });

    if (hasEvents) {
      const dot = document.createElement('span');
      dot.className = 'absolute -bottom-1 left-1/2 mb-2 -translate-x-1/2 h-1.5 w-1.5 rounded-full ' +
                      (isSelected ? 'bg-white' : 'bg-sky-500');
      a.appendChild(dot);
    }

    grid.appendChild(a);
  }

  // trailing pad (for complete rows)
  const cellsNow = leading + total;
  const padCount = (Math.ceil(cellsNow / 7) * 7) - cellsNow;
  for (let i = 0; i < padCount; i++) {
    const b = document.createElement('div');
    b.className = 'h-10 rounded-md bg-slate-50';
    grid.appendChild(b);
  }

  renderList();
}

function renderList() {
  const y = current.getFullYear();
  const m = current.getMonth() + 1;
  const dateISO = iso(y, m, selectedDay);
  const rows = EVENTS[dateISO] || [];

  listContainer.innerHTML = '';
  pendingCount.textContent = `Pending ${rows.length}`;

  if (rows.length === 0) {
    listContainer.innerHTML = `<div class="px-4 py-5 text-sm text-slate-400">
      No activities for ${selectedDay} ${current.toLocaleString('en', { month: 'short', year: 'numeric' })}.
    </div>`;
    return;
  }

  rows.forEach(r => {
    const div = document.createElement('div');
    div.className = 'px-4 py-3 text-sm text-slate-700';
    div.textContent = r.text;
    listContainer.appendChild(div);
  });
}

function shiftMonth(offset) {
  current.setMonth(current.getMonth() + offset);
  // clamp selected day inside new month
  const max = daysInMonth(current.getFullYear(), current.getMonth() + 1);
  if (selectedDay > max) selectedDay = max;
  render();
}

// initial render
render();
</script>
