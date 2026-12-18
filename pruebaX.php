<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Colegio de Médicos del Estado Aragua - Servicios y Actividades</title>
  <style>
    :root {
      --bg-page: #edf3f7;
      --bg-card: #ffffff;
      --primary: #116f8e;
      --primary-hover: #0b536b;
      --primary-soft: #e3f1f6;
      --text-dark: #111827;
      --text-muted: #4b5563;
      --border-card: #d9e4ec;
      --shadow-card: 0 4px 14px rgba(17, 111, 142, 0.06);
      --radius: 14px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: linear-gradient(180deg, #f5f9fb 0%, var(--bg-page) 100%);
      color: var(--text-dark);
      line-height: 1.45;
    }

    .container {
      max-width: 1180px;
      margin: 0 auto;
    }

    /* ENCABEZADO */
    .cma-header {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      text-align: center;
      margin-bottom: 1.75rem;
      padding: 0.5rem 0;
    }

    .cma-logo {
      position: absolute;
      left: 0;
      width: 68px;
      height: 68px;
      object-fit: contain;
    }

    .cma-header-text h1 {
      font-size: clamp(1.3rem, 2.8vw, 2.1rem);
      font-weight: 800;
      color: #0b1320;
      letter-spacing: -0.01em;
    }

    .cma-header-text p {
      font-size: clamp(0.9rem, 1.4vw, 1.05rem);
      color: #374151;
      font-weight: 500;
      margin-top: 0.2rem;
    }

    /* GRILLA PRINCIPAL (3 COLUMNAS) */
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.15rem;
    }

    .card {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: var(--radius);
      box-shadow: var(--shadow-card);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 22px rgba(17, 111, 142, 0.12);
    }

    .card-span-2 {
      grid-column: span 2;
    }

    /* BOTONES */
    .btn-cma {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--primary);
      color: #ffffff;
      border: none;
      border-radius: 6px;
      padding: 0.5rem 1.05rem;
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s ease;
      text-decoration: none;
      white-space: nowrap;
      position: relative;
      z-index: 2;
    }

    .btn-cma:hover {
      background: var(--primary-hover);
    }

    /* ICONO SUPERIOR IZQUIERDO */
    .icon-box {
      width: 38px;
      height: 38px;
      border-radius: 8px;
      background: var(--primary-soft);
      color: var(--primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .badge {
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.25rem 0.65rem;
      border-radius: 999px;
      background: var(--primary-soft);
      color: #0e4a5f;
      white-space: nowrap;
    }

    .badge-status {
      background: #e6f4ea;
      color: #1e6b3a;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .badge-status::before {
      content: "";
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #22c55e;
    }

    /* ==========================================
       FILA 1: EVENTOS, AGREMIADOS, TRÁMITES
       ========================================== */
    .card-service {
      padding: 1.25rem;
      min-height: 205px;
      justify-content: space-between;
    }

    .service-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 0.85rem;
      position: relative;
      z-index: 2;
    }

    .service-content {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      align-items: flex-end;
      gap: 0.75rem;
      flex: 1;
    }

    .service-text {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      align-items: flex-start;
      position: relative;
      z-index: 2;
    }

    .service-text h2 {
      font-size: 1.15rem;
      font-weight: 800;
      color: #0f172a;
      text-transform: uppercase;
    }

    .service-text p {
      font-size: 0.85rem;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
    }

    .service-img-wrap {
      display: flex;
      justify-content: flex-end;
      align-items: flex-end;
      height: 100%;
    }

    .service-img-wrap img {
      width: 100%;
      max-width: 145px;
      height: 120px;
      object-fit: contain;
      object-position: bottom right;
      display: block;
    }

    /* ==========================================
       FILA 2: CONCURSO CIENTÍFICO
       ========================================== */
    .card-scientific {
      padding: 1.35rem;
      justify-content: space-between;
      gap: 1rem;
    }

    .sci-eyebrow {
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--primary);
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    .sci-body {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 0.85rem;
      align-items: center;
      margin: 0.75rem 0;
    }

    .sci-date {
      font-size: 0.82rem;
      color: var(--text-muted);
      display: block;
      margin-bottom: 0.35rem;
    }

    .sci-text h2 {
      font-size: 1.35rem;
      font-weight: 800;
      line-height: 1.18;
      color: #0f172a;
      margin-bottom: 0.5rem;
    }

    .sci-text p {
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    .sci-poster img {
      width: 100%;
      height: 175px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 6px 16px rgba(15, 23, 42, 0.14);
      display: block;
    }

    .card-footer-center {
      display: flex;
      justify-content: center;
      margin-top: auto;
    }

    /* ==========================================
       FILA 2: MEDICINA VIAL (2 COLUMNAS)
       ========================================== */
    .card-vial {
      padding: 2rem 1.5rem;
      min-height: 310px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      background: linear-gradient(180deg, #fafdff 0%, #eef5f9 100%);
    }

    .vial-bg-img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: bottom center;
      opacity: 0.28;
      z-index: 0;
      pointer-events: none;
    }

    .vial-foreground {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.65rem;
      max-width: 480px;
    }

    .vial-foreground .icon-box {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      margin-bottom: 0.25rem;
    }

    .vial-foreground h2 {
      font-size: clamp(1.5rem, 2.5vw, 1.95rem);
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.01em;
    }

    .vial-foreground p {
      font-size: 0.95rem;
      color: #334155;
      margin-bottom: 0.5rem;
    }

    /* ==========================================
       FILA 3: ACTIVIDADES DEPORTIVAS
       ========================================== */
    .card-sports {
      padding: 1.35rem;
      text-align: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .card-sports h2 {
      font-size: 1.08rem;
      font-weight: 800;
      color: #0f172a;
    }

    .card-sports .subtitle {
      font-size: 0.82rem;
      color: var(--text-muted);
      margin-top: 0.2rem;
    }

    .sports-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 0.85rem 0.65rem;
      margin: 0.5rem 0;
    }

    .sport-item {
      width: 30%;
      min-width: 72px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.3rem;
    }

    .sport-item img {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e2e8f0;
      display: block;
    }

    .sport-item span {
      font-size: 0.78rem;
      font-weight: 600;
      color: #1e293b;
    }

    /* ==========================================
       FILA 3: CONCURSO DE PINTURA
       ========================================== */
    .card-painting {
      text-align: center;
      justify-content: space-between;
    }

    .painting-banner {
      width: 100%;
      height: 175px;
      object-fit: cover;
      display: block;
    }

    .painting-body {
      padding: 1rem 1.25rem 1.35rem;
      display: flex;
      flex-direction: column;
      flex: 1;
      justify-content: space-between;
      gap: 0.85rem;
    }

    .painting-body h2 {
      font-size: 1.08rem;
      font-weight: 800;
      color: #0f172a;
    }

    .painting-body p {
      font-size: 0.82rem;
      color: var(--text-muted);
      margin-top: 0.25rem;
    }

    .painting-footer {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1.25rem;
      margin-top: auto;
    }

    .painting-qr {
      width: 58px;
      height: 58px;
      object-fit: contain;
      border: 1px solid var(--border-card);
      border-radius: 6px;
      padding: 2px;
      background: #fff;
    }

    /* ==========================================
       FILA 3: UN DÍA CON LOS JUBILADOS
       ========================================== */
    .card-retirees {
      padding: 1.25rem 1.35rem 1.35rem;
      justify-content: space-between;
      gap: 1rem;
    }

    .retirees-header {
      text-align: center;
    }

    .retirees-logo {
      width: 48px;
      height: 48px;
      object-fit: contain;
      margin: 0 auto 0.45rem;
      display: block;
    }

    .retirees-header h2 {
      font-size: 1.02rem;
      font-weight: 800;
      color: #0f172a;
    }

    .retirees-schedule {
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 1rem;
      align-items: center;
    }

    .retirees-date {
      text-align: center;
      color: var(--primary);
      padding-right: 0.85rem;
      border-right: 1px solid #cbd5e1;
    }

    .retirees-date span {
      display: block;
      font-size: 0.85rem;
      font-weight: 700;
    }

    .retirees-date strong {
      display: block;
      font-size: 2.35rem;
      font-weight: 800;
      line-height: 1;
      margin: 0.15rem 0;
    }

    .retirees-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      font-size: 0.78rem;
      color: #334155;
    }

    .retirees-list strong {
      color: #0f172a;
      display: block;
      font-size: 0.8rem;
    }

    /* ==========================================
       RESPONSIVIDAD (TABLET Y MÓVIL)
       ========================================== */
    @media (max-width: 980px) {
      .cma-header {
        flex-direction: column;
        gap: 0.75rem;
      }

      .cma-logo {
        position: static;
        width: 60px;
        height: 60px;
      }

      .bento-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .card-span-2 {
        grid-column: span 2;
      }
    }

    @media (max-width: 640px) {

      .bento-grid {
        grid-template-columns: 1fr;
      }

      .card-span-2 {
        grid-column: span 1;
      }

      .service-content {
        grid-template-columns: 1fr 110px;
      }

      .sci-body {
        grid-template-columns: 1fr;
      }

      .sci-poster img {
        height: 200px;
      }

      .card-vial {
        min-height: 240px;
        padding: 1.75rem 1.25rem;
      }

      .retirees-schedule {
        grid-template-columns: 1fr;
        text-align: center;
      }

      .retirees-date {
        border-right: none;
        border-bottom: 1px solid #cbd5e1;
        padding-right: 0;
        padding-bottom: 0.65rem;
      }
    }
  </style>
</head>

<body>

  <main class="container">

    <!-- GRILLA PRINCIPAL -->
    <section class="bento-grid">

      <!-- 1. EVENTOS -->
      <article class="card card-service">
        <div class="service-top">
          <div class="icon-box" aria-hidden="true">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="4" width="18" height="18" rx="2" />
              <path d="M16 2v4M8 2v4M3 10h18" />
            </svg>
          </div>
        </div>
        <div class="service-content">
          <div class="service-text">
            <h2>Eventos</h2>
            <p>Consulta todos nuestros espacios disponibles para tus posibles eventos.</p>
            <a href="https://colegiodemedicosaragua.org/espacios/" target="_blank">
              <button class="btn-cma">Explorar espacios</button>
            </a>
          </div>
          <div class="service-img-wrap">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/02/EVENTOS-CORTA-1.webp" alt="Ilustración de Eventos">
          </div>
        </div>
      </article>

      <!-- 2. AGREMIADOS -->
      <article class="card card-service">
        <div class="service-top">
          <div class="icon-box" aria-hidden="true">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
          </div>
        </div>
        <div class="service-content">
          <div class="service-text">
            <h2>Agremiados</h2>
            <p>Información de los beneficios y servicios disponibles para los agremiados.</p>
            <a href="https://colegiodemedicosaragua.org/agremiados/" target="_blank">
              <button class="btn-cma">Ver Agremiados</button>
            </a>
          </div>
          <div class="service-img-wrap">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2024/03/AGREMIADOS-CORTA.png" alt="Ilustración de Agremiados">
          </div>
        </div>
      </article>

      <!-- 3. TRÁMITES -->
      <article class="card card-service">
        <div class="service-top">
          <div class="icon-box" aria-hidden="true">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M9 11l3 3L22 4" />
              <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
            </svg>
          </div>
        </div>
        <div class="service-content">
          <div class="service-text">
            <h2>Trámites</h2>
            <p>Requisitos para la realización de nuestros trámites en nuestra institución.</p>
            <a href="https://colegiodemedicosaragua.org/tramites/" target="_blank">
              <button class="btn-cma">Ver Trámites</button>
            </a>
          </div>
          <div class="service-img-wrap">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2024/03/TRAMITES-CORTA.png" alt="Ilustración de Trámites">
          </div>
        </div>
      </article>

      <!-- 4. CONCURSO DE TRABAJOS CIENTÍFICOS -->
      <article class="card card-scientific">
        <div>
          <span class="sci-eyebrow">Concurso de Trabajos Científicos</span>
          <div class="sci-body">
            <div class="sci-text">
              <h2>Concurso de Trabajos Científicos tipo póster</h2>
              <p>Inscríbete y participa</p>
            </div>
            <div class="sci-poster">
              <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/informes.webp" alt="Póster de Trabajos Científicos">
            </div>
          </div>
        </div>
        <div class="card-footer-center">
          <a href="https://colegiodemedicosaragua.org/trabajos-cientificos-tipo-poster/" target="_blank">
            <button class="btn-cma">Ver Detalles</button>
          </a>
        </div>
      </article>

      <!-- 5. MEDICINA VIAL (2 COLUMNAS) -->
      <article class="card card-span-2 card-vial">
        <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2024/03/MEDICINA-VIAL-CORTA-1.png" alt="" class="vial-bg-img" aria-hidden="true">
        <div class="vial-foreground">
          <div class="icon-box" aria-hidden="true">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2" />
              <circle cx="7" cy="17" r="2" />
              <circle cx="17" cy="17" r="2" />
            </svg>
          </div>
          <h2>MEDICINA VIAL</h2>
          <p>Certificación de Medicina Vial &bull; Trámites y Requisitos</p>
          <a href="https://colegiodemedicosaragua.org/medicina-vial/" target="_blank">
            <button class="btn-cma">Ver Información y Horarios</button>
          </a>
        </div>
      </article>

      <!-- 6. ACTIVIDADES DEPORTIVAS -->
      <article class="card card-sports">
        <div>
          <h2>ACTIVIDADES DEPORTIVAS</h2>
          <p class="subtitle">Torneos &bull; Áreas Deportivas</p>
        </div>
        <div class="sports-grid">
          <div class="sport-item">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/softball.webp" alt="Softbol">
            <span>Softbol</span>
          </div>
          <div class="sport-item">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/domino.webp" alt="Dominó">
            <span>Dominó</span>
          </div>
          <div class="sport-item">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/truco.webp" alt="Truco">
            <span>Truco</span>
          </div>
          <div class="sport-item">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/bolas.webp" alt="Bolas Criollas">
            <span>Bolas Criollas</span>
          </div>
          <div class="sport-item">
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/fotball.webp" alt="Fútbol Sala">
            <span>Fútbol Sala</span>
          </div>
        </div>
        <div class="card-footer-center">
          <a href="https://www.instagram.com/colegiodemedicosaraguaoficial/p/C3ieE9DvpP0/?hl=es" target="_blank">
            <button class="btn-cma">Ver Programación</button>
          </a>
        </div>
      </article>

      <!-- 7. CONCURSO DE PINTURA -->
      <article class="card card-painting">
        <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/caballete.webp" alt="Concurso de Pintura" class="painting-banner">
        <div class="painting-body">
          <div>
            <h2>CONCURSO DE PINTURA</h2>
            <p>Para médicos, comparte tu sensibilidad artística en la Semana del Médico</p>
          </div>
          <div class="painting-footer">
            <a href="https://colegiodemedicosaragua.org/concurso-de-pintura/" target="_blank">
              <button class="btn-cma">Ver Bases</button>
            </a>
            <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/12/QR-CONCURSO-DE-PINTURA.png" alt="Código QR para más información" class="painting-qr">
          </div>
        </div>
      </article>

      <!-- 8. UN DÍA CON LOS JUBILADOS -->
      <article class="card card-retirees" hidden>
        <div class="retirees-header">
          <img src="https://colegiodemedicosaragua.org/wp-content/uploads/2026/08/Escudo_Colegio_Medicos.webp" alt="Logo CMA" class="retirees-logo">
          <h2>UN DÍA CON LOS JUBILADOS</h2>
        </div>
        <div class="retirees-schedule">
          <div class="retirees-date">
            <span>Sábado</span>
            <strong>09</strong>
            <span>de Marzo</span>
          </div>
          <ul class="retirees-list">
            <li>
              <strong>8:30 a.m.</strong>
              Charla: Bienestar médico de Dr. Luis Navas, Internista
            </li>
            <li>
              <strong>9:00 a.m.</strong>
              Yoga gentil
            </li>
            <li>
              <strong>10:00 a.m.</strong>
              Gincana &bull; Área de los Caneyes
            </li>
          </ul>
        </div>
        <div class="card-footer-center">
          <a href="https://www.instagram.com/colegiodemedicosaraguaoficial/p/C3iSs5UL22i/?hl=es" target="_blank">
            <button class="btn-cma">Ver Más</button>
          </a>
        </div>
      </article>

    </section>
  </main>

</body>

</html>