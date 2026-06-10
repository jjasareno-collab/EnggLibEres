
(function () {
  const banner   = document.querySelector('.page-banner');
  if (!banner) return;

  const canvas   = banner.querySelector('.page-banner-canvas');
  const spot     = banner.querySelector('.page-banner-spotlight');
  const bg       = banner.querySelector('.page-banner-bg');
  if (!canvas) return;

  const ctx      = canvas.getContext('2d');
  let W, H, particles = [], mouse = { x: -999, y: -999 };
  let raf;

  
  function resize() {
    W = canvas.width  = banner.offsetWidth;
    H = canvas.height = banner.offsetHeight;
  }
  resize();
  window.addEventListener('resize', () => { resize(); buildParticles(); });

 
  function rand(min, max) { return Math.random() * (max - min) + min; }

  const COLORS = ['rgba(0,200,224,', 'rgba(245,166,35,', 'rgba(0,229,255,', 'rgba(255,255,255,'];

  function makeParticle() {
    const col = COLORS[Math.floor(Math.random() * COLORS.length)];
    return {
      x:    rand(0, W),
      y:    rand(0, H),
      r:    rand(0.8, 2.2),
      dx:   rand(-0.25, 0.25),
      dy:   rand(-0.45, -0.1),   
      life: rand(0.3, 1),
      col,
      max:  rand(0.55, 0.9),
    };
  }

  function buildParticles() {
    const count = Math.floor(W / 10);   
    particles = Array.from({ length: count }, makeParticle);
  }
  buildParticles();

 
  function draw() {
    ctx.clearRect(0, 0, W, H);

    particles.forEach((p, i) => {
  
      p.life += 0.006;
      if (p.life > 1) { particles[i] = makeParticle(); return; }
      const alpha = p.life < 0.3
        ? p.life / 0.3 * p.max
        : p.life > 0.7
          ? (1 - p.life) / 0.3 * p.max
          : p.max;


      const dx = p.x - mouse.x, dy = p.y - mouse.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < 80) {
        const force = (80 - dist) / 80 * 0.6;
        p.x += (dx / dist) * force;
        p.y += (dy / dist) * force;
      }

      p.x += p.dx;
      p.y += p.dy;

  
      if (p.y < -4)  p.y = H + 4;
      if (p.x < -4)  p.x = W + 4;
      if (p.x > W+4) p.x = -4;

     
      ctx.beginPath();
      const grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 3);
      grad.addColorStop(0,   p.col + alpha + ')');
      grad.addColorStop(1,   p.col + '0)');
      ctx.fillStyle = grad;
      ctx.arc(p.x, p.y, p.r * 3, 0, Math.PI * 2);
      ctx.fill();
    });

    raf = requestAnimationFrame(draw);
  }
  draw();

  
  banner.addEventListener('mousemove', (e) => {
    const rect  = banner.getBoundingClientRect();
    const mx    = e.clientX - rect.left;
    const my    = e.clientY - rect.top;
    mouse.x = mx;
    mouse.y = my;

   
    if (spot) {
      spot.style.left = mx + 'px';
      spot.style.top  = my + 'px';
    }

  });

  banner.addEventListener('mouseleave', () => {
    mouse.x = -999; mouse.y = -999;
  });

  
  banner.addEventListener('click', (e) => {
    const rect = banner.getBoundingClientRect();
    const bx = e.clientX - rect.left;
    const by = e.clientY - rect.top;
    for (let i = 0; i < 14; i++) {
      const p = makeParticle();
      p.x = bx; p.y = by;
      p.dx = rand(-1.5, 1.5);
      p.dy = rand(-2, -0.5);
      p.r  = rand(1.5, 3);
      p.life = 0;
      p.max  = 0.95;
      particles.push(p);
    }
  });

})();
