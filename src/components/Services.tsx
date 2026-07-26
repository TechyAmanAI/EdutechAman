import React, { useState } from "react";
import { motion } from "motion/react";
import {
  Monitor,
  Sparkles,
  Zap,
  Box,
  Tv,
  Film,
  Cpu,
  ArrowUpRight,
  CheckCircle2,
  Sparkle
} from "lucide-react";
import { SERVICES_DATA } from "../data";
import { ServiceItem } from "../types";

// Dynamic Lucide icon helper
const getIcon = (iconName: string, isAI?: boolean) => {
  const props = {
    size: 20,
    className: isAI ? "text-violet-ai" : "text-gold",
  };
  switch (iconName) {
    case "Monitor":
      return <Monitor {...props} />;
    case "Sparkles":
      return <Sparkles {...props} />;
    case "Zap":
      return <Zap {...props} />;
    case "Box":
      return <Box {...props} />;
    case "Tv":
      return <Tv {...props} />;
    case "Film":
      return <Film {...props} />;
    default:
      return <Zap {...props} />;
  }
};

export default function Services() {
  const [hoveredCardId, setHoveredCardId] = useState<string | null>(null);

  return (
    <section id="services" className="py-24 bg-[#0a0a0f] border-t border-border-divider/30 relative z-10 overflow-hidden">
      {/* Ambient background light gradients */}
      <div className="absolute top-1/3 left-1/2 -translate-x-1/2 w-[800px] h-[350px] bg-gradient-to-r from-gold/10 via-violet-ai/15 to-cyan-500/10 blur-[130px] pointer-events-none rounded-full" />

      <div className="max-w-7xl mx-auto px-6 relative z-10">
        
        {/* Section Header */}
        <div className="flex flex-col items-center justify-center text-center mb-16">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/10 border border-gold/20 text-gold font-mono text-[10px] tracking-widest uppercase mb-4">
            <Cpu size={12} className="text-gold" />
            CORE CAPABILITIES
          </div>
          
          <h2 className="font-display font-extrabold text-3xl md:text-5xl lg:text-6xl tracking-tight text-txt-primary max-w-3xl">
            SaaS Motion, <span className="text-gold">UI Animation</span> & <span className="text-violet-ai">Higgsfield.AI</span>
          </h2>
          
          <p className="text-xs md:text-sm text-txt-secondary max-w-2xl mt-4 leading-relaxed font-light">
            Professional video production pipelines — combining high-fidelity SaaS product motion, micro-interactions, custom Higgsfield.AI generative workflows, and broadcast ad creation.
          </p>

          <div className="w-20 h-[3px] bg-gradient-to-r from-gold via-violet-ai to-gold mt-6 rounded-full" />
        </div>

        {/* Animated Gradient Cards Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" id="services-grid-container">
          {SERVICES_DATA.map((service, index) => (
            <ServiceCard
              key={service.id}
              service={service}
              index={index}
              isHovered={hoveredCardId === service.id}
              onHoverChange={(id) => setHoveredCardId(id)}
            />
          ))}
        </div>

        {/* Highlight Banner for SaaS & Higgsfield.AI */}
        <div className="mt-16 p-6 md:p-8 rounded-2xl bg-gradient-to-r from-[#14141f] via-[#1a1628] to-[#14141f] border border-gold/30 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden shadow-2xl">
          <div className="absolute top-0 right-0 w-64 h-64 bg-violet-ai/10 blur-3xl pointer-events-none" />
          
          <div className="flex items-center gap-4">
            <div className="w-12 h-12 rounded-xl bg-gold/10 border border-gold/30 flex items-center justify-center text-gold shrink-0">
              <Sparkle size={24} className="animate-spin-slow" />
            </div>
            <div>
              <div className="flex items-center gap-2 mb-1">
                <span className="font-mono text-[9px] font-bold uppercase tracking-widest text-gold px-2 py-0.5 rounded bg-gold/10 border border-gold/20">
                  FEATURED SKILLSETS
                </span>
                <span className="font-mono text-[9px] font-bold uppercase tracking-widest text-violet-ai px-2 py-0.5 rounded bg-violet-ai/10 border border-violet-ai/20">
                  HIGGSFIELD.AI CERTIFIED
                </span>
              </div>
              <h3 className="font-display font-extrabold text-base md:text-lg text-txt-primary">
                Looking for High-Converting SaaS Walkthroughs or AI Concept Reels?
              </h3>
              <p className="text-xs text-txt-secondary mt-0.5 font-light">
                Delivering Figma UI vector animations, Lottie & Rive app exports, and Higgsfield.AI generative video pipelines.
              </p>
            </div>
          </div>

          <a
            href="https://wa.me/918337858923?text=Hi%2C%20I'd%20like%20to%20discuss%20a%20SaaS%20UI%20animation%20or%20Higgsfield.AI%20video%20project."
            target="_blank"
            rel="noreferrer"
            className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-gold to-yellow-500 text-bg-base font-display font-bold text-xs uppercase tracking-wider hover:brightness-110 transition-all flex items-center gap-2 shrink-0 shadow-lg shadow-gold/20"
          >
            Inquire for SaaS / AI Project
            <ArrowUpRight size={15} />
          </a>
        </div>

      </div>
    </section>
  );
}

