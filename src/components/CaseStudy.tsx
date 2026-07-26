import { useEffect, useRef, useState } from "react";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { Eye, ShieldCheck, Cpu, Play } from "lucide-react";

gsap.registerPlugin(ScrollTrigger);

export default function CaseStudy() {
  const containerRef = useRef<HTMLDivElement>(null);
  const triggerRef = useRef<HTMLDivElement>(null);
  const [activeTab, setActiveTab] = useState<"brief" | "approach" | "result">("brief");

  useEffect(() => {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (prefersReducedMotion) return;

    const ctx = gsap.context(() => {
      // Create scroll pinning & reveal effect on case-study container
      gsap.fromTo(
        "#case-study-hero",
        { scale: 0.92, opacity: 0.8 },
        {
          scale: 1,
          opacity: 1,
          scrollTrigger: {
            trigger: "#case-study-hero",
            start: "top bottom-=100",
            end: "top center",
            scrub: 1,
          },
        }
      );

      // Stagger animate tabs list
      gsap.from(".case-tab-btn", {
        x: -20,
        opacity: 0,
        stagger: 0.1,
        scrollTrigger: {
          trigger: "#case-study-hero",
          start: "top 80%",
        }
      });
    }, containerRef);

    return () => ctx.revert();
  }, []);

  const tabContent = {
    brief: {
      title: "Rasna Ad Commercial with Motion Graphics",
      subtitle: "The Challenge & Campaign Goals",
      bullets: [
        "Create and design high-end, visually appealing motion graphics and dynamic animations for the Rasna commercial.",
        "Deliver the complete commercial production strictly within a 10-day delivery window.",
        "Craft vibrant liquid graphics, energetic typography, and brand-focused visual effects to maximize audience recall."
      ]
    },
    approach: {
      title: "High-End Motion Graphics Pipeline",
      subtitle: "Animation & Visual Production",
      bullets: [
        "Designed custom vector animations, fruit morphs, and fluid splash motion graphics in After Effects.",
        "Incorporated high-impact kinetic typography, 3D element tracking, and vibrant color grading.",
        "Streamlined render workflows and audio sync to ensure rapid turnaround without compromising quality."
      ]
    },
    result: {
      title: "10-Day Delivery & Campaign Success",
      subtitle: "Outcomes & Broadcast Quality",
      bullets: [
        "Successfully delivered all high-end motion graphics and final master edit within the 10-day window.",
        "Achieved nationwide broadcast quality for television advertising and multi-channel digital campaigns.",
        "Elevated viewer engagement with vibrant, polished visual storytelling and memorable branding."
      ]
    }
  };

  return (
    <section
      ref={containerRef}
      id="case-study"
      className="py-24 bg-[#111115] border-t border-border-divider/30 relative z-10 overflow-hidden"
    >
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Section Title */}
        <div className="flex flex-col mb-16">
          <span className="font-display font-medium text-[10px] uppercase tracking-widest text-gold mb-3">
            SPOTLIGHT CASE STUDY
          </span>
          <h2 className="font-display font-extrabold text-3xl md:text-5xl lg:text-6xl tracking-tight text-txt-primary">
            Featured <span className="text-gold">Production</span>
          </h2>
          <div className="w-16 h-[3px] bg-gold mt-4 rounded-full" />
        </div>

        {/* Pin and Reveal Layout */}
        <div ref={triggerRef} className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start relative">
          
          {/* Left Block - Interactive Sticky Controls */}
          <div className="lg:col-span-5 space-y-8 lg:sticky lg:top-32" id="case-study-left">
            <div className="flex flex-col gap-3">
              {[
                { id: "brief", label: "01 . The Brief", icon: Eye },
                { id: "approach", label: "02 . The Approach", icon: Cpu },
                { id: "result", label: "03 . The Result", icon: ShieldCheck },
              ].map((tab) => {
                const Icon = tab.icon;
                const isSelected = activeTab === tab.id;
                return (
                  <button
                    key={tab.id}
                    onClick={() => setActiveTab(tab.id as any)}
                    className={`case-tab-btn flex items-center justify-between px-6 py-4 rounded-xl border font-display font-bold text-xs uppercase tracking-widest text-left transition-all duration-300 cursor-pointer ${
                      isSelected
                        ? "bg-gold border-gold text-bg-base shadow-lg shadow-gold/15"
                        : "bg-surface-card border-border-divider/50 text-txt-secondary hover:text-txt-primary hover:border-gold/30"
                    }`}
                  >
                    <span className="flex items-center gap-3">
                      <Icon size={14} />
                      {tab.label}
                    </span>
                    {isSelected && <span className="text-[10px] bg-bg-base/20 px-2 py-0.5 rounded">Active</span>}
                  </button>
                );
              })}
            </div>

            {/* Dynamic tab text details */}
            <div className="p-6 rounded-2xl bg-surface-card border border-border-divider/40 relative">
              <div className="absolute top-0 right-0 p-3 text-[9px] font-mono font-bold tracking-widest text-gold/30 uppercase">
                DETAILS
              </div>
              
              <h3 className="font-display font-extrabold text-lg md:text-xl text-txt-primary">
                {tabContent[activeTab].title}
              </h3>
              <p className="font-mono text-[10px] text-gold uppercase tracking-wider mt-1">
                {tabContent[activeTab].subtitle}
              </p>

              <ul className="mt-6 space-y-3">
                {tabContent[activeTab].bullets.map((bullet, idx) => (
                  <li key={idx} className="flex gap-3 text-xs md:text-sm text-txt-secondary font-light leading-relaxed">
                    <span className="text-gold mt-1 shrink-0">▪</span>
                    <span>{bullet}</span>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          {/* Right Block - Massive spotlight video mock */}
          <div className="lg:col-span-7" id="case-study-hero">
            <div className="relative aspect-video w-full rounded-2xl overflow-hidden border border-border-divider shadow-2xl group bg-black">
              
              {/* YouTube Video Frame */}
              <iframe
                src="https://www.youtube.com/embed/RJF05jF31Yk?autoplay=1&mute=1&loop=1&playlist=RJF05jF31Yk&controls=1&rel=0&modestbranding=1"
                title="Rasna Commercial Ad Spot with Motion Graphics"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowFullScreen
                className="w-full h-full object-cover border-0"
              />

              {/* Glowing overlay filter */}
              <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60 pointer-events-none" />
              
              {/* Media Player Controls micro UI */}
              <div className="absolute bottom-6 left-6 right-6 flex items-center justify-between z-10 pointer-events-none">
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-gold/90 text-bg-base flex items-center justify-center shadow-lg">
                    <Play size={14} fill="currentColor" className="ml-0.5" />
                  </div>
                  <div>
                    <div className="text-[10px] font-mono tracking-widest text-gold font-bold uppercase">RASNA COMMERCIAL AD</div>
                    <div className="text-xs font-bold text-txt-primary">Rasna Motion Graphics Campaign</div>
                  </div>
                </div>
                <span className="font-mono text-[9px] px-2 py-0.5 rounded bg-bg-base/75 border border-border-divider text-txt-secondary uppercase">
                  10-DAY DELIVERABLE
                </span>
              </div>

              {/* Cinematic corner bounds decoration */}
              <div className="absolute top-4 left-4 w-4 h-4 border-t-2 border-l-2 border-gold/40" />
              <div className="absolute top-4 right-4 w-4 h-4 border-t-2 border-r-2 border-gold/40" />
              <div className="absolute bottom-4 left-4 w-4 h-4 border-b-2 border-l-2 border-gold/40" />
              <div className="absolute bottom-4 right-4 w-4 h-4 border-b-2 border-r-2 border-gold/40" />
            </div>
          </div>

        </div>

      </div>
    </section>
  );
}
