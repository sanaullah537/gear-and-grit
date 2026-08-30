document.addEventListener('DOMContentLoaded', function () {
  // Mobile nav toggle
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('siteNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var isOpen = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // Highlight active nav link
  var links = document.querySelectorAll('.site-nav a, .admin-sidebar nav a');
  var current = window.location.pathname.split('/').pop() || 'index.php';
  links.forEach(function (link) {
    if (link.getAttribute('href') && link.getAttribute('href').indexOf(current) !== -1 && current !== '') {
      link.classList.add('active');
    }
  });

  // Simple client-side validation feedback for the contact form
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      var required = contactForm.querySelectorAll('[required]');
      var valid = true;
      required.forEach(function (field) {
        if (!field.value.trim()) valid = false;
      });
      if (!valid) {
        e.preventDefault();
        alert('Please fill in all required fields before sending.');
      }
    });
  }

  // Confirm before deleting records in the admin panel
  var deleteLinks = document.querySelectorAll('.confirm-delete');
  deleteLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this? This cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // Live image preview on admin upload forms
  var imageInput = document.getElementById('imageInput');
  var previewImg = document.getElementById('imagePreview');
  if (imageInput && previewImg) {
    imageInput.addEventListener('change', function () {
      if (imageInput.files && imageInput.files[0]) {
        previewImg.src = URL.createObjectURL(imageInput.files[0]);
        previewImg.style.display = 'block';
      }
    });
  }
});
