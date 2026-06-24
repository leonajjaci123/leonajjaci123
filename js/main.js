// Copy IP address to clipboard
function copyIP(ip, button) {
  navigator.clipboard.writeText(ip).then(() => {
    const originalText = button.textContent;
    button.textContent = '✅ คัดลอกแล้ว!';
    button.style.background = '#4caf50';
    
    setTimeout(() => {
      button.textContent = originalText;
      button.style.background = '';
    }, 2000);
  }).catch(() => {
    alert('ไม่สามารถคัดลอก IP ได้');
  });
}

// Smooth scroll for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});

// Active nav link on scroll
window.addEventListener('scroll', () => {
  const navLinks = document.querySelectorAll('.nav-link');
  let current = '';
  
  navLinks.forEach(link => {
    link.classList.remove('active');
  });
  
  // Always keep home active unless on different page
  document.querySelector('a[href="/"]').classList.add('active');
});

// Intersection Observer for fade-in animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.animation = 'fadeInUp 0.8s ease forwards';
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll('.section, .feat-card').forEach(el => {
  el.style.opacity = '0';
  observer.observe(el);
});

// Log page load
console.log('🎮 VeloraCraft website loaded!');