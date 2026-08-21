const loginForm = document.querySelector('#loginForm');
const views = [...document.querySelectorAll('.view')];
const pageTitles = {
  overview: 'Good morning, Librarian',
  logs: 'Visitor logs',
  reports: 'Visitor reports',
  profile: 'My profile',
};

if (loginForm) {
  loginForm.addEventListener('submit', (event) => {
    event.preventDefault();
    document.querySelector('#loginView').hidden = true;
    document.querySelector('#dashboard').hidden = false;
  });
}

document.querySelectorAll('[data-view]').forEach((button) => {
  button.addEventListener('click', () => {
    const viewId = button.dataset.view;

    views.forEach((view) => {
      view.classList.toggle('active', view.id === viewId);
    });

    document.querySelectorAll('aside nav button').forEach((navButton) => {
      navButton.classList.toggle('active', navButton === button);
    });

    document.querySelector('#pageTitle').textContent = pageTitles[viewId];
  });
});

const searchInput = document.querySelector('#searchLogs');
const programFilter = document.querySelector('#programFilter');
const purposeFilter = document.querySelector('#purposeFilter');
const dateFilter = document.querySelector('#dateFilter');
const logBody = document.querySelector('#logBody');
let currentPage = 1;
const pageLimit = 20;

function escapeHtml(value) {
  return String(value).replace(/[&<>'"]/g, (character) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;',
  }[character]));
}

async function loadLogs() {
  const params = new URLSearchParams({
    page: currentPage,
    limit: pageLimit,
    search: searchInput.value,
    program: programFilter.value,
    purpose: purposeFilter.value,
    date: dateFilter.value,
  });
  const response = await fetch(`../api/get_logs.php?${params}`);
  const result = await response.json();
  if (!response.ok || !result.success) throw new Error(result.message || 'Unable to load visitor logs.');
  logBody.innerHTML = result.data.records.map((record) => `
    <tr>
      <td><b>${escapeHtml(record.student_name)}</b></td>
      <td>${escapeHtml(record.program)}</td>
      <td>${escapeHtml(record.year_level)}</td>
      <td><span class="badge ${record.purpose === 'Study' ? 'study' : 'borrow'}">${escapeHtml(record.purpose)}</span></td>
      <td>${escapeHtml(record.visit_date)}</td>
      <td>${escapeHtml(record.visit_time)}</td>
    </tr>`).join('');
  document.querySelector('#rowCount').textContent = `Showing ${result.data.records.length} of ${result.data.total} logs`;
  document.querySelector('#noRows').hidden = result.data.records.length !== 0;
}

let filterTimer;
[searchInput, programFilter, purposeFilter, dateFilter].forEach((control) => {
  control.addEventListener('input', () => {
    currentPage = 1;
    clearTimeout(filterTimer);
    filterTimer = setTimeout(() => loadLogs().catch((error) => window.alert(error.message)), 250);
  });
});

document.querySelector('#exportLogs').addEventListener('click', () => {
  const params = new URLSearchParams({ search: searchInput.value, program: programFilter.value, purpose: purposeFilter.value, date: dateFilter.value });
  window.location.href = `export_logs.php?${params}`;
});

const reportPeriod = document.querySelector('#reportPeriod');
if (reportPeriod) {
  reportPeriod.addEventListener('change', async () => {
    const params = new URLSearchParams({ period: reportPeriod.value });
    try {
      const response = await fetch(`../api/get_reports.php?${params}`);
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.message || 'Unable to load report.');
      document.querySelector('#reportTotal').textContent = result.data.summary.total || 0;
      document.querySelector('#reportStudy').textContent = result.data.summary.study || 0;
      document.querySelector('#reportBorrow').textContent = result.data.summary.borrow_book || 0;
    } catch (error) {
      window.alert(error.message);
    }
  });
}

loadLogs().catch((error) => window.alert(error.message));
