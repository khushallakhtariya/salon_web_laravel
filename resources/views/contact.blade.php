@extends('layouts.app')
@section('content') 
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us - Glamour Salon</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  </head>
  <body>
    <!-- Navigation (same as index.html) -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="nav-logo">
          <a href="/index">Glamour Salon</a>
        </div>
        <div class="nav-menu" id="nav-menu">
          <a href="/" class="nav-link">Home</a>
          <a href="/about" class="nav-link">About</a>
          <a href="/services" class="nav-link">Services</a>
          <a href="/product" class="nav-link">Products</a>
          <a href="/contact" class="nav-link active">Contact</a>
          <a href="/login" class="nav-link">Login</a>
        </div>
        <div class="hamburger" id="hamburger">
          <span class="bar"></span>
          <span class="bar"></span>
          <span class="bar"></span>
        </div>
      </div>
    </nav>

    <!-- Contact Header -->
    <section class="page-header">
      <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with our team</p>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-page">
      <div class="container">
        <div class="contact-grid">
          <div class="contact-info">
            <h2>Visit Our Salon</h2>
            <div class="contact-item">
              <h3>Address</h3>
              <p>123 Beauty Street<br />City, State 12345</p>
            </div>
            <div class="contact-item">
              <h3>Phone</h3>
              <p>(123) 456-7890</p>
            </div>
            <div class="contact-item">
              <h3>Email</h3>
              <p>info@glamoursalon.com</p>
            </div>
            <div class="contact-item">
              <h3>Hours</h3>
              <p>
                Monday - Friday: 9am - 7pm<br />
                Saturday: 9am - 5pm<br />
                Sunday: 10am - 4pm
              </p>
            </div>
          </div>
          <div class="contact-form">
            <h2>Send Us a Message</h2>
            <form id="contactForm" action="/contact_data" method="POST">
              @csrf
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required />
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required />
              </div>
              <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" />
              </div>
              <div class="form-group">
                <label for="message">Message</label>
                <textarea
                  id="message"
                  name="message"
                  rows="5"
                  required
                ></textarea>
              </div>
              <button type="submit" class="btn">Send Message</button>
            </form>
            <div class="faq">
              <h2>Frequently Asked Questions</h2>
              <div class="faq-item">
                <button class="faq-question" type="button">
                  Do you accept walk-ins?
                </button>
                <div class="faq-answer">
                  <p>
                    We recommend booking in advance, but we do accept walk-ins
                    if slots are available.
                  </p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question" type="button">
                  What products do you use?
                </button>
                <div class="faq-answer">
                  <p>
                    We use premium, cruelty-free products from trusted brands.
                  </p>
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question" type="button">
                  Can I reschedule my appointment?
                </button>
                <div class="faq-answer">
                  <p>
                    Yes, please contact us at least 24 hours in advance for
                    rescheduling.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="map-section">
      <div class="container">
        <div class="map-embed">
          <iframe
            title="Salon Location"
            src="https://www.google.com/maps?q=Ahmedabad&output=embed"
            width="600"
            height="450"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          >
          </iframe>
        </div>
      </div>
    </section>

    <!-- Footer (same as index.html) -->
    <footer class="footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-section">
            <h3>Glamour Salon</h3>
            <p>Your destination for beauty and wellness.</p>
          </div>
          <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="/">Home</a></li>
              <li><a href="/about">About</a></li>
              <li><a href="/product">product</a></li>
              <li><a href="/contact">Contact</a></li>
            </ul>
          </div>
          <div class="footer-section">
            <h4>Contact Info</h4>
            <p>123 Beauty Street, City</p>
            <p>Phone: (123) 456-7890</p>
            <p>Email: info@glamoursalon.com</p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2023 Glamour Salon. All rights reserved.</p>
        </div>
      </div>
    </footer>

    <div class="floating-actions" aria-live="polite">
      <button
        id="whatsappBtn"
        class="fab-btn whatsapp"
        aria-label="Chat on WhatsApp"
        title="Chat on WhatsApp"
      >
        <svg
          class="fab-icon"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          aria-hidden="true"
        >
          <path
            d="M20.52 3.48A11.78 11.78 0 0 0 12.02 0C5.74 0 .7 5.04.7 11.31c0 1.99.52 3.93 1.49 5.64L0 24l7.25-2.13a11.34 11.34 0 0 0 4.77 1.06h.01c6.28 0 11.32-5.04 11.32-11.31 0-3.02-1.18-5.86-3.33-7.98ZM12.02 21.3h-.01c-1.53 0-3.03-.41-4.35-1.19l-.31-.18-4.3 1.26 1.24-4.19-.2-.32a9.33 9.33 0 0 1-1.42-4.98c0-5.16 4.2-9.35 9.37-9.35 2.5 0 4.85.97 6.62 2.73a9.19 9.19 0 0 1 2.74 6.61c0 5.16-4.2 9.35-9.38 9.35Zm5.43-7.02c-.29-.15-1.71-.84-1.98-.93-.27-.1-.46-.14-.66.14-.19.27-.76.93-.93 1.12-.17.19-.34.21-.63.07-.29-.15-1.2-.44-2.28-1.41-.84-.74-1.41-1.65-1.58-1.94-.17-.29-.02-.45.13-.6.14-.14.29-.34.43-.51.14-.17.19-.29.29-.48.1-.19.05-.36-.02-.51-.07-.14-.66-1.59-.91-2.18-.24-.58-.49-.5-.66-.51-.17-.01-.36-.01-.55-.01-.19 0-.51.07-.78.36-.27.29-1.03 1-1.03 2.44 0 1.44 1.06 2.83 1.21 3.02.15.19 2.09 3.19 5.07 4.47.71.31 1.27.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.71-.7 1.95-1.38.24-.68.24-1.26.17-1.38-.07-.12-.26-.19-.55-.34Z"
            fill="currentColor"
          />
        </svg>
      </button>
      <button
        id="backToTop"
        class="fab-btn top"
        aria-label="Back to top"
        title="Back to top"
      >
        <svg
          class="fab-icon"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          aria-hidden="true"
        >
          <path d="M12 4l-7 7h4v7h6v-7h4l-7-7z" fill="currentColor" />
        </svg>
      </button>
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
  </body>
</html>
@endsection
