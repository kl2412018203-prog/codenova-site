/* PRELOADER */
window.addEventListener("load", () => {
  const preloader = document.getElementById("preloader");
  setTimeout(() => {
    preloader.classList.add("fade-out");
    setTimeout(() => preloader.remove(), 800);
  }, 400);
});

/* BACK TO TOP */
const toTop = document.querySelector(".to-top");
window.addEventListener("scroll", () => {
  window.scrollY > 250 ? toTop.classList.add("active") : toTop.classList.remove("active");
});
toTop.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

/* MOBILE MENU */
const menuToggle = document.querySelector(".menu-toggle");
const nav = document.querySelector("nav ul");
const navLinks = document.querySelectorAll("nav ul li a");

menuToggle.addEventListener("click", () => {
  nav.classList.toggle("show");
  menuToggle.classList.toggle("active");
});

// Close mobile menu when clicking on a link
navLinks.forEach(link => {
  link.addEventListener("click", () => {
    nav.classList.remove("show");
    menuToggle.classList.remove("active");
  });
});

// Close mobile menu when clicking outside
document.addEventListener("click", (e) => {
  if (!nav.contains(e.target) && !menuToggle.contains(e.target)) {
    nav.classList.remove("show");
    menuToggle.classList.remove("active");
  }
});

/* HEADER SCROLL */
const header = document.querySelector("header");
window.addEventListener("scroll", () => {
  window.scrollY > 50 ? header.classList.add("scrolled") : header.classList.remove("scrolled");
});

/* ACTIVE LINK */
const currentPage = window.location.pathname.split("/").pop();
document.querySelectorAll("nav a").forEach(link => {
  if (link.getAttribute("href") === currentPage) link.classList.add("active");
});

/* SMOOTH SCROLLING FOR ANCHOR LINKS */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

/* SCROLL ANIMATIONS */
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".card, .project-card, .slide-left, .fade-in");

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
          observer.unobserve(entry.target); // Stop observing once the animation is triggered
        }
      });
    }, { threshold: 0.2 }); // Trigger when 20% of the element is visible

    cards.forEach((card) => observer.observe(card));
  } else {
    // Fallback for older browsers
    cards.forEach((card) => card.classList.add("show"));
  }
});

/* (ABOUT.HTML) TEAM SECTION ANIMATIONS */
document.addEventListener("DOMContentLoaded", () => {
  const teamMembers = document.querySelectorAll(".team-member");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.5 }); // Trigger when 20% of the element is visible

  teamMembers.forEach((member) => observer.observe(member));
});


document.addEventListener("DOMContentLoaded", () => {
  const animatedElements = document.querySelectorAll(".fade-in, .slide-left, .slide-right");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.2 });

  animatedElements.forEach((element) => observer.observe(element));
});

/* (INDEX.HTML) CTA PARTICLE EFFECT */
document.addEventListener("DOMContentLoaded", () => {
  const particlesContainer = document.querySelector(".cta-particles");
  
  if (particlesContainer) {
    // Create floating particles
    for (let i = 0; i < 50; i++) {
      const particle = document.createElement("div");
      particle.className = "particle";
      
      // Random positioning
      particle.style.left = Math.random() * 100 + "%";
      particle.style.top = Math.random() * 100 + "%";
      
      // Random animation delay
      particle.style.animationDelay = Math.random() * 6 + "s";
      
      // Random size variation
      const size = Math.random() * 4 + 2;
      particle.style.width = size + "px";
      particle.style.height = size + "px";
      
      particlesContainer.appendChild(particle);
    }
  }
});

/* PORTFOLIO FILTER FUNCTIONALITY */
document.addEventListener("DOMContentLoaded", () => {
  const filterButtons = document.querySelectorAll('.filter-btn');
  const projectCards = document.querySelectorAll('.project-card');
  const featuredProjects = document.querySelectorAll('.featured-project');
  const featuredSection = document.getElementById('featured-projects');

  filterButtons.forEach(button => {
    button.addEventListener('click', () => {
      // Remove active class from all buttons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      // Add active class to clicked button
      button.classList.add('active');

      const filterValue = button.getAttribute('data-filter');

      // Filter regular project cards
      projectCards.forEach(card => {
        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
          card.style.display = 'block';
          card.classList.remove('hidden');
        } else {
          card.style.display = 'none';
          card.classList.add('hidden');
        }
      });

      // Filter featured projects
      featuredProjects.forEach(project => {
        if (filterValue === 'all' || project.getAttribute('data-category') === filterValue) {
          project.style.display = 'grid';
          project.classList.remove('hidden');
        } else {
          project.style.display = 'none';
          project.classList.add('hidden');
        }
      });

      // Scroll to featured projects section
      if (featuredSection) {
        featuredSection.scrollIntoView({ 
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
});

/* FAQ ACCORDION FUNCTIONALITY */
document.addEventListener("DOMContentLoaded", () => {
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    
    question.addEventListener('click', () => {
      // Close all other FAQ items
      faqItems.forEach(otherItem => {
        if (otherItem !== item) {
          otherItem.classList.remove('active');
        }
      });
      
      // Toggle current FAQ item
      item.classList.toggle('active');
    });
  });
});