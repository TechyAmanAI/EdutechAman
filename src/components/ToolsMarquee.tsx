import Marquee from "react-fast-marquee";
import { MARQUEE_TOOLS } from "../data";
import { Hammer } from "lucide-react";

export default function ToolsMarquee() {
  // Map tools to their signature tech accent colors
  const getToolColor = (logo: string) => {
    switch (logo) {
      case "HF":
        return { bg: "bg-[#250d3d]", border: "border-[#d946ef]/40", text: "text-[#e879f9]" };
      case "Fg":
        return { bg: "bg-[#18181f]", border: "border-[#0ea5e9]/40", text: "text-[#38bdf8]" };
      case "Rv":
        return { bg: "bg-[#0f172a]", border: "border-[#f43f5e]/40", text: "text-[#fb7185]" };
      case "Ae":
        return { bg: "bg-[#001e36]", border: "border-[#0073e6]/30", text: "text-[#0073e6]" };
      case "Pr":
        return { bg: "bg-[#1f0a2e]", border: "border-[#e61ce6]/30", text: "text-[#e61ce6]" };
      case "Ps":
        return { bg: "bg-[#001c2b]", border: "border-[#009bf5]/30", text: "text-[#009bf5]" };
      case "Ai":
        return { bg: "bg-[#261300]", border: "border-[#ff7f00]/30", text: "text-[#ff7f00]" };
      case "Bl":
        return { bg: "bg-[#2e1503]", border: "border-[#e87d0d]/30", text: "text-[#e87d0d]" };
      case "Ue5":
        return { bg: "bg-[#1a1a1a]", border: "border-[#ffffff]/20", text: "text-[#ffffff]" };
      case "C4D":
        return { bg: "bg-[#140029]", border: "border-[#5200a3]/30", text: "text-[#8a2be2]" };
      case "Runway":
        return { bg: "bg-[#1f1f1f]", border: "border-[#7b61ff]/40", text: "text-[#7b61ff]" };
      case "Luma":
        return { bg: "bg-[#0f1b14]", border: "border-[#107c41]/30", text: "text-[#2e8b57]" };
      case "MJ":
        return { bg: "bg-[#1d1d2b]", border: "border-[#ffffff]/20", text: "text-[#a0a0a8]" };
      case "HeyGen":
        return { bg: "bg-[#110022]", border: "border-[#7b61ff]/30", text: "text-[#7b61ff]" };
      case "Suno":
        return { bg: "bg-[#262002]", border: "border-[#e8b44c]/30", text: "text-[#e8b44c]" };
      case "Gemini":
        return { bg: "bg-[#0a1128]", border: "border-[#4a90e2]/30", text: "text-[#4a90e2]" };
      default:
        return { bg: "bg-surface-card", border: "border-border-divider", text: "text-gold" };
    }
  };

  return (
    <section id="tools-ticker" className="py-16 bg-[#111115] border-y border-border-divider/30 relative z-10">
      <div className="max-w-7xl mx-auto px-6 mb-8 flex items-center justify-between">
        <div className="flex items-center gap-3">
          <Hammer size={14} className="text-gold" />
          <span className="font-display font-medium text-[10px] uppercase tracking-widest text-gold">
            PRODUCTION TOOLKIT
          </span>
        </div>
        <span className="font-mono text-[9px] uppercase tracking-wider text-txt-secondary border border-border-divider/40 px-2 py-0.5 rounded">
          INDUSTRY STANDARDS
        </span>
      </div>

      <Marquee
        speed={45}
        pauseOnHover={true}
        gradient={true}
        gradientColor="#111115"
        gradientWidth={100}
        className="overflow-hidden"
      >
        <div className="flex gap-4 pr-4">
          {MARQUEE_TOOLS.map((tool, idx) => {
            const styles = getToolColor(tool.logo);
            return (
              <div
                key={`${tool.name}-${idx}`}
                className={`flex items-center gap-3 px-5 py-3 rounded-xl border ${styles.bg} ${styles.border} select-none hover:scale-102 transition-transform duration-300`}
              >
                {/* Visual software block mockup */}
                <span className={`font-mono font-extrabold text-sm md:text-base px-2 py-0.5 rounded bg-black/40 ${styles.text}`}>
                  {tool.logo}
                </span>
                <span className="font-display font-bold text-xs md:text-sm text-txt-primary">
                  {tool.name}
                </span>
              </div>
            );
          })}
        </div>
      </Marquee>
    </section>
  );
}
