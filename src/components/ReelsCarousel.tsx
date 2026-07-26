import { useState, useEffect, useCallback, useRef } from "react";
import useEmblaCarousel from "embla-carousel-react";
import { motion, AnimatePresence } from "motion/react";
import { Play, X, Sparkles, Film, Compass, Layers, AlertCircle } from "lucide-react";
import { REELS_DATA } from "../data";
import { ReelItem } from "../types";

export default function ReelsCarousel() {
  const [activeFilter, setActiveFilter] = useState<"all" | "motion" | "islamic" | "ai">("all");
  const [filteredReels, setFilteredReels] = useState<ReelItem[]>(REELS_DATA);
  const [selectedVideo, setSelectedVideo] = useState<ReelItem | null>(null);

  // Embla setup
  const [emblaRef, emblaApi] = useEmblaCarousel({
    loop: true,
    align: "center",
    skipSnaps: false,
    dragFree: false,
  });

  // Filter reels and reinitialize carousel
  useEffect(() => {
    let result = REELS_DATA;
    if (activeFilter !== "all") {
      result = REELS_DATA.filter((reel) => reel.category === activeFilter);
    }
    setFilteredReels(result);
  }, [activeFilter]);

  // Re-initialize Embla when filtered items change
  useEffect(() => {
    if (emblaApi) {
      emblaApi.reInit();
    }
  }, [filteredReels, emblaApi]);

  // Hover play triggers
  const VideoSlide = ({ item }: { item: ReelItem }) => {
    const videoRef = useRef<HTMLVideoElement>(null);
    const [isPlaying, setIsPlaying] = useState(false);

    const handleMouseEnter = () => {
      setIsPlaying(true);
      if (videoRef.current) {
        videoRef.current.play().catch(() => {
          // Catch auto-play blocks
        });
      }
    };

    const handleMouseLeave = () => {
      setIsPlaying(false);
      if (videoRef.current) {
        videoRef.current.pause();
        videoRef.current.currentTime = 0;
      }
    };

    return (
      <div
        onMouseEnter={handleMouseEnter}
        onMouseLeave={handleMouseLeave}
        onClick={() => setSelectedVideo(item)}
        className="relative w-full h-[380px] md:h-[450px] rounded-2xl overflow-hidden cursor-pointer border border-border-divider/50 group bg-surface-card transition-all duration-500 shadow-xl"
      >
        {/* Background static poster image */}
        <img
          src={item.thumbnail}
          alt={item.title}
          referrerPolicy="no-referrer"
          className={`absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 ${
            isPlaying && !item.youtubeId ? "opacity-0" : "opacity-100"
          }`}
        />

        {/* Video Preview Autoplays on Hover */}
        {item.youtubeId ? (
          isPlaying && (
            <iframe
              src={`https://www.youtube.com/embed/${item.youtubeId}?autoplay=1&mute=1&controls=0&loop=1&playlist=${item.youtubeId}&playsinline=1`}
              title={item.title}
              allow="autoplay; encrypted-media"
              className="absolute inset-0 w-full h-full object-cover pointer-events-none transition-opacity duration-500 opacity-100"
            />
          )
        ) : (
          <video
            ref={videoRef}
            src={item.videoUrl}
            loop
            muted
            playsInline
            className={`absolute inset-0 w-full h-full object-cover transition-opacity duration-500 ${
              isPlaying ? "opacity-100" : "opacity-0 pointer-events-none"
            }`}
          />
        )}

        {/* Cinematic gradient overlay */}
        <div className="absolute inset-0 bg-gradient-to-t from-bg-base via-transparent to-black/30 opacity-80 group-hover:from-black transition-all duration-300 pointer-events-none" />

        {/* Content Details */}
        <div className="absolute bottom-0 left-0 w-full p-6 flex flex-col justify-end z-10 pointer-events-none">
          <div className="flex items-center justify-between mb-2">
            <span
              className={`font-mono text-[9px] uppercase tracking-wider px-2.5 py-1 rounded-full border ${
                item.category === "ai"
                  ? "bg-violet-ai/20 border-violet-ai/40 text-violet-ai"
                  : item.category === "islamic"
                  ? "bg-[#107c41]/20 border-[#107c41]/40 text-[#4ade80]"
                  : "bg-gold/20 border-gold/40 text-gold"
              }`}
            >
              {item.category === "ai"
                ? "AI Generated"
                : item.category === "islamic"
                ? "Islamic Edit"
                : "Motion Graphics"}
            </span>
            <span className="font-mono text-[10px] text-txt-secondary bg-[#0b0b0d]/60 px-2 py-0.5 rounded border border-border-divider/20">
              {item.duration}
            </span>
          </div>

          <h3 className="font-display font-bold text-lg md:text-xl text-txt-primary group-hover:text-gold transition-colors duration-300 leading-tight">
            {item.title}
          </h3>

          <p className="text-xs text-txt-secondary line-clamp-2 mt-2 font-light opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            {item.description}
          </p>

          <div className="flex items-center gap-2 mt-4 text-xs font-semibold text-gold group-hover:translate-x-1 transition-transform">
            <Play size={12} fill="currentColor" />
            <span>Launch Player</span>
          </div>
        </div>

        {/* Glowing border decoration on hover */}
        <div className="absolute inset-0 border border-transparent group-hover:border-gold/30 rounded-2xl pointer-events-none transition-colors" />
      </div>
    );
  };

  return (
    <section
      id="reels"
      className={`py-24 relative overflow-hidden transition-all duration-500 ${
        activeFilter === "islamic" ? "bg-gradient-to-b from-bg-base via-[#081e13] to-bg-base islamic-glow" : "bg-bg-base hero-glow"
      }`}
    >
      {/* Islamic Background Motif Pattern (Muted vector lines) */}
      {activeFilter === "islamic" && (
        <div className="absolute inset-0 opacity-5 pointer-events-none" id="islamic-motif">
          <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <pattern id="islamicGrid" width="60" height="60" patternUnits="userSpaceOnUse">
                <path d="M 30 0 L 60 30 L 30 60 L 0 30 Z" fill="none" stroke="#E8B44C" strokeWidth="1" />
                <circle cx="30" cy="30" r="3" fill="none" stroke="#E8B44C" strokeWidth="1" />
                <path d="M 0 30 L 60 30 M 30 0 L 30 60" fill="none" stroke="#E8B44C" strokeWidth="0.5" />
              </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#islamicGrid)" />
          </svg>
        </div>
      )}

      <div className="max-w-7xl mx-auto px-6 relative z-10">
        {/* Section Header */}
        <div className="flex flex-col items-center justify-center text-center mb-16">
          <span className="font-display font-medium text-[10px] uppercase tracking-widest text-gold mb-3 block">
            SELECTED VIDEOGRAPHY
          </span>
          <h2 className="font-display font-extrabold text-3xl md:text-5xl lg:text-6xl tracking-tight text-txt-primary">
            Interactive <span className="text-gold">Reels</span>
          </h2>
          <div className="w-20 h-[3px] bg-gradient-to-r from-gold to-violet-ai mt-4 rounded-full" />
        </div>

        {/* Tag Filters */}
        <div className="flex flex-wrap justify-center gap-3 mb-12" id="reels-filters">
          {[
            { id: "all", label: "All Works", icon: Film },
            { id: "motion", label: "Motion Graphics", icon: Layers },
            { id: "islamic", label: "Islamic Edits", icon: Compass },
            { id: "ai", label: "AI-Generated Reels", icon: Sparkles, isAI: true },
          ].map((tag) => {
            const IconComp = tag.icon;
            const isSelected = activeFilter === tag.id;
            return (
              <button
                key={tag.id}
                onClick={() => setActiveFilter(tag.id as any)}
                className={`flex items-center gap-2 px-5 py-2.5 rounded-full font-display font-bold text-xs uppercase tracking-wider transition-all duration-300 border ${
                  isSelected
                    ? tag.isAI
                      ? "bg-violet-ai border-violet-ai text-txt-primary shadow-lg shadow-violet-ai/20"
                      : tag.id === "islamic"
                      ? "bg-[#107c41] border-[#107c41] text-txt-primary shadow-lg shadow-[#107c41]/20"
                      : "bg-gold border-gold text-bg-base shadow-lg shadow-gold/20"
                    : "bg-[#16161a] border-border-divider/60 text-txt-secondary hover:text-txt-primary hover:border-gold/50"
                }`}
              >
                <IconComp size={12} />
                {tag.label}
              </button>
            );
          })}
        </div>

        {/* Embla Slider */}
        <div className="relative" id="embla-carousel-wrapper">
          <div className="overflow-hidden cursor-grab active:cursor-grabbing px-4" ref={emblaRef}>
            <div className="flex gap-6">
              {filteredReels.map((item) => (
                <div
                  key={item.id}
                  className="flex-[0_0_90%] sm:flex-[0_0_45%] lg:flex-[0_0_31%] min-w-0"
                >
                  <VideoSlide item={item} />
                </div>
              ))}
            </div>
          </div>

          {/* Fallback Notice for Empty Search */}
          {filteredReels.length === 0 && (
            <div className="flex flex-col items-center justify-center py-20 text-center">
              <AlertCircle size={40} className="text-txt-secondary mb-3" />
              <p className="text-txt-secondary font-medium">No videos found under this filter.</p>
            </div>
          )}
        </div>
      </div>

      {/* Lightbox Video Player Modal */}
      <AnimatePresence>
        {selectedVideo && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className="fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4 md:p-10 backdrop-blur-sm"
            onClick={() => setSelectedVideo(null)}
          >
            <button
              onClick={() => setSelectedVideo(null)}
              className="absolute top-6 right-6 p-3 rounded-full bg-surface-card/60 border border-border-divider hover:text-gold transition-colors text-txt-primary"
              aria-label="Close Player"
            >
              <X size={24} />
            </button>

            {/* Stop click propagation on content container */}
            <motion.div
              initial={{ scale: 0.95, y: 20 }}
              animate={{ scale: 1, y: 0 }}
              exit={{ scale: 0.95, y: 20 }}
              transition={{ type: "spring", damping: 25, stiffness: 180 }}
              className="w-full max-w-4xl bg-[#16161a] border border-[#2a2a2e] rounded-3xl overflow-hidden shadow-2xl relative"
              onClick={(e) => e.stopPropagation()}
            >
              {/* Responsive Video container */}
              {selectedVideo.youtubeId ? (
                <div className="w-full bg-black flex justify-center items-center py-6 px-4">
                  <div className="aspect-[9/16] w-full max-w-[340px] sm:max-w-[380px] h-[60vh] max-h-[640px] rounded-2xl overflow-hidden shadow-2xl border border-white/10">
                    <iframe
                      src={`https://www.youtube.com/embed/${selectedVideo.youtubeId}?autoplay=1&rel=0&modestbranding=1&loop=1&playlist=${selectedVideo.youtubeId}`}
                      title={selectedVideo.title}
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowFullScreen
                      className="w-full h-full object-cover border-0"
                    />
                  </div>
                </div>
              ) : (
                <div className="aspect-video w-full bg-black">
                  <video
                    src={selectedVideo.videoUrl}
                    controls
                    autoPlay
                    className="w-full h-full object-contain"
                  />
                </div>
              )}

              {/* Text Info footer */}
              <div className="p-6 md:p-8 border-t border-border-divider/50 bg-[#111115]">
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                  <div>
                    <span className="font-mono text-[9px] uppercase tracking-wider px-2 py-0.5 rounded bg-gold/10 border border-gold/30 text-gold font-bold">
                      {selectedVideo.client || "Independent Project"}
                    </span>
                    <h4 className="font-display font-extrabold text-xl md:text-2xl text-txt-primary mt-2">
                      {selectedVideo.title}
                    </h4>
                  </div>
                  <div className="flex items-center gap-3">
                    <span className="font-mono text-xs text-txt-secondary bg-surface-card px-3 py-1 rounded-full border border-border-divider/40">
                      Duration: {selectedVideo.duration}
                    </span>
                  </div>
                </div>
                <p className="text-sm text-txt-secondary mt-4 font-light leading-relaxed">
                  {selectedVideo.description}
                </p>
              </div>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </section>
  );
}
