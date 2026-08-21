const screens = [...document.querySelectorAll('.screen')];
const visitForm = document.querySelector('#visitForm');
let pendingVisit = null;

function showScreen(id) {
  screens.forEach((screen) => {
    screen.classList.toggle('active', screen.id === id);
  });

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function getTimestamp(date = new Date()) {
  return {
    date: date.toLocaleDateString('en-US', {
      month: 'long',
      day: 'numeric',
      year: 'numeric',
    }),
    time: date.toLocaleTimeString('en-US', {
      hour: 'numeric',
      minute: '2-digit',
    }),
  };
}

function updateFormTimestamp() {
  const timestamp = getTimestamp();
  document.querySelector('#clockTime').textContent = timestamp.time;
  document.querySelector('#clockDate').textContent = timestamp.date;
  document.querySelector('#formTimestamp').textContent =
    `${timestamp.date} · ${timestamp.time} — recorded automatically when submitted.`;
}

function visitDetails(visit) {
  return `
    <div><dt>Student</dt><dd>${visit.name}</dd></div>
    <div><dt>Program</dt><dd>${visit.program}</dd></div>
    <div><dt>Year level</dt><dd>${visit.year}</dd></div>
    <div><dt>Purpose</dt><dd>${visit.purpose}</dd></div>
    <div><dt>Date & time</dt><dd>${visit.date} · ${visit.time}</dd></div>
  `;
}

updateFormTimestamp();
setInterval(updateFormTimestamp, 1000);

document.querySelector('#startLog').addEventListener('click', () => {
  showScreen('formScreen');
});

document.querySelectorAll('[data-go]').forEach((button) => {
  button.addEventListener('click', () => showScreen(button.dataset.go));
});

visitForm.addEventListener('submit', (event) => {
  event.preventDefault();
  event.stopPropagation();

  const selectedPurpose = document.querySelector('input[name="purpose"]:checked');
  if (!selectedPurpose) {
    return;
  }

  const submitButton = visitForm.querySelector('button[type="submit"]');
  submitButton.disabled = true;

  const formData = new FormData();
  formData.append('student_name', document.querySelector('#studentName').value.trim());
  formData.append('program', document.querySelector('#program').value);
  formData.append('year_level', document.querySelector('#studentYear').value);
  formData.append('purpose', selectedPurpose.value);

  fetch('api/submit_visit.php', {
    method: 'POST',
    headers: { 'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content },
    body: formData,
  })
    .then(async (response) => {
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || 'Unable to record your visit.');
      }
      return result.data;
    })
    .then((visit) => {
      pendingVisit = {
        name: visit.student_name,
        program: visit.program,
        year: visit.year_level,
        purpose: visit.purpose,
        date: visit.visit_date,
        time: visit.visit_time,
      };
      document.querySelector('#successDetails').innerHTML = visitDetails(pendingVisit);
      visitForm.reset();
      showScreen('successScreen');
    })
    .catch((error) => {
      window.alert(error.message);
    })
    .finally(() => {
      submitButton.disabled = false;
    });
});
