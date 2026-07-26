import { useEffect, useState } from "react";
import { motion, AnimatePresence } from "motion/react";
import Lenis from "lenis";
import { Play, ArrowRight, ChevronUp, Youtube, Instagram, Linkedin, FileVideo, ShieldCheck } from "lucide-react";

// Component imports
import heroPortraitImage from "./assets/images/regenerated_image_1784743058734.jpg";
import NavBar from "./components/NavBar";
import CustomCursor from "./components/CustomCursor";
import Interactive3D from "./components/Interactive3D";
import StatsSection from "./components/StatsSection";
import About from "./components/About";
import ToolsMarquee from "./components/ToolsMarquee";
import Services from "./components/Services";
import ReelsCarousel from "./components/ReelsCarousel";
import YouTubeGrid from "./components/YouTubeGrid";
import CaseStudy from "./components/CaseStudy";
import Testimonials from "./components/Testimonials";
import ContactForm from "./components/ContactForm";

export default function App() {
  const [showIntro, setShowIntro] = useState(true);
  const [showScrollTop, setShowScrollTop] = useState(false);

  // Initialize Lenis smooth scroll
  useEffect(() => {
    const lenis = new Lenis({
      duration: 1.4,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
    });

    let rafId: number;
    function raf(time: number) {
      lenis.raf(time);
      rafId = requestAnimationFrame(raf);
    }

    rafId = requestAnimationFrame(raf);

    const handleScroll = () => {
      if (window.scrollY > 800) {
        setShowScrollTop(true);
      } else {
        setShowScrollTop(false);
      }
    };

    window.addEventListener("scroll", handleScroll);

    // Fade out introductory loading screen after 1.4s
    const timer = setTimeout(() => {
      setShowIntro(false);
    }, 1400);

    return () => {
      cancelAnimationFrame(rafId);
      lenis.destroy();
      window.removeEventListener("scroll", handleScroll);
      clearTimeout(timer);
    };
  }, []);

  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  const scrollToSection = (id: string) => {
    const el = document.querySelector(id);
    if (el) {
      el.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <>
      {/* Intro Loading Wipe animation */}
      <AnimatePresence>
        {showIntro && (
          <motion.div
            id="intro-loader"
            initial={{ opacity: 1 }}
            exit={{ opacity: 0, y: -20 }}
            transition={{ duration: 0.6, ease: "easeInOut" }}
            className="fixed inset-0 bg-bg-base z-[9999] flex flex-col items-center justify-center"
          >
            <div className="flex flex-col items-center gap-4">
              <motion.div
                initial={{ scale: 0.8, opacity: 0 }}
                animate={{ scale: 1, opacity: 1 }}
                transition={{ duration: 0.5 }}
                className="font-display font-extrabold text-2xl tracking-tighter text-txt-primary flex items-center gap-1.5"
              >
                STUDIO<span className="text-gold">MOTION</span>
              </motion.div>
              <div className="w-12 h-[2px] bg-gold rounded-full relative overflow-hidden">
                <motion.div
                  initial={{ left: "-100%" }}
                  animate={{ left: "100%" }}
                  transition={{ repeat: Infinity, duration: 1, ease: "linear" }}
                  className="absolute top-0 bottom-0 w-1/2 bg-violet-ai rounded-full"
                />
              </div>
              <button
                onClick={() => setShowIntro(false)}
                className="mt-4 font-mono text-[8px] text-txt-secondary uppercase tracking-widest hover:text-gold transition-colors"
              >
                Skip Intro
              </button>
            </div>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Main Content shell */}
      <div className="relative min-h-screen selection:bg-gold selection:text-bg-base bg-bg-base text-txt-primary">
        
        {/* Film grain cinematic texture overlay */}
        <div className="grain-overlay" />

        {/* Tailored Custom Cursor */}
        <CustomCursor />

        {/* Global Navigation */}
        <NavBar />

        {/* HERO SECTION */}
        <section
          id="home"
          className="min-h-screen relative flex items-center justify-center pt-24 overflow-hidden hero-glow"
        >
          {/* Background YouTube Video Embed - Muted, 40% Opacity, Seamless Autoplay Loop */}
          <div className="absolute inset-0 w-full h-full overflow-hidden pointer-events-none z-0">
            <iframe
              src="https://www.youtube.com/embed/BmW3ppEMjgg?autoplay=1&mute=1&controls=0&loop=1&playlist=BmW3ppEMjgg&showinfo=0&rel=0&iv_load_policy=3&modestbranding=1&enablejsapi=1&playsinline=1"
              title="Hero Background Motion Video"
              className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[180vw] h-[180vh] min-w-[100vw] min-h-[100vh] object-cover opacity-40 pointer-events-none scale-125 border-0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            />
            {/* Dark gradient overlay to keep text ultra legible */}
            <div className="absolute inset-0 bg-gradient-to-b from-bg-base/85 via-bg-base/50 to-bg-base/95 pointer-events-none" />
          </div>

          {/* Canvas abstract 3D component in background */}
          <Interactive3D />

          <div className="max-w-7xl mx-auto px-6 w-full relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center py-12 md:py-20">
            
            {/* Headline and text - Left Column */}
            <div className="lg:col-span-7 flex flex-col items-start text-left" id="hero-left">
              <div className="flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-card/60 border border-border-divider/50 mb-6">
                <span className="w-2 h-2 rounded-full bg-gold animate-pulse" />
                <span className="font-mono text-[9px] uppercase tracking-widest text-gold font-bold">
                  Available for Select Commissions
                </span>
              </div>

              {/* Kinetic Typography Title */}
              <h1 className="font-display font-extrabold text-3xl sm:text-5xl lg:text-6.5xl tracking-tight leading-[1.1] text-txt-primary select-none">
                <span className="block overflow-hidden pb-1">
                  <motion.span
                    initial={{ y: "100%" }}
                    animate={{ y: 0 }}
                    transition={{ duration: 0.6, delay: 0.1, ease: "easeOut" }}
                    className="inline-block text-txt-primary"
                  >
                    Hi I'm <span className="text-gold">Amanulla Khan</span>
                  </motion.span>
                </span>
                <span className="block overflow-hidden pb-1">
                  <motion.span
                    initial={{ y: "100%" }}
                    animate={{ y: 0 }}
                    transition={{ duration: 0.6, delay: 0.2, ease: "easeOut" }}
                    className="inline-block bg-gradient-to-r from-txt-primary via-gold to-violet-ai bg-clip-text text-transparent"
                  >
                    Motion Graphics Artist
                  </motion.span>
                </span>
              </h1>

              {/* Subheadline brief */}
              <motion.p
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.6, delay: 0.4 }}
                className="font-sans font-medium text-sm md:text-base text-txt-secondary mt-6 max-w-lg leading-relaxed font-light"
              >
                6+ years motion graphics · 3+ years generative AI video. Sculpting high-retention commercial ads, spiritual reflections, and virtual brand productions.
              </motion.p>

              {/* Hero Call to Actions */}
              <motion.div
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.6, delay: 0.5 }}
                className="flex flex-wrap items-center gap-4 mt-10 w-full"
              >
                <button
                  onClick={() => scrollToSection("#contact")}
                  className="px-8 py-4 rounded-full bg-gold hover:bg-gold-hover text-bg-base font-display font-extrabold text-xs uppercase tracking-widest transition-all duration-300 shadow-lg shadow-gold/15 flex items-center gap-2 cursor-pointer"
                >
                  Book a Call
                  <ArrowRight size={14} />
                </button>

                <button
                  onClick={() => scrollToSection("#reels")}
                  className="px-8 py-4 rounded-full border border-border-divider/60 hover:border-gold/50 text-txt-primary hover:text-gold font-display font-extrabold text-xs uppercase tracking-widest transition-all duration-300 flex items-center gap-2 cursor-pointer"
                >
                  <FileVideo size={14} />
                  View Reels
                </button>
              </motion.div>
            </div>

            {/* Portrait Image Treatment - Right Column */}
            <div className="lg:col-span-5 flex items-center justify-center relative mt-12 lg:mt-0" id="hero-right">
              <motion.div
                initial={{ opacity: 0, scale: 0.95 }}
                animate={{ opacity: 1, scale: 1 }}
                transition={{ duration: 0.8, delay: 0.3 }}
                className="relative aspect-[3/4] w-full max-w-sm rounded-3xl overflow-hidden border border-[#2a2a2e]/60 shadow-2xl bg-[#16161a]"
              >
                {/* Desaturated duotone portrait masking blending with dark canvas */}
                <img
                  src={heroPortraitImage}
                  alt="Aman Khan Motion Graphics Artist Portrait"
                  referrerPolicy="no-referrer"
                  className="w-full h-full object-cover saturate-[0.9] contrast-[1.05] brightness-[0.95] hover:scale-102 transition-transform duration-700"
                />

                {/* Soft gradient mask blending image border lines */}
                <div className="absolute inset-0 bg-gradient-to-t from-bg-base via-transparent to-black/20 pointer-events-none" />
                
                {/* Rim gold light overlay effect */}
                <div className="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-bg-base/90 via-bg-base/40 to-transparent pointer-events-none" />
                <div className="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-gold/5 via-transparent to-transparent mix-blend-screen pointer-events-none" />

                {/* Corner details */}
                <div className="absolute top-6 left-6 font-mono text-[8px] uppercase tracking-widest text-gold/50">
                  PORTFOLIO 2026
                </div>

                {/* Calligraphy Name Overlay on Portrait Card */}
                <div className="absolute inset-x-0 bottom-12 flex flex-col items-center justify-center pointer-events-none z-20">
                  <motion.span
                    initial={{ opacity: 0, scale: 0.8 }}
                    animate={{ opacity: 1, scale: 1 }}
                    transition={{ duration: 0.8, delay: 0.5 }}
                    className="font-calligraphy text-4xl sm:text-5xl text-gold drop-shadow-[0_4px_16px_rgba(0,0,0,0.95)] tracking-wide -rotate-2 select-none"
                  >
                    Aman Khan
                  </motion.span>
                </div>

                {/* Floating highlight badge */}
                <div className="absolute bottom-4 right-4 px-3 py-1 rounded-lg bg-[#0b0b0d]/80 backdrop-blur-md border border-border-divider/60 flex items-center gap-2 z-10">
                  <ShieldCheck size={13} className="text-gold" />
                  <span className="font-mono text-[8.5px] uppercase tracking-wider text-txt-primary font-bold">
                    100% Client Success
                  </span>
                </div>
              </motion.div>

              {/* Glowing background halo */}
              <div className="absolute -inset-10 bg-radial from-gold/5 via-violet-ai/3 to-transparent blur-3xl rounded-full -z-10 pointer-events-none" />
            </div>

          </div>

          {/* Animated down scroll pointer */}
          <div className="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex flex-col items-center gap-1 opacity-60">
            <span className="font-mono text-[8px] tracking-widest uppercase text-txt-secondary select-none">
              SCROLL DOWN
            </span>
            <motion.div
              animate={{ y: [0, 8, 0] }}
              transition={{ repeat: Infinity, duration: 1.5, ease: "easeInOut" }}
              className="w-1.5 h-6 rounded-full bg-border-divider flex justify-center p-0.5"
            >
              <div className="w-1 h-1.5 rounded-full bg-gold" />
            </motion.div>
          </div>
        </section>

        {/* Stats Strip */}
        <StatsSection />

        {/* Reels Showcase Slider (Filters + Lightbox) */}
        <ReelsCarousel />

        {/* YouTube Long-Form Production Grid (Lazy Embedded Players) */}
        <YouTubeGrid />

        {/* Capabilities Services Bento Block */}
        <Services />

        {/* Tools scrolling ticker strip */}
        <ToolsMarquee />

        {/* Spotlight Pin-and-Reveal Case Study */}
        <CaseStudy />

        {/* Client Testimonials slider */}
        <Testimonials />

        {/* Bio Career Narrative Narrative section */}
        <About />

        {/* Direct Contact Form & WhatsApp Block */}
        <ContactForm />

        {/* FOOTER */}
        <footer className="bg-[#070709] border-t border-border-divider/50 py-16 relative z-10">
          <div className="max-w-7xl mx-auto px-6">
            <div className="grid grid-cols-1 md:grid-cols-12 gap-8 items-center border-b border-border-divider/30 pb-12">
              
              {/* Brand Wordmark */}
              <div className="md:col-span-4 flex flex-col items-start gap-2">
                <span className="font-display font-extrabold text-lg tracking-tighter text-txt-primary">
                  STUDIO<span className="text-gold">MOTION</span>
                </span>
                <p className="text-xs text-txt-secondary font-light max-w-xs leading-relaxed mt-2">
                  Premium motion graphics design and generative artificial intelligence video pipelines.
                </p>
              </div>

              {/* Navigation short cuts */}
              <div className="md:col-span-5 flex flex-wrap gap-x-6 gap-y-2 justify-start md:justify-center">
                {["home", "reels", "youtube", "services", "about", "contact"].map((sec) => (
                  <button
                    key={sec}
                    onClick={() => scrollToSection(`#${sec}`)}
                    className="font-display text-xs font-bold text-txt-secondary hover:text-gold uppercase tracking-wider transition-colors cursor-pointer"
                  >
                    {sec}
                  </button>
                ))}
              </div>

              {/* Social Channels & Contact */}
              <div className="md:col-span-3 flex flex-col items-start md:items-end gap-3">
                <div className="flex items-center gap-3">
                  <a
                    href="https://www.youtube.com/@edutech_aman"
                    target="_blank"
                    rel="noreferrer"
                    className="w-10 h-10 rounded-full bg-surface-card border border-border-divider hover:text-gold hover:border-gold/50 flex items-center justify-center text-txt-secondary transition-colors"
                    aria-label="YouTube Channel"
                  >
                    <Youtube size={16} />
                  </a>
                  <a
                    href="https://www.instagram.com/edutech_aman/"
                    target="_blank"
                    rel="noreferrer"
                    className="w-10 h-10 rounded-full bg-surface-card border border-border-divider hover:text-gold hover:border-gold/50 flex items-center justify-center text-txt-secondary transition-colors"
                    aria-label="Instagram Profile"
                  >
                    <Instagram size={16} />
                  </a>
                  <a
                    href="https://www.linkedin.com/in/edutech-aman/"
                    target="_blank"
                    rel="noreferrer"
                    className="w-10 h-10 rounded-full bg-surface-card border border-border-divider hover:text-gold hover:border-gold/50 flex items-center justify-center text-txt-secondary transition-colors"
                    aria-label="LinkedIn Profile"
                  >
                    <Linkedin size={16} />
                  </a>
                  <a
                    href="https://wa.me/918337858923"
                    target="_blank"
                    rel="noreferrer"
                    className="w-10 h-10 rounded-full bg-surface-card border border-border-divider hover:text-[#25d366] hover:border-[#25d366]/50 flex items-center justify-center text-txt-secondary transition-colors"
                    aria-label="WhatsApp Contact"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="16"
                      height="16"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      strokeWidth="2"
                      strokeLinecap="round"
                      strokeLinejoin="round"
                    >
                      <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                    </svg>
                  </a>
                </div>
                <a
                  href="https://wa.me/918337858923"
                  target="_blank"
                  rel="noreferrer"
                  className="font-mono text-[11px] text-txt-secondary hover:text-gold transition-colors flex items-center gap-1.5"
                >
                  <span className="w-1.5 h-1.5 rounded-full bg-[#25d366]" />
                  +91 8337858923 (WhatsApp)
                </a>
              </div>
            </div>

            {/* Legal bounds & scroll up button */}
            <div className="flex flex-col sm:flex-row items-center justify-between gap-6 mt-8">
              <span className="font-mono text-[10px] text-txt-secondary text-center sm:text-left select-none">
                © {new Date().getFullYear()} STUDIOMOTION. All Rights Reserved. Designed for Cinema & Speed.
              </span>

              {/* Scroll up pointer */}
              <AnimatePresence>
                {showScrollTop && (
                  <motion.button
                    initial={{ opacity: 0, scale: 0.8 }}
                    animate={{ opacity: 1, scale: 1 }}
                    exit={{ opacity: 0, scale: 0.8 }}
                    onClick={scrollToTop}
                    className="p-3.5 rounded-full bg-gold hover:bg-gold-hover text-bg-base cursor-pointer shadow-lg hover:shadow-gold/15 transition-all"
                    aria-label="Scroll back to top of page"
                  >
                    <ChevronUp size={16} />
                  </motion.button>
                )}
              </AnimatePresence>
            </div>
          </div>
        </footer>

      </div>
    </>
  );
}
