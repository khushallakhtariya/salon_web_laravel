// // Mobile Navigation Toggle
// const hamburger = document.getElementById('hamburger');
// const navMenu = document.getElementById('nav-menu');

// if (hamburger && navMenu) {
//     hamburger.addEventListener('click', () => {
//         hamburger.classList.toggle('active');
//         navMenu.classList.toggle('active');
//     });

//     // Close mobile menu when clicking on a link
//     document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
//         hamburger.classList.remove('active');
//         navMenu.classList.remove('active');
//     }));
// }

// // Form Handling
// document.addEventListener('DOMContentLoaded', function() {
//     // Contact Form
//     const contactForm = document.getElementById('contactForm');
//     if (contactForm) {
//         contactForm.addEventListener('submit', function(e) {
//             e.preventDefault();
            
//             // Get form data
//             const formData = new FormData(contactForm);
//             const name = formData.get('name');
//             const email = formData.get('email');
//             const message = formData.get('message');
            
//             // Simple validation
//             if (!name || !email || !message) {
//                 alert('Please fill in all required fields');
//                 return;
//             }
            
//             // In a real application, you would send this data to a server
//             console.log('Contact form submitted:', { name, email, message });
//             alert('Thank you for your message! We will get back to you soon.');
//             contactForm.reset();
//         });
//     }
    
//     // Login Form
//     const loginForm = document.getElementById('loginForm');
//     if (loginForm) {
//         loginForm.addEventListener('submit', function(e) {
//             e.preventDefault();
            
//             const formData = new FormData(loginForm);
//             const email = formData.get('email');
//             const password = formData.get('password');
            
//             if (!email || !password) {
//                 alert('Please fill in all fields');
//                 return;
//             }
            
//             // In a real application, you would authenticate with a server
//             console.log('Login attempt:', { email, password });
//             alert('Login functionality would be implemented here');
//             loginForm.reset();
//         });
//     }
    
//     // Register Form
//     const registerForm = document.getElementById('registerForm');
//     if (registerForm) {
//         registerForm.addEventListener('submit', function(e) {
//             e.preventDefault();
            
//             const formData = new FormData(registerForm);
//             const name = formData.get('name');
//             const email = formData.get('email');
//             const password = formData.get('password');
//             const confirmPassword = formData.get('confirmPassword');
            
//             if (!name || !email || !password || !confirmPassword) {
//                 alert('Please fill in all fields');
//                 return;
//             }
            
//             if (password !== confirmPassword) {
//                 alert('Passwords do not match');
//                 return;
//             }
            
//             // In a real application, you would send this data to a server
//             console.log('Registration attempt:', { name, email, password });
//             alert('Registration successful! You can now login.');
//             window.location.href = 'login.html';
//         });
//     }
// });

// // Active Page Highlighting
// document.addEventListener('DOMContentLoaded', function() {
//     const currentPage = window.location.pathname.split('/').pop();
//     const navLinks = document.querySelectorAll('.nav-link');
    
//     navLinks.forEach(link => {
//         const linkPage = link.getAttribute('href');
//         if (linkPage === currentPage) {
//             link.classList.add('active');
//         } else {
//             link.classList.remove('active');
//         }
//     });
// });

// // Simple Animation on Scroll
// window.addEventListener('scroll', function() {
//     const navbar = document.querySelector('.navbar');
//     const backToTop = document.getElementById('backToTop');
//     if (window.scrollY > 100) {
//         navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
//         if (backToTop) backToTop.classList.add('visible');
//     } else {
//         navbar.style.boxShadow = 'none';
//         if (backToTop) backToTop.classList.remove('visible');
//     }
// });

// // FAQ toggle
// document.addEventListener('click', function(e) {
//     const btn = e.target.closest('.faq-question');
//     if (!btn) return;
//     const item = btn.closest('.faq-item');
//     if (!item) return;
//     item.classList.toggle('open');
// });

// // Floating Actions: WhatsApp and Back to Top
// document.addEventListener('DOMContentLoaded', function() {
//     const backToTopBtn = document.getElementById('backToTop');
//     if (backToTopBtn) {
//         backToTopBtn.addEventListener('click', function() {
//             window.scrollTo({ top: 0, behavior: 'smooth' });
//         });
//     }

//     const whatsappBtn = document.getElementById('whatsappBtn');
//     if (whatsappBtn) {
//         whatsappBtn.addEventListener('click', function() {
//             // Replace with your WhatsApp number in international format without '+'
//             const phone = '1234567890';
//             const text = encodeURIComponent('Hello! I would like to book an appointment.');
//             const url = `https://wa.me/${phone}?text=${text}`;
//             window.open(url, '_blank');
//         });
//     }
// });