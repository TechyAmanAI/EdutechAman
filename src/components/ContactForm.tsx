import { useState } from "react";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import * as z from "zod";
import { motion, AnimatePresence } from "motion/react";
import { Send, MessageSquare, CheckCircle, AlertTriangle, Loader2 } from "lucide-react";

// Form validation schema with Zod
const contactSchema = z.object({
  name: z.string().min(2, { message: "Name must be at least 2 characters." }),
  email: z.string().email({ message: "Please provide a valid email address." }),
  projectType: z.string().min(1, { message: "Please select a project type." }),
  budget: z.string().optional(),
  message: z.string().min(10, { message: "Message must be at least 10 characters." }),
  honeypot: z.string().optional(), // Anti-spam hidden field
});

type FormValues = z.infer<typeof contactSchema>;

export default function ContactForm() {
  const [formStatus, setFormStatus] = useState<{
    status: "idle" | "loading" | "success" | "error";
    message?: string;
  }>({ status: "idle" });

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<FormValues>({
    resolver: zodResolver(contactSchema),
    defaultValues: {
      name: "",
      email: "",
      projectType: "",
      budget: "",
      message: "",
      honeypot: "",
    },
  });

  const onSubmit = async (data: FormValues) => {
    // Check honeypot for spam bot protection
    if (data.honeypot) {
      setFormStatus({
        status: "success",
        message: "Your message has been sent successfully! (Spam catch)",
      });
      return;
    }

    setFormStatus({ status: "loading" });

    try {
      const response = await fetch("/api/contact", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
      });

      const result = await response.json();

      if (response.ok) {
        setFormStatus({
          status: "success",
          message: result.message || "Thank you! I will get in touch with you shortly.",
        });
        reset();
      } else {
        setFormStatus({
          status: "error",
          message: result.error || "Something went wrong while delivering your message.",
        });
      }
    } catch (err: any) {
      console.error("Submission error:", err);
      setFormStatus({
        status: "error",
        message: "Failed to connect to the server. Please try again later.",
      });
    }
  };

  // Environment configurations or robust fallbacks
  const whatsappNumber = "918337858923";
  const whatsappMessage = encodeURIComponent("Hi, I'd like to discuss a motion graphics / AI video project.");

  return (
    <section id="contact" className="py-24 bg-bg-base border-t border-border-divider/30 relative z-10">
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Section Header */}
        <div className="flex flex-col items-center justify-center text-center mb-16">
          <span className="font-display font-medium text-[10px] uppercase tracking-widest text-gold mb-3 block">
            COLLABORATION HUB
          </span>
          <h2 className="font-display font-extrabold text-3xl md:text-5xl lg:text-6xl tracking-tight text-txt-primary">
            Start a <span className="text-gold">Project</span>
          </h2>
          <div className="w-16 h-[3px] bg-gold mt-4 rounded-full" />
        </div>

        {/* Centered Contact Form layout */}
        <div className="max-w-3xl mx-auto" id="contact-grids">
          
          {/* Contact Form Submission */}
          <div className="bg-surface-card border border-border-divider/50 rounded-2xl p-6 md:p-10 shadow-2xl relative overflow-hidden">
            <div className="absolute top-0 left-0 w-[4px] h-full bg-gold" />
            
            <h3 className="font-display font-bold text-lg md:text-xl text-txt-primary flex items-center gap-2 mb-6">
              <MessageSquare size={18} className="text-gold" />
              Direct Message
            </h3>

            <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
              {/* Anti-spam hidden field */}
              <input
                type="text"
                {...register("honeypot")}
                className="hidden"
                autoComplete="off"
              />

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {/* Name */}
                <div>
                  <label htmlFor="name" className="block text-[11px] uppercase tracking-widest text-txt-secondary font-bold mb-2">
                    Your Name
                  </label>
                  <input
                    id="name"
                    type="text"
                    {...register("name")}
                    placeholder="John Doe"
                    className="w-full px-4 py-3 rounded-xl bg-bg-base border border-border-divider/50 text-txt-primary text-sm focus:border-gold focus:outline-none transition-colors"
                  />
                  {errors.name && (
                    <span className="text-xs text-red-400 mt-1 block font-light">
                      {errors.name.message}
                    </span>
                  )}
                </div>

                {/* Email */}
                <div>
                  <label htmlFor="email" className="block text-[11px] uppercase tracking-widest text-txt-secondary font-bold mb-2">
                    Email Address
                  </label>
                  <input
                    id="email"
                    type="email"
                    {...register("email")}
                    placeholder="john@example.com"
                    className="w-full px-4 py-3 rounded-xl bg-bg-base border border-border-divider/50 text-txt-primary text-sm focus:border-gold focus:outline-none transition-colors"
                  />
                  {errors.email && (
                    <span className="text-xs text-red-400 mt-1 block font-light">
                      {errors.email.message}
                    </span>
                  )}
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {/* Project Type */}
                <div>
                  <label htmlFor="projectType" className="block text-[11px] uppercase tracking-widest text-txt-secondary font-bold mb-2">
                    Project Type
                  </label>
                  <select
                    id="projectType"
                    {...register("projectType")}
                    className="w-full px-4 py-3 rounded-xl bg-bg-base border border-border-divider/50 text-txt-primary text-sm focus:border-gold focus:outline-none transition-colors appearance-none"
                  >
                    <option value="">Select Category...</option>
                    <option value="motion">Motion Graphics Edit</option>
                    <option value="ai-video">Generative AI Video</option>
                    <option value="islamic">Islamic Reflections Reel</option>
                    <option value="three-d">3D/Unreal Engine Animation</option>
                    <option value="doc">Documentary / Long-Form</option>
                    <option value="commercial">TV Commercial / Promo</option>
                  </select>
                  {errors.projectType && (
                    <span className="text-xs text-red-400 mt-1 block font-light">
                      {errors.projectType.message}
                    </span>
                  )}
                </div>

                {/* Budget Range (Optional) */}
                <div>
                  <label htmlFor="budget" className="block text-[11px] uppercase tracking-widest text-txt-secondary font-bold mb-2">
                    Budget Range
                  </label>
                  <select
                    id="budget"
                    {...register("budget")}
                    className="w-full px-4 py-3 rounded-xl bg-bg-base border border-border-divider/50 text-txt-primary text-sm focus:border-gold focus:outline-none transition-colors appearance-none"
                  >
                    <option value="">Choose Range...</option>
                    <option value="under-1k">Under $1,000</option>
                    <option value="1k-3k">$1,000 - $3,000</option>
                    <option value="3k-5k">$3,000 - $5,000</option>
                    <option value="5k-10k">$5,000 - $10,000</option>
                    <option value="over-10k">$10,000+</option>
                  </select>
                </div>
              </div>

              {/* Message */}
              <div>
                <label htmlFor="message" className="block text-[11px] uppercase tracking-widest text-txt-secondary font-bold mb-2">
                  Project Brief
                </label>
                <textarea
                  id="message"
                  rows={5}
                  {...register("message")}
                  placeholder="Tell me about your target audience, core timeline, creative aesthetic ideas, etc..."
                  className="w-full px-4 py-3 rounded-xl bg-bg-base border border-border-divider/50 text-txt-primary text-sm focus:border-gold focus:outline-none transition-colors resize-none"
                />
                {errors.message && (
                  <span className="text-xs text-red-400 mt-1 block font-light">
                    {errors.message.message}
                  </span>
                )}
              </div>

              {/* Status Message display */}
              <AnimatePresence mode="wait">
                {formStatus.status === "success" && (
                  <motion.div
                    initial={{ opacity: 0, y: 10 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0, y: 10 }}
                    className="p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 flex items-start gap-3"
                  >
                    <CheckCircle className="shrink-0 mt-0.5" size={16} />
                    <span className="text-xs">{formStatus.message}</span>
                  </motion.div>
                )}

                {formStatus.status === "error" && (
                  <motion.div
                    initial={{ opacity: 0, y: 10 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0, y: 10 }}
                    className="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 flex items-start gap-3"
                  >
                    <AlertTriangle className="shrink-0 mt-0.5" size={16} />
                    <span className="text-xs">{formStatus.message}</span>
                  </motion.div>
                )}
              </AnimatePresence>

              {/* Submit Button */}
              <button
                type="submit"
                disabled={formStatus.status === "loading"}
                className="w-full py-4 rounded-xl bg-gold hover:bg-gold-hover text-bg-base font-display font-extrabold text-xs uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-50 cursor-pointer"
              >
                {formStatus.status === "loading" ? (
                  <>
                    <Loader2 size={14} className="animate-spin" />
                    <span>Processing Message...</span>
                  </>
                ) : (
                  <>
                    <Send size={14} />
                    <span>Send Message</span>
                  </>
                )}
              </button>
            </form>
          </div>

        </div>
      </div>

      {/* Floating pulsing WhatsApp trigger */}
      <a
        href={`https://wa.me/${whatsappNumber}?text=${whatsappMessage}`}
        target="_blank"
        rel="noopener noreferrer"
        className="fixed bottom-6 right-6 z-50 p-4 rounded-full bg-[#25d366] text-white hover:bg-[#128c7e] transition-all duration-300 shadow-xl hover:scale-105 active:scale-95 group flex items-center gap-2 cursor-pointer"
        aria-label="Contact on WhatsApp"
      >
        {/* Pulsing ring animation */}
        <span className="absolute inset-0 rounded-full border-4 border-[#25d366]/40 animate-ping pointer-events-none group-hover:animate-none" />
        <span className="font-display font-bold text-[10px] uppercase tracking-wider max-w-0 overflow-hidden group-hover:max-w-[160px] transition-all duration-500 ease-in-out whitespace-nowrap">
          +91 8337858923
        </span>
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="20"
          height="20"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
          className="lucide lucide-whatsapp"
        >
          <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </svg>
      </a>
    </section>
  );
}
