import { useState, useEffect } from "react";
import { motion, AnimatePresence } from "motion/react";
import { Play, X, Youtube, Eye, AlertCircle } from "lucide-react";
import { YOUTUBE_DATA } from "../data";
import { YouTubeItem } from "../types";

export default function YouTubeGrid() {
  const [activeFilter, setActiveFilter] = useState<"all" | "motion" | "editing" | "documentary" | "ads" | "threeD" | "ai">("all");
  const [filteredVideos, setFilteredVideos] = useState<YouTubeItem[]>(YOUTUBE_DATA);
  const [activeVideoId, setActiveVideoId] = useState<string | null>(null);

  useEffect(() => {
    let result = YOUTUBE_DATA;
    if (activeFilter !== "all") {
      result = YOUTUBE_DATA.filter((vid) => vid.category === activeFilter);
    }
    setFilteredVideos(result);
  }, [activeFilter]);

  const selectedVideo = YOUTUBE_DATA.find((v) => v.id === activeVideoId);

  return (
    <section id="youtube" className="py-24 bg-bg-base border-t border-border-divider/30 relative z-10 ai-glow">
      <div className="max-w-7xl mx-auto px-6">
        {/* Section Header */}
        <div className="flex flex-col items-center justify-center text-center mb-16">
          <span className="font-display font-medium text-[10px] uppercase tracking-widest text-violet-ai mb-3 block">
            LONG-FORM WORKS
          </span>
          <h2 className="font-display font-extrabold text-3xl md:text-5xl lg:text-6xl tracking-tight text-txt-primary">
            Featured <span className="text-violet-ai">Productions</span>
          </h2>
          <div className="w-20 h-[3px] bg-gradient-to-r from-violet-ai to-gold mt-4 rounded-full" />
        </div>

        {/* Tag Filters */}
        <div className="flex flex-wrap justify-center gap-2 md:gap-3 mb-12 animate-fade-in" id="youtube-filters">
          {[
            { id: "all", label: "All Clips" },
            { id: "motion", label: "Motion Graphics" },
            { id: "editing", label: "Video Editing" },
            { id: "documentary", label: "Documentary" },
            { id: "ads", label: "TV Ads" },
            { id: "threeD", label: "3D Animation" },
            { id: "ai", label: "AI Video Production", isAI: true },
          ].map((tag) => {
            const isSelected = activeFilter === tag.id;
            return (
              <button
                key={tag.id}
                onClick={() => setActiveFilter(tag.id as any)}
                className={`px-4 py-2 rounded-lg font-display font-bold text-[10px] md:text-xs uppercase tracking-wider transition-all duration-300 border ${
                  isSelected
                    ? tag.isAI
                      ? "bg-violet-ai border-violet-ai text-txt-primary shadow-lg shadow-violet-ai/25"
                      : "bg-gold border-gold text-bg-base shadow-lg shadow-gold/25"
                    : "bg-[#16161a] border-border-divider/50 text-txt-secondary hover:text-txt-primary hover:border-gold/40"
                }`}
              >
                {tag.label}
              </button>
            );
          })}
        </div>

        {/* Grid List */}
        <motion.div
          layout
          className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
          id="youtube-grid-layout"
        >
          <AnimatePresence mode="popLayout">
            {filteredVideos.map((vid) => (
              <motion.div
                key={vid.id}
                layout
                initial={{ opacity: 0, scale: 0.9 }}
                animate={{ opacity: 1, scale: 1 }}
                exit={{ opacity: 0, scale: 0.9 }}
                transition={{ duration: 0.4 }}
                className="group relative bg-surface-card border border-border-divider/40 rounded-2xl overflow-hidden shadow-lg hover:border-violet-ai/30 transition-all duration-300 flex flex-col justify-between"
              >
                {/* Visual Thumbnail */}
                <div
                  onClick={() => setActiveVideoId(vid.id)}
                  className="relative aspect-video overflow-hidden cursor-pointer bg-black"
                >
                  <img
                    src={vid.thumbnail}
                    alt={vid.title}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  {/* Play Overlay */}
                  <div className="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100 duration-300">
                    <div className="w-12 h-12 rounded-full bg-violet-ai flex items-center justify-center text-txt-primary shadow-lg transform scale-90 group-hover:scale-100 transition-all duration-300">
                      <Play size={16} fill="currentColor" className="ml-1" />
                    </div>
                  </div>

                  <span className="absolute bottom-3 right-3 font-mono text-[10px] text-txt-primary bg-black/80 px-2 py-0.5 rounded border border-border-divider/20">
                    {vid.duration}
                  </span>
                </div>

                {/* Info Text */}
                <div className="p-6 flex flex-col justify-between flex-grow">
                  <div>
                    <span className="font-mono text-[9px] uppercase tracking-wider text-violet-ai px-2 py-0.5 rounded bg-violet-ai/10 border border-violet-ai/20 font-bold">
                      {vid.category === "ai"
                        ? "AI Video"
                        : vid.category === "threeD"
                        ? "3D Unreal"
                        : vid.category === "documentary"
                        ? "Documentary"
                        : "Video Edit"}
                    </span>
                    <h3 className="font-display font-bold text-base md:text-lg text-txt-primary group-hover:text-gold transition-colors mt-3 line-clamp-1">
                      {vid.title}
                    </h3>
                    <p className="text-xs text-txt-secondary font-light leading-relaxed mt-2 line-clamp-2">
                      {vid.description}
                    </p>
                  </div>

                  <div className="mt-5 pt-4 border-t border-border-divider/30 flex items-center justify-between">
                    <button
                      onClick={() => setActiveVideoId(vid.id)}
                      className="flex items-center gap-2 font-display font-bold text-[10px] uppercase tracking-widest text-txt-primary group-hover:text-gold transition-all cursor-pointer"
                    >
                      <Youtube size={14} className="text-red-500" />
                      <span>Play Video</span>
                    </button>
                    <span className="text-[10px] text-txt-secondary font-mono flex items-center gap-1">
                      <Eye size={10} />
                      Full Screen
                    </span>
                  </div>
                </div>
              </motion.div>
            ))}
          </AnimatePresence>
        </motion.div>

        {filteredVideos.length === 0 && (
          <div className="flex flex-col items-center justify-center py-20 text-center">
            <AlertCircle size={36} className="text-txt-secondary mb-3" />
            <p className="text-txt-secondary font-medium">No productions found matching this filter.</p>
          </div>
        )}
      </div>

      {/* Lazy-Loaded YouTube Iframe Lightbox Modal */}
      <AnimatePresence>
        {selectedVideo && (
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className="fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4 md:p-8 backdrop-blur-sm"
            onClick={() => setActiveVideoId(null)}
          >
            <button
              onClick={() => setActiveVideoId(null)}
              className="absolute top-6 right-6 p-3 rounded-full bg-surface-card/60 border border-border-divider hover:text-gold transition-colors text-txt-primary"
              aria-label="Close Playback"
            >
              <X size={24} />
            </button>

            <motion.div
              initial={{ scale: 0.95, y: 15 }}
              animate={{ scale: 1, y: 0 }}
              exit={{ scale: 0.95, y: 15 }}
              transition={{ duration: 0.3 }}
              className="w-full max-w-4xl bg-surface-card border border-border-divider rounded-2xl overflow-hidden shadow-2xl"
              onClick={(e) => e.stopPropagation()}
            >
              {/* Responsive Container for Lazy Loaded IFrame */}
              <div className="aspect-video w-full bg-black relative">
                {/* We construct the YouTube embed on-the-fly here, meaning zero load overhead until active */}
                <iframe
                  src={`https://www.youtube.com/embed/${selectedVideo.youtubeId}?autoplay=1&modestbranding=1`}
                  title={selectedVideo.title}
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowFullScreen
                  className="absolute inset-0 w-full h-full border-0"
                />
              </div>

              <div className="p-6 md:p-8 bg-[#111115]">
                <h4 className="font-display font-extrabold text-lg md:text-xl text-txt-primary">
                  {selectedVideo.title}
                </h4>
                <p className="text-xs text-txt-secondary mt-2 font-light leading-relaxed">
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
