import { Sparkles, Award, User, Flame } from "lucide-react";

export default function About() {
  return (
    <section id="about" className="py-24 bg-bg-base border-t border-border-divider/30 relative z-10">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          
          {/* Asymmetric Visual Frame on Left */}
          <div className="lg:col-span-5 relative" id="about-visual-container">
            <div className="relative aspect-[3/4] w-full max-w-sm mx-auto rounded-3xl overflow-hidden border border-border-divider shadow-2xl group bg-surface-card">
              
              {/* Image with saturation and contrast filter for classic duotone aesthetic */}
              <img
                src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=600&auto=format&fit=crop"
                alt="Studio setup of motion editor"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover saturate-50 contrast-125 brightness-75 group-hover:scale-102 transition-transform duration-700"
              />

              {/* Gold rim light overlay effect */}
              <div className="absolute inset-0 bg-gradient-to-tr from-[#0b0b0d] via-transparent to-gold/10 mix-blend-screen pointer-events-none" />
              <div className="absolute inset-0 border border-transparent group-hover:border-gold/20 rounded-3xl transition-colors pointer-events-none" />
              
              {/* Floating micro indicators inside image frame */}
              <div className="absolute bottom-6 left-6 p-4 rounded-xl bg-bg-base/80 backdrop-blur-md border border-border-divider/80 z-10 flex items-center gap-3">
                <div className="w-8 h-8 rounded-full bg-violet-ai/20 flex items-center justify-center text-violet-ai">
                  <Flame size={16} />
                </div>
                <div>
                  <div className="text-[10px] uppercase tracking-widest text-txt-secondary font-display font-medium">SPECIALIZATION</div>
                  <div className="text-xs font-bold text-txt-primary">AI-Enhanced Storytelling</div>
                </div>
              </div>
            </div>

            {/* Glowing background blob */}
            <div className="absolute -inset-10 bg-gradient-to-r from-gold/5 to-violet-ai/5 rounded-full blur-3xl -z-10 pointer-events-none" />
          </div>

          {/* Narrative Content on Right */}
          <div className="lg:col-span-7 flex flex-col justify-center" id="about-content">
            <div className="flex items-center gap-2 mb-4">
              <User size={14} className="text-gold" />
              <span className="font-display font-bold text-[10px] uppercase tracking-widest text-gold">
                CAREER NARRATIVE
              </span>
            </div>

            <h2 className="font-display font-extrabold text-3xl md:text-5xl tracking-tight text-txt-primary leading-tight">
              Pioneering the intersection of <span className="text-gold">Motion</span> & <span className="text-violet-ai">Artificial Intelligence</span>
            </h2>

            <div className="w-16 h-[2px] bg-gradient-to-r from-gold to-violet-ai my-6 rounded-full" />

            <div className="space-y-4 text-sm md:text-base text-txt-secondary font-light leading-relaxed">
              <p>
                I am a professional motion graphics editor and generative AI video producer with over six years of dedicated experience sculpting high-retention corporate narratives, TV commercials, and social content. 
              </p>
              <p>
                Over the last three years, I have actively specialized in **generative AI workflows**, leveraging state-of-the-art tools like Runway Gen-3, Luma Dream Machine, and Midjourney to bypass traditional physical constraints. Rather than viewing AI as an afterthought, I embed it as a foundational creative supercharger to produce high-fidelity cinematic landscapes and custom virtual brand ambassadors.
              </p>
              <p>
                Whether animating intricate gold vector calligraphy overlays for elegant **Islamic Reflections**, compositing seamless VFX in After Effects, or orchestrating hyper-paced social reels that stop the scroll, my focus is delivering bulletproof, high-contrast, professional visual assets.
              </p>
            </div>

            {/* Bento-style micro features */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8">
              <div className="p-4 rounded-xl bg-surface-card border border-border-divider/40 flex gap-3 items-start">
                <Sparkles className="text-violet-ai shrink-0 mt-0.5" size={16} />
                <div>
                  <h4 className="font-display font-bold text-xs uppercase tracking-wide text-txt-primary">
                    AI Generative Focus
                  </h4>
                  <p className="text-xs text-txt-secondary mt-1 font-light">
                    Concept development, virtual avatars, synthesized assets, and photorealistic AI footage.
                  </p>
                </div>
              </div>

              <div className="p-4 rounded-xl bg-surface-card border border-border-divider/40 flex gap-3 items-start">
                <Award className="text-gold shrink-0 mt-0.5" size={16} />
                <div>
                  <h4 className="font-display font-bold text-xs uppercase tracking-wide text-txt-primary">
                    Premium Motion Standard
                  </h4>
                  <p className="text-xs text-txt-secondary mt-1 font-light">
                    Custom keyframing, fluid typography, 3D environmental compositing, and pristine color grading.
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  );
}
