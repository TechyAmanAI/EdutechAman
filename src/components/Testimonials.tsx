import { useState, useEffect } from "react";
import { motion, AnimatePresence } from "motion/react";
import { Quote, ChevronLeft, ChevronRight, MessageSquareCode } from "lucide-react";
import { TESTIMONIALS_DATA } from "../data";

export default function Testimonials() {
  const [currentIndex, setCurrentIndex] = useState(0);

  // Auto-rotate testimonials
  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentIndex((prev) => (prev + 1) % TESTIMONIALS_DATA.length);
    }, 8000);
    return () => clearInterval(timer);
  }, []);

  const handlePrev = () => {
    setCurrentIndex((prev) => (prev - 1 + TESTIMONIALS_DATA.length) % TESTIMONIALS_DATA.length);
  };

  const handleNext = () => {
    setCurrentIndex((prev) => (prev + 1) % TESTIMONIALS_DATA.length);
  };

  const currentTestimonial = TESTIMONIALS_DATA[currentIndex];

  return (
    <section id="testimonials" className="py-24 bg-[#111115] border-t border-border-divider/30 relative z-10 overflow-hidden">
      <div className="max-w-4xl mx-auto px-6 relative">
        
        {/* Floating Quote visual marker */}
        <div className="absolute top-0 left-1/2 -translate-x-1/2 opacity-5 text-gold pointer-events-none -z-10 select-none">
          <Quote size={200} fill="currentColor" />
        </div>

        {/* Section Header */}
        <div className="flex flex-col items-center justify-center text-center mb-12">
          <div className="flex items-center gap-2 mb-3">
            <MessageSquareCode size={14} className="text-gold" />
            <span className="font-display font-medium text-[10px] uppercase tracking-widest text-gold">
              TESTIMONIALS
            </span>
          </div>
          <h2 className="font-display font-extrabold text-2xl md:text-4xl text-txt-primary">
            Client <span className="text-gold">Endorsements</span>
          </h2>
          <div className="w-12 h-[2px] bg-gold mt-4 rounded-full" />
        </div>

        {/* Active Slide container with fade transition */}
        <div className="min-h-[220px] relative flex flex-col items-center justify-center text-center">
          <AnimatePresence mode="wait">
            <motion.div
              key={currentTestimonial.id}
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -10 }}
              transition={{ duration: 0.4 }}
              className="space-y-6"
            >
              <p className="font-sans font-normal text-sm md:text-base lg:text-lg text-txt-secondary leading-relaxed italic max-w-2xl mx-auto">
                "{currentTestimonial.quote}"
              </p>

              {/* Profile details */}
              <div className="flex flex-col items-center gap-3 mt-8">
                <img
                  src={currentTestimonial.avatar}
                  alt={currentTestimonial.author}
                  referrerPolicy="no-referrer"
                  className="w-12 h-12 rounded-full object-cover border border-gold/30 shadow-lg"
                />
                <div>
                  <h4 className="font-display font-bold text-xs uppercase tracking-wider text-txt-primary">
                    {currentTestimonial.author}
                  </h4>
                  <p className="text-[10px] text-gold uppercase tracking-widest mt-1">
                    {currentTestimonial.role} {currentTestimonial.company && `· ${currentTestimonial.company}`}
                  </p>
                </div>
              </div>
            </motion.div>
          </AnimatePresence>
        </div>

        {/* Navigation buttons */}
        <div className="flex justify-center items-center gap-4 mt-12">
          <button
            onClick={handlePrev}
            className="p-3 rounded-full bg-surface-card border border-border-divider/50 hover:text-gold hover:border-gold/50 transition-all text-txt-secondary cursor-pointer focus:outline-none"
            aria-label="Previous Testimonial"
          >
            <ChevronLeft size={16} />
          </button>

          {/* Dots Indicator */}
          <div className="flex gap-2">
            {TESTIMONIALS_DATA.map((item, idx) => (
              <button
                key={item.id}
                onClick={() => setCurrentIndex(idx)}
                className={`w-1.5 h-1.5 rounded-full transition-all ${
                  currentIndex === idx ? "bg-gold w-4" : "bg-border-divider hover:bg-txt-secondary"
                }`}
                aria-label={`Go to slide ${idx + 1}`}
              />
            ))}
          </div>

          <button
            onClick={handleNext}
            className="p-3 rounded-full bg-surface-card border border-border-divider/50 hover:text-gold hover:border-gold/50 transition-all text-txt-secondary cursor-pointer focus:outline-none"
            aria-label="Next Testimonial"
          >
            <ChevronRight size={16} />
          </button>
        </div>

      </div>
    </section>
  );
}
