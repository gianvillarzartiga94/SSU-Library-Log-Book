<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/csrf.php';
$csrfToken = csrf_token();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Library Room Logbook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/public.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
  </head>
  <body>

    <header>
      <a class="brand" href="index.php">
        <img src="assets/images/ssu-removebg-preview.png" alt="School logo">
        <span>SSU Library<small>Room Logbook</small>
        </span>
      </a>
      <nav>
        <a href="#welcome">Home</a>
        <a href="#how-it-works">How it works</a>
        <a href="admin/admin.php">Staff portal <i class="fa-solid fa-arrow-right">
          </i>
        </a>
      </nav>
    </header>

    <main>
      <section id="welcome" class="screen active welcome">
        <div class="welcome-copy">
          <p class="eyebrow">
            <i class="fa-solid fa-circle-check">
            </i> Digital visitor record</p>
          <h1>Your library visit,<br>
            <em>logged with ease.</em>
          </h1>
          <p class="lead">Welcome to the Online Library Room Logbook. Quickly record your visit without waiting in line or writing in a manual logbook.</p>
          <button id="startLog" class="primary">Log my visit <i class="fa-solid fa-arrow-right">
            </i>
          </button>
          <p class="note">
            <i class="fa-solid fa-clock">
            </i> Takes less than a minute</p>
        </div>
        <aside class="clock-card">
          <div class="clock-top">
            <span>
              <i class="fa-solid fa-book-open">
              </i> LIBRARY ROOM</span>
            <span class="live">
              <i class="fa-solid fa-circle">
              </i> LIVE</span>
          </div>
          <div id="clockTime" class="clock-time">--:--</div>
          <div id="clockDate" class="clock-date">Loading date…</div>
          <hr>
          <p>
            <i class="fa-solid fa-shield-heart">
            </i> Your visit is recorded securely and automatically.</p>
        </aside>
      </section>

      <section id="formScreen" class="screen form-screen">
        <div class="form-heading">
          <button type="button" class="back-link" data-go="welcome">
            <i class="fa-solid fa-arrow-left">
            </i> Back</button>
          <p class="eyebrow">Library room logbook</p>
          <h1>Log your visit</h1>
          <p>Please enter your information before you proceed.</p>
        </div>
        <form id="visitForm" class="visit-form">
          <!-- Collect the student's identifying information. -->
          <label>Student name <input id="studentName" required autocomplete="name" placeholder="Enter your full name">
          </label>
          <label>Program / Course <select id="program" required>
              <option value="">Select your program or course</option>
              <option>BS Information Technology</option>
              <option>BS Computer Science</option>
              <option>BS Education</option>
              <option>BS Psychology</option>
              <option>Other</option>
            </select>
          </label>
          <label>Student year <select id="studentYear" required>
              <option value="">Select your year level</option>
              <option>1st Year</option>
              <option>2nd Year</option>
              <option>3rd Year</option>
              <option>4th Year</option>
              <option>5th Year</option>
              <option>Graduate</option>
            </select>
          </label>

          <!-- Let the student describe the reason for the visit. -->
          <fieldset>
            <legend>What is the purpose of your visit?</legend>
            <div class="purpose-options">
              <label class="purpose">
                <input type="radio" name="purpose" value="Study" required>
                <i class="fa-solid fa-book">
                </i>
                <span>Study<small>Use the library for studying</small>
                </span>
              </label>
              <label class="purpose">
                <input type="radio" name="purpose" value="Borrow Book">
                <i class="fa-solid fa-book-bookmark">
                </i>
                <span>Borrow Book<small>Visit for a book borrowing request</small>
                </span>
              </label>
            </div>
          </fieldset>

          <div class="auto-time">
            <i class="fa-solid fa-calendar-check">
            </i>
            <span>
              <b>Date & time</b>
              <small id="formTimestamp">Automatically recorded when submitted.</small>
            </span>
          </div>
          <button class="primary wide" type="submit">Continue <i class="fa-solid fa-arrow-right">
            </i>
          </button>
        </form>
      </section>

      <section id="successScreen" class="screen centered">
        <div class="success-card">
          <div class="success-icon">
            <i class="fa-solid fa-check">
            </i>
          </div>
          <p class="eyebrow">Visit recorded</p>
          <h1>Visit successfully logged!</h1>
          <p>Your library visit has been recorded. Thank you for logging your visit.</p>
          <dl id="successDetails">
          </dl>
          <button type="button" class="primary" data-go="welcome">Done <i class="fa-solid fa-arrow-right">
            </i>
          </button>
        </div>
      </section>

      <section id="how-it-works" class="how">
        <p class="eyebrow">Simple from start to finish</p>
        <h2>Just three quick steps</h2>
        <div class="steps">
          <article>
            <b>01</b>
            <i class="fa-regular fa-address-card">
            </i>
            <h3>Enter your details</h3>
            <p>Tell us your name and program.</p>
          </article>
          <article>
            <b>02</b>
            <i class="fa-solid fa-list-check">
            </i>
            <h3>Choose a purpose</h3>
            <p>Select Study or Borrow Book.</p>
          </article>
          <article>
            <b>03</b>
            <i class="fa-solid fa-circle-check">
            </i>
            <h3>Visit recorded</h3>
            <p>Your date and time are saved automatically.</p>
          </article>
        </div>
      </section>
    </main>

    <footer>
      <span>SSU Library Room Logbook</span>
      <a href="admin/admin.php">Staff / Admin Login</a>
    </footer>

    <script src="assets/js/public.js?v=4"></script>
  </body>
</html>