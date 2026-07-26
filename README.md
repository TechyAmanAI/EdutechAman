# Cinematic Motion Graphics & AI Video Portfolio

A production-ready, highly animated full-stack portfolio website custom-engineered for professional motion designers, videographers, and AI video producers. This application features smooth scroll mechanics, an interactive 3D particle torus knot, a horizontal sliding reels carousel with auto-playing video previews, filtered grids for long-form video, a custom-designed cursor, and a direct messaging contact form backed by an Express server and the Resend API.

---

## 🛠️ Tech Stack & Integrations

- **Frontend & Core Render**: React 19 + TypeScript + Vite + Tailwind CSS v4.
- **Animations & Kinetics**: 
  - **Framer Motion (`motion/react`)**: Hand-crafted staggered word/phrase entries, layout animations for carousel filtering, and custom modular fade triggers.
  - **GSAP with ScrollTrigger**: Parallax, spotlight pins, and reveal scroll animations.
- **Smooth Navigation**: **Lenis** smooth scrolling engine.
- **Interactive 3D Graphics**: Vanilla **Three.js** creating a lightweight, mouse-reactive particle torus knot in the hero background (optimized for high FPS and React 19 compatibility).
- **Video Swiping / Carousel**: **Embla Carousel** for frictionless, native touch swipe sliding of project reels.
- **Tools Strip**: **React Fast Marquee** infinite scrolling ticker for software and AI tool stacks.
- **Forms & Validation**: **React Hook Form** + **Zod Schema Resolver** + hidden honeymoon anti-spam trap.
- **Full-Stack Server & Email API**: **Express** server acting as a secure proxy to process contact messages and dispatch emails via the **Resend API**.

---

## 🎨 Visual Identity — "Cinematic Motion"

- **Palette**: Deep charcoal-slate backdrops (`#0B0B0D`), dark glassmorphism surfaces (`#16161A`), refined metallic borders (`#2A2A2E`), luxurious gold accents (`#E8B44C`), and electric violet Highlights (`#7B61FF`) for AI specialized modules.
- **Texture**: Subtle animated SVG-based film-grain overlay (`opacity-3.5`) across the site to establish an organic, physical, cinematic film atmosphere.
- **Islamic Sub-Theme**: Selecting the "Islamic Reels Edits" filter shifts the background colors towards an elegant deep-green gradient (`#081E13`) paired with a faint geometric Islamic line-art motif background.

---

## 📂 Project Structure

```bash
├── server.ts              # Express server (handles API routes & Vite middleware proxy)
├── src/
│   ├── main.tsx           # React entrypoint
│   ├── App.tsx            # Main Orchestrator component & Hero Section
│   ├── index.css          # Global CSS, Tailwind v4 @theme, scrollbar, grain & custom cursor definitions
│   ├── types.ts           # Shared TypeScript interfaces (Reels, Contacts, Stats)
│   ├── data.ts            # Configurable database/mock data of all work items & projects
│   └── components/
│       ├── NavBar.tsx         # Blurring navbar with scroll tracking & full-screen mobile menu
│       ├── CustomCursor.tsx   # Dot & trailing follower ring with interactive expand triggers
│       ├── Interactive3D.tsx  # Canvas 3D particle Torus Knot (responsive mouse tracking)
│       ├── StatsSection.tsx   # Native IntersectionObserver stats counter
│       ├── About.tsx          # Career bio with asymmetric portrait visual frame
│       ├── Services.tsx       # Hover-tilting capabilities grid with glows
│       ├── ReelsCarousel.tsx  # Embla horizontal reel slider with video autoplay previews & modals
│       ├── YouTubeGrid.tsx    # Filtered long-form production grid (lazy-loaded iframes)
│       ├── CaseStudy.tsx      # Spotlight Pin-and-Reveal Case Study with GSAP triggers
│       ├── Testimonials.tsx   # Fading client endorsement card slider
│       └── ContactForm.tsx    # Zod form + Calendly inline + Floating pulsing WhatsApp link
├── package.json           # Node.js dependencies and full-stack bundle scripts
└── .env.example           # Documented template for external secrets and variables
```

---

## 🚀 Setup & Installation

### 1. Configure Secrets & Environment Variables
Copy `.env.example` into a local `.env` file and declare your secret values:
```bash
# General
APP_URL="http://localhost:3000"

# Resend API (To send actual contact emails to your inbox)
RESEND_API_KEY="re_your_api_key_here"
CONTACT_EMAIL="your-receiving-email@domain.com"

# External Integrations
CALENDLY_URL="https://calendly.com/your-username/30min"
WHATSAPP_NUMBER="1234567890" # Country code prefixed, no spaces
```

### 2. Install Dependencies
```bash
npm install
```

### 3. Run Locally in Development Mode
This starts the full-stack Express backend, proxying all Vite hot-module-replacement assets instantly:
```bash
npm run dev
```
Open [http://localhost:3000](http://localhost:3000) inside your web browser.

### 4. Build for Production Deployment
Vite bundles the client static assets, and `esbuild` compiles the backend `server.ts` into a standalone CommonJS bundle inside `dist/server.cjs`:
```bash
npm run build
```

### 5. Start Production Server
Launch the compiled production bundle:
```bash
npm run start
```
This is fully compatible with one-command hosting services like Vercel, Heroku, or Cloud Run containers.

---

## 🔒 Security & Performance Guidelines

- **API Secret Shielding**: The Resend API key is **never** sent to the client. The browser communicates with `/api/contact` on our Express backend, preserving your key safety.
- **Touch-Aware Micro-Interactions**: The custom cursor is automatically hidden on touch-enabled or mobile devices (`@media (hover: none)`) to guarantee a native feel.
- **Resource Budgeting**: Particle counts and active canvas renderings are throttled or scaled down on mobile/tablet widths to keep animation loads fluid and light.
- **Lighthouse Performance Optimization (≥85 target)**: All YouTube iframes inside the Long-Form grid are strictly lazy-loaded. The iframe is only injected into the DOM when a user actively clicks a preview thumbnail, preventing massive third-party scripts from clogging page-load speeds.
