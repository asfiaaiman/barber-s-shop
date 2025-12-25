<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- GSAP -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

<script>
  window.addEventListener('load', () => {
    if (typeof gsap === 'undefined') {
      console.warn('GSAP not loaded, skipping animations');
      return;
    }
    
    gsap.registerPlugin(ScrollTrigger);

    const circle = document.querySelector('.hero svg circle');
    if (circle) {
      gsap.to(circle, { strokeDashoffset: 0, duration: 2.5, ease: 'power2.inOut' });
    }

    gsap.to('.gold-line', {
      backgroundPosition: '200% center',
      duration: 2,
      repeat: -1,
      ease: 'linear'
    });

    // Animate hero elements - animate from current position for smooth effect
    const heroH1 = document.querySelector('.hero h1');
    const heroP = document.querySelector('.hero p');
    const heroA = document.querySelector('.hero a');
    
    if (heroH1) {
      gsap.from(heroH1, { y: 50, opacity: 0.3, duration: 1.6, delay: 0.5, ease: 'power2.out' });
    }
    if (heroP) {
      gsap.from(heroP, { y: 20, opacity: 0.5, duration: 1.2, delay: 0.8, ease: 'power2.out' });
    }
    if (heroA) {
      gsap.from(heroA, { scale: 0.9, opacity: 0.7, duration: 1, delay: 1, ease: 'power2.out' });
    }

    gsap.from('.barber-card', {
      scrollTrigger: { trigger: '.barber-card', start: 'top 75%' },
      y: 120,
      opacity: 0,
      duration: 1.4
    });

    gsap.from('.service-card', {
      scrollTrigger: { trigger: '#services', start: 'top 75%' },
      y: 80,
      opacity: 0,
      stagger: 0.25,
      duration: 1
    });

    const toggle = document.getElementById('themeToggle');
    toggle.addEventListener('click', () => {
      document.body.classList.toggle('light-mode');
      toggle.textContent = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
      gsap.fromTo('body', { opacity: 0.6 }, { opacity: 1, duration: 0.6 });
    });

    const magneticBtns = document.querySelectorAll('.magnetic-btn');
    magneticBtns.forEach(btn => {
      btn.addEventListener('mousemove', e => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width/2;
        const y = e.clientY - rect.top - rect.height/2;
        gsap.to(btn, { x: x*0.2, y: y*0.2, duration: 0.3 });
      });
      btn.addEventListener('mouseleave', () => gsap.to(btn, { x:0, y:0, duration:0.5 }));
    });

    gsap.to('.hero', {
      scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true },
      y: -50,
      scale: 1.02
    });

    // Intro animation
    const intro = document.getElementById('intro');
    if (intro) {
      setTimeout(() => {
        if (typeof gsap !== 'undefined') {
          gsap.to(intro, { opacity: 0, duration: 0.8, onComplete: () => {
            intro.style.display = 'none';
          }});
        } else {
          // Fallback if GSAP doesn't load
          intro.style.opacity = '0';
          intro.style.transition = 'opacity 0.8s';
          setTimeout(() => {
            intro.style.display = 'none';
          }, 800);
        }
      }, 2000);
    }

    // Smooth scroll for anchor links with navbar offset
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href === '') return;
        
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          const navbar = document.querySelector('.navbar');
          const navbarHeight = navbar ? navbar.offsetHeight : 0;
          const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight - 20;
          
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });
  });
</script>