// Professional Animated Gradient Card Component
function ServiceCard({
  service,
  index,
  isHovered,
  onHoverChange,
}: {
  key?: string;
  service: ServiceItem;
  index: number;
  isHovered: boolean;
  onHoverChange: (id: string | null) => void;
}) {
  return (
    <motion.div
      initial={{ opacity: 0, y: 20 }}
      whileInView={{ opacity: 1, y: 0 }}
      viewport={{ once: true }}
      transition={{ delay: index * 0.08, duration: 0.4 }}
      onMouseEnter={() => onHoverChange(service.id)}
      onMouseLeave={() => onHoverChange(null)}
      className="relative rounded-2xl p-[1.5px] transition-all duration-300 group h-full flex flex-col"
      style={{
        background: isHovered
          ? service.isAI
            ? "linear-gradient(135deg, rgba(168, 85, 247, 0.9), rgba(236, 72, 153, 0.7), rgba(234, 179, 8, 0.8))"
            : "linear-gradient(135deg, rgba(234, 179, 8, 0.9), rgba(245, 158, 11, 0.7), rgba(168, 85, 247, 0.7))"
          : "linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03))",
      }}
    >
      {/* Outer ambient glow on hover */}
      <div
        className={`absolute -inset-1 rounded-2xl blur-md transition-opacity duration-300 pointer-events-none ${
          isHovered ? "opacity-30" : "opacity-0"
        } ${service.isAI ? "bg-violet-ai" : "bg-gold"}`}
      />

      {/* Card Inner Content Container */}
      <div className="relative rounded-[15px] bg-[#12121a] hover:bg-[#141420] transition-colors duration-300 p-6 overflow-hidden flex flex-col justify-between h-full shadow-xl flex-1">
        
        {/* Shifting Top Accent Line */}
        <div
          className={`absolute top-0 left-0 w-full h-[2.5px] transition-all duration-300 ${
            service.isAI
              ? "bg-gradient-to-r from-violet-ai via-fuchsia-400 to-violet-ai opacity-80"
              : "bg-gradient-to-r from-gold via-yellow-300 to-gold opacity-80"
          }`}
        />

        {/* Subtle Radial Glow inside card */}
        <div
          className={`absolute -top-12 -right-12 w-36 h-36 rounded-full blur-2xl pointer-events-none transition-opacity duration-300 ${
            isHovered ? "opacity-25" : "opacity-5"
          } ${service.isAI ? "bg-violet-ai" : "bg-gold"}`}
        />

        <div>
          {/* Top Row: Icon + Badges */}
          <div className="flex items-center justify-between gap-3 mb-4">
            <div
              className={`w-10 h-10 rounded-xl flex items-center justify-center border transition-all duration-300 ${
                service.isAI
                  ? "bg-violet-ai/15 border-violet-ai/30 text-violet-ai"
                  : "bg-gold/15 border-gold/30 text-gold"
              } ${isHovered ? "scale-105 shadow-md" : ""}`}
            >
              {getIcon(service.iconName, service.isAI)}
            </div>

            <div className="flex items-center gap-2">
              {service.isSignatureSkill && (
                <span className="font-mono text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded bg-gold/15 text-gold border border-gold/30">
                  SIGNATURE
                </span>
              )}
              {service.isAI && (
                <span className="font-mono text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded bg-violet-ai/15 text-violet-ai border border-violet-ai/30">
                  HIGGSFIELD.AI
                </span>
              )}
              <span className="font-mono text-[10px] font-bold text-txt-secondary bg-bg-base px-2 py-0.5 rounded border border-border-divider/50">
                {service.masteryLevel}%
              </span>
            </div>
          </div>

          {/* Title */}
          <h3 className="font-display font-extrabold text-lg text-txt-primary group-hover:text-gold transition-colors duration-200">
            {service.title}
          </h3>

          {/* Description */}
          <p className="text-xs text-txt-secondary font-light leading-relaxed mt-2 mb-4">
            {service.description}
          </p>

          {/* Software & Tools Stack */}
          <div className="mb-4">
            <span className="font-mono text-[9px] uppercase tracking-wider text-gold font-bold block mb-1.5">
              TOOLS & SOFTWARE
            </span>
            <div className="flex flex-wrap gap-1.5">
              {service.tools.map((tool) => (
                <span
                  key={tool}
                  className="px-2 py-0.5 rounded bg-bg-base border border-border-divider/60 text-[10px] font-mono text-txt-primary"
                >
                  {tool}
                </span>
              ))}
            </div>
          </div>

          {/* Deliverables / Tags */}
          <div className="mb-4">
            <span className="font-mono text-[9px] uppercase tracking-wider text-violet-ai font-bold block mb-1.5">
              KEY DELIVERABLES
            </span>
            <div className="flex flex-wrap gap-1.5">
              {service.tags.map((tag) => (
                <span
                  key={tag}
                  className="px-2 py-0.5 rounded bg-violet-ai/10 border border-violet-ai/20 text-[9.5px] font-mono text-violet-ai"
                >
                  #{tag}
                </span>
              ))}
            </div>
          </div>
        </div>

        {/* Card Footer Inquiry Button */}
        <div className="pt-4 border-t border-border-divider/30 flex items-center justify-between mt-2">
          <span className="flex items-center gap-1 text-[11px] font-mono text-txt-secondary">
            <CheckCircle2 size={12} className="text-emerald-400" />
            Ready to deploy
          </span>

          <a
            href={`https://wa.me/918337858923?text=${encodeURIComponent(
              `Hi, I'd like to inquire about your ${service.title} services.`
            )}`}
            target="_blank"
            rel="noreferrer"
            className="px-3.5 py-1.5 rounded-lg bg-surface-card border border-border-divider/80 group-hover:border-gold group-hover:bg-gold group-hover:text-bg-base transition-all duration-300 text-xs font-mono font-bold flex items-center gap-1.5 text-txt-primary shadow-sm"
          >
            <span>Inquire</span>
            <ArrowUpRight size={13} />
          </a>
        </div>

      </div>
    </motion.div>
  );
}
