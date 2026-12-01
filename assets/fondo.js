(() => {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const escena = document.createElement('div');
  escena.id = 'fondo-itachi-escena';
  escena.setAttribute('aria-hidden', 'true');

  const capaImagen = document.createElement('div');
  capaImagen.className = 'fondo-itachi-img';

  const capaVelo = document.createElement('div');
  capaVelo.className = 'fondo-itachi-velo';

  const canvas = document.createElement('canvas');
  canvas.id = 'fondo-cuervos-canvas';

  escena.appendChild(capaImagen);
  escena.appendChild(capaVelo);
  escena.appendChild(canvas);
  document.body.prepend(escena);

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let width = 0;
  let height = 0;
  let dpr = 1;

  const pointer = {
    x: -9999,
    y: -9999,
    nx: 0,
    ny: 0,
    active: false,
    speed: 0,
  };

  let curNx = 0;
  let curNy = 0;
  let lastPointerX = 0;
  let lastPointerY = 0;

  const logos = Array.from(document.querySelectorAll('.header-logo'));

  function resize() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }

  resize();
  window.addEventListener('resize', resize);

  const CUERVOS_COUNT = 15;
  const PLUMAS_COUNT = 12;

  function crearCuervo(aleatorioX = true) {
    const dir = Math.random() < 0.5 ? 1 : -1;
    const baseSpeed = 0.45 + Math.random() * 0.65;
    return {
      x: aleatorioX ? Math.random() * width : (dir > 0 ? -60 : width + 60),
      y: 40 + Math.random() * Math.max(height - 80, 200),
      vx: dir * baseSpeed,
      vy: (Math.random() - 0.5) * 0.28,
      baseVx: dir * baseSpeed,
      baseVy: (Math.random() - 0.5) * 0.25,
      size: 13 + Math.random() * 14,
      flapPhase: Math.random() * Math.PI * 2,
      flapSpeed: 0.08 + Math.random() * 0.05,
      alpha: 0.34 + Math.random() * 0.36,
      alert: 0,
    };
  }

  function crearPluma(aleatorioY = true) {
    return {
      x: Math.random() * width,
      y: aleatorioY ? Math.random() * height : -20,
      vx: (Math.random() - 0.5) * 0.4,
      vy: 0.35 + Math.random() * 0.45,
      len: 6 + Math.random() * 7,
      rot: Math.random() * Math.PI * 2,
      rotSpeed: (Math.random() - 0.5) * 0.03,
      sway: Math.random() * Math.PI * 2,
      alpha: 0.2 + Math.random() * 0.28,
    };
  }

  const cuervos = Array.from({ length: CUERVOS_COUNT }, () => crearCuervo(true));
  const plumas = Array.from({ length: PLUMAS_COUNT }, () => crearPluma(true));

  window.addEventListener('pointermove', (e) => {
    const dx = e.clientX - lastPointerX;
    const dy = e.clientY - lastPointerY;
    pointer.speed = Math.min(Math.hypot(dx, dy), 45);
    lastPointerX = e.clientX;
    lastPointerY = e.clientY;
    pointer.x = e.clientX;
    pointer.y = e.clientY;
    pointer.nx = e.clientX / Math.max(width, 1) - 0.5;
    pointer.ny = e.clientY / Math.max(height, 1) - 0.5;
    pointer.active = true;
  }, { passive: true });

  window.addEventListener('pointerleave', () => {
    pointer.active = false;
    pointer.nx = 0;
    pointer.ny = 0;
  });

  function dibujarCuervo(c) {
    const wingLift = Math.sin(c.flapPhase) * (0.55 + c.alert * 0.35);
    const angle = Math.atan2(c.vy, c.vx);
    const flip = c.vx < 0 ? -1 : 1;

    ctx.save();
    ctx.translate(c.x, c.y);
    ctx.rotate(angle * 0.32);
    ctx.scale(flip, 1);

    const s = c.size;
    ctx.fillStyle = `rgba(28, 21, 17, ${Math.min(0.88, c.alpha + c.alert * 0.28)})`;

    // Ala trasera
    ctx.beginPath();
    ctx.moveTo(-s * 0.12, -s * 0.05);
    ctx.quadraticCurveTo(-s * 0.45, -s * (0.85 * wingLift + 0.35), -s * 1.05, -s * (0.65 * wingLift + 0.1));
    ctx.quadraticCurveTo(-s * 0.55, -s * (0.25 * wingLift), -s * 0.2, s * 0.08);
    ctx.closePath();
    ctx.fill();

    // Cuerpo y cola
    ctx.beginPath();
    ctx.moveTo(-s * 0.85, s * 0.25);
    ctx.lineTo(-s * 0.32, s * 0.08);
    ctx.quadraticCurveTo(s * 0.08, -s * 0.18, s * 0.48, -s * 0.06);
    ctx.lineTo(s * 0.72, -s * 0.02);
    ctx.lineTo(s * 0.46, s * 0.08);
    ctx.quadraticCurveTo(s * 0.1, s * 0.24, -s * 0.35, s * 0.18);
    ctx.lineTo(-s * 0.72, s * 0.38);
    ctx.closePath();
    ctx.fill();

    // Ala delantera
    ctx.beginPath();
    ctx.moveTo(s * 0.04, 0);
    ctx.quadraticCurveTo(-s * 0.15, -s * (1.05 * wingLift + 0.22), -s * 0.82, -s * (0.88 * wingLift - 0.05));
    ctx.quadraticCurveTo(-s * 0.3, -s * (0.32 * wingLift - 0.08), -s * 0.08, s * 0.12);
    ctx.closePath();
    ctx.fill();

    // Destello ojo Sharingan cuando reacciona cerca del cursor
    if (c.alert > 0.25) {
      ctx.fillStyle = `rgba(210, 35, 42, ${c.alert * 0.85})`;
      ctx.beginPath();
      ctx.arc(s * 0.38, -s * 0.04, Math.max(1.3, s * 0.08), 0, Math.PI * 2);
      ctx.fill();
    }

    ctx.restore();
  }

  function dibujarPluma(p) {
    ctx.save();
    ctx.translate(p.x, p.y);
    ctx.rotate(p.rot);
    ctx.fillStyle = `rgba(34, 25, 20, ${p.alpha})`;
    ctx.beginPath();
    ctx.ellipse(0, 0, p.len, p.len * 0.28, 0, 0, Math.PI * 2);
    ctx.fill();
    ctx.restore();
  }

  function frame() {
    if (prefersReduced) return;

    curNx += (pointer.nx - curNx) * 0.06;
    curNy += (pointer.ny - curNy) * 0.06;

    const bgTx = (-curNx * 34).toFixed(2);
    const bgTy = (-curNy * 22).toFixed(2);
    capaImagen.style.transform = `translate3d(${bgTx}px, ${bgTy}px, 0) scale(1.07)`;

    for (let i = 0; i < logos.length; i++) {
      const factor = i % 2 === 0 ? 1 : -1;
      const lx = (curNx * 12 * factor).toFixed(2);
      const ly = (curNy * 8).toFixed(2);
      const lrot = (curNx * 5 * factor).toFixed(2);
      logos[i].style.translate = `${lx}px ${ly}px`;
      logos[i].style.rotate = `${lrot}deg`;
    }

    ctx.clearRect(0, 0, width, height);

    for (let i = 0; i < plumas.length; i++) {
      const p = plumas[i];
      p.sway += 0.025;
      p.x += p.vx + Math.sin(p.sway) * 0.35;
      p.y += p.vy;
      p.rot += p.rotSpeed;

      if (pointer.active) {
        const dx = p.x - pointer.x;
        const dy = p.y - pointer.y;
        const dist = Math.hypot(dx, dy);
        if (dist > 1 && dist < 130) {
          const push = (1 - dist / 130) * 1.1;
          p.x += (dx / dist) * push;
          p.y += (dy / dist) * push;
          p.rot += 0.08;
        }
      }

      if (p.y > height + 25 || p.x < -30 || p.x > width + 30) {
        plumas[i] = crearPluma(false);
      }

      dibujarPluma(p);
    }

    for (let i = 0; i < cuervos.length; i++) {
      const c = cuervos[i];

      if (pointer.active) {
        const dx = c.x - pointer.x;
        const dy = c.y - pointer.y;
        const dist = Math.hypot(dx, dy);
        const radio = 190;

        if (dist > 0.5 && dist < radio) {
          const fuerza = (1 - dist / radio);
          const nx = dx / dist;
          const ny = dy / dist;
          // Repulsión + giro tangencial tipo bandada
          c.vx += (nx * 0.42 - ny * 0.16) * fuerza * (1 + pointer.speed * 0.03);
          c.vy += (ny * 0.42 + nx * 0.16) * fuerza * (1 + pointer.speed * 0.03);
          c.alert = Math.min(1, c.alert + 0.14);
        } else {
          c.alert = Math.max(0, c.alert - 0.025);
        }
      } else {
        c.alert = Math.max(0, c.alert - 0.025);
      }

      // Retorno suave al vuelo normal
      c.vx += (c.baseVx - c.vx) * 0.025;
      c.vy += (c.baseVy - c.vy) * 0.025;

      const maxVel = 4.6;
      const vel = Math.hypot(c.vx, c.vy);
      if (vel > maxVel) {
        c.vx = (c.vx / vel) * maxVel;
        c.vy = (c.vy / vel) * maxVel;
      }

      c.x += c.vx;
      c.y += c.vy;
      c.flapPhase += c.flapSpeed * (1 + c.alert * 1.9);

      if (c.x < -80) c.x = width + 70;
      if (c.x > width + 80) c.x = -70;
      if (c.y < -60) c.y = height + 50;
      if (c.y > height + 60) c.y = -50;

      dibujarCuervo(c);
    }

    pointer.speed *= 0.85;
    requestAnimationFrame(frame);
  }

  requestAnimationFrame(frame);
})();
