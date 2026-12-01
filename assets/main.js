(() => {
  const $ = (s, r = document) => r.querySelector(s),
    $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Typewriter
  const tw = $("#typed");
  if (tw && !reduce) {
    const words = JSON.parse(tw.dataset.words);
    let w = 0,
      i = words[0].length,
      del = true;
    (function tick() {
      const cur = words[w];
      i += del ? -1 : 1;
      tw.textContent = cur.slice(0, i);
      let d = del ? 50 : 100;
      if (!del && i === cur.length) {
        del = true;
        d = 1700;
      } else if (del && i === 0) {
        del = false;
        w = (w + 1) % words.length;
        d = 320;
      }
      setTimeout(tick, d);
    })();
  }

  // Counters, skill bars, reveals
  const io = new IntersectionObserver(
    (es) =>
      es.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target;
        io.unobserve(el);
        if (el.dataset.count) {
          const to = +el.dataset.count,
            t0 = performance.now();
          const f = (t) => {
            const p = Math.min((t - t0) / 1700, 1);
            el.textContent = Math.round(to * (1 - Math.pow(1 - p, 4)));
            if (p < 1) requestAnimationFrame(f);
          };
          reduce ? (el.textContent = to) : requestAnimationFrame(f);
        }
        if (el.dataset.level)
          el.style.setProperty("--w", el.dataset.level + "%");
        el.classList.add("in");
      }),
    { threshold: 0.3 }
  );
  $$("[data-count],[data-level],.rv").forEach((el) => io.observe(el));

  // 3D tilt + glow border follow
  $$(".card").forEach((c) => {
    c.addEventListener("pointermove", (e) => {
      const r = c.getBoundingClientRect(),
        x = e.clientX - r.left,
        y = e.clientY - r.top;
      c.style.setProperty("--mx", x + "px");
      c.style.setProperty("--my", y + "px");
      if (reduce || e.pointerType !== "mouse") return;
      c.style.setProperty(
        "--rx",
        ((y / r.height - 0.5) * -10).toFixed(2) + "deg"
      );
      c.style.setProperty(
        "--ry",
        ((x / r.width - 0.5) * 10).toFixed(2) + "deg"
      );
    });
    c.addEventListener("pointerleave", () => {
      c.style.setProperty("--rx", "0deg");
      c.style.setProperty("--ry", "0deg");
    });
  });

  // Glowing custom cursor (mouse only)
  if (matchMedia("(pointer:fine)").matches && !reduce) {
    const dot = $(".cur-dot"),
      ring = $(".cur-ring");
    let x = -100,
      y = -100,
      rx = -100,
      ry = -100;
    document.documentElement.classList.add("has-cur");
    addEventListener("pointermove", (e) => {
      x = e.clientX;
      y = e.clientY;
      dot.style.transform = `translate(${x}px,${y}px)`;
    });
    (function loop() {
      rx += (x - rx) * 0.16;
      ry += (y - ry) * 0.16;
      ring.style.transform = `translate(${rx}px,${ry}px)`;
      requestAnimationFrame(loop);
    })();
    document.addEventListener("pointerover", (e) =>
      ring.classList.toggle(
        "hot",
        !!e.target.closest("a,button,.card,input,textarea")
      )
    );
  }

  // Contact form
  const f = $("#cf");
  if (f) {
    const st = $("#st"),
      btn = $("button", f);
    f.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (!f.checkValidity()) {
        st.textContent = f.dataset.fill;
        st.className = "err";
        return;
      }
      btn.disabled = true;
      st.className = "";
      st.textContent = f.dataset.sending;
      try {
        const r = await fetch(f.action, {
            method: "POST",
            body: new FormData(f),
          }),
          j = await r.json();
        st.textContent = j.message;
        st.className = j.ok ? "ok" : "err";
        if (j.ok) f.reset();
      } catch {
        st.textContent = f.dataset.net;
        st.className = "err";
      }
      btn.disabled = false;
    });
  }

  // Language switch: set cookie and reload (keeps scroll position)
  const lg = $("#lang");
  if (lg)
    lg.addEventListener("click", (e) => {
      e.preventDefault();
      document.cookie =
        "lang=" +
        lg.getAttribute("hreflang") +
        ";path=/;max-age=31536000;samesite=lax";
      location.reload();
    });

  // Scroll progress bar + back-to-top button
  const pg = $(".progress"),
    tp = $(".top");
  if (pg || tp) {
    const upd = () => {
      const h = document.documentElement,
        max = h.scrollHeight - h.clientHeight,
        y = h.scrollTop || 0;
      if (pg) pg.style.width = (max > 0 ? (y / max) * 100 : 0) + "%";
      if (tp) tp.classList.toggle("on", y > 600);
    };
    addEventListener("scroll", upd, { passive: true });
    addEventListener("resize", upd);
    upd();
  }

  // Rippling wave grid background
  const cv = $("#wave");
  if (cv) {
    const ctx = cv.getContext("2d"),
      S = 64,
      A = 16,
      P = [0, 0];
    let W,
      H,
      t = 0,
      mx = -999,
      my = -999;
    const size = () => {
      const d = Math.min(devicePixelRatio || 1, 2);
      W = innerWidth;
      H = innerHeight;
      cv.width = W * d;
      cv.height = H * d;
      ctx.setTransform(d, 0, 0, d, 0, 0);
    };
    const disp = (x, y) => {
      let dx =
        Math.sin(y * 0.012 + t * 1.1) * A * 0.6 +
        Math.sin((x + y) * 0.006 - t * 0.7) * A * 0.5;
      let dy =
        Math.sin(x * 0.012 + t) * A +
        Math.sin((x - y) * 0.006 + t * 0.6) * A * 0.5;
      const ex = x - mx,
        ey = y - my,
        d2 = ex * ex + ey * ey;
      if (d2 > 1 && d2 < 90000) {
        const k = (Math.exp(-d2 / 18000) * 28) / Math.sqrt(d2);
        dx += ex * k;
        dy += ey * k;
      }
      P[0] = x + dx;
      P[1] = y + dy;
    };
    const draw = () => {
      ctx.clearRect(0, 0, W, H);
      ctx.lineWidth = 1;
      ctx.strokeStyle = "rgba(176,96,255,.24)";
      ctx.beginPath();
      for (let y = -S; y <= H + S; y += S)
        for (let x = -S, f = true; x <= W + S; x += 20) {
          disp(x, y);
          f ? ctx.moveTo(P[0], P[1]) : ctx.lineTo(P[0], P[1]);
          f = false;
        }
      for (let x = -S; x <= W + S; x += S)
        for (let y = -S, f = true; y <= H + S; y += 20) {
          disp(x, y);
          f ? ctx.moveTo(P[0], P[1]) : ctx.lineTo(P[0], P[1]);
          f = false;
        }
      ctx.stroke();
    };
    size();
    addEventListener("resize", () => {
      size();
      draw();
    });
    addEventListener("pointermove", (e) => {
      mx = e.clientX;
      my = e.clientY;
    });
    if (reduce) draw();
    else
      (function loop() {
        t += 0.012;
        draw();
        requestAnimationFrame(loop);
      })();
  }
})();
