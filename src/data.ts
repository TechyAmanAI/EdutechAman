import { ReelItem, YouTubeItem, ServiceItem, StatItem, TestimonialItem } from "./types";

export const STATS_DATA: StatItem[] = [
  { id: "years", value: 6, suffix: "+", label: "Years Experience" },
  { id: "projects", value: 250, suffix: "+", label: "Projects Delivered" },
  { id: "clients", value: 80, suffix: "+", label: "Global Clients" },
  { id: "tools", value: 15, suffix: "", label: "Tools Mastered" },
];

export const SERVICES_DATA: ServiceItem[] = [
  {
    id: "saas-ui-animation",
    title: "SaaS & UI Product Motion",
    description: "Slick web/app product walkthroughs, dashboard micro-interactions, Figma-to-After Effects UI animation, and lightweight Lottie/Rive exports.",
    iconName: "Monitor",
    category: "saas-ui",
    isSignatureSkill: true,
    masteryLevel: 99,
    tags: ["SaaS Explainer", "UI Micro-interactions", "Figma to AE", "Lottie & Rive"],
    tools: ["After Effects", "Figma", "Rive", "Lottie", "Premiere"],
    memojiType: "saas",
    youtubeId: "27S-UVTCtOg"
  },
  {
    id: "ai-video-higgsfield",
    title: "Generative AI & Higgsfield.AI",
    description: "Next-gen generative video production leveraging Higgsfield.AI, Runway Gen-3, Luma Dream Machine, HeyGen, and custom camera control pipelines.",
    iconName: "Sparkles",
    category: "ai",
    isAI: true,
    isSignatureSkill: true,
    masteryLevel: 98,
    tags: ["Higgsfield.AI", "Runway Gen-3", "Camera Control", "AI Characters"],
    tools: ["Higgsfield.AI", "Runway Gen-3", "Luma Dream", "Midjourney", "HeyGen"],
    memojiType: "ai",
    youtubeId: "FUEtz2R6X2A"
  },
  {
    id: "motion-graphics",
    title: "Cinematic Motion Graphics",
    description: "High-impact kinetic typography, logo stings, visual brand reveals, and vector morphing with precision audio synchronization.",
    iconName: "Zap",
    category: "motion",
    isSignatureSkill: true,
    masteryLevel: 96,
    tags: ["Kinetic Type", "Logo Reveals", "Brand Stings", "Vector Morphing"],
    tools: ["After Effects", "Illustrator", "Photoshop", "Cinema 4D"],
    memojiType: "motion",
    youtubeId: "8Ggg7Nj1vaE"
  },
  {
    id: "three-d-vfx",
    title: "3D Motion & Product Visuals",
    description: "Photorealistic 3D product renders, procedural lighting, camera tracking, and physics-driven particle simulations.",
    iconName: "Box",
    category: "threeD",
    masteryLevel: 94,
    tags: ["3D Product Motion", "Procedural Lighting", "Unreal Engine 5", "Blender VFX"],
    tools: ["Blender", "Unreal Engine 5", "Cinema 4D", "Octane"],
    memojiType: "threeD",
    youtubeId: "Tk4TNF8Su4U"
  },
  {
    id: "tv-commercials",
    title: "TV Ads & High-Retention Commercials",
    description: "Scroll-stopping commercial spots for TV, YouTube ads, and social campaigns optimized for maximum engagement (e.g., Rasna Ad).",
    iconName: "Tv",
    category: "commercials",
    masteryLevel: 95,
    tags: ["TV Commercials", "Broadcast Ads", "Rasna Campaign", "High Retention"],
    tools: ["Premiere Pro", "After Effects", "DaVinci Resolve"],
    memojiType: "ads",
    youtubeId: "RJF05jF31Yk"
  },
  {
    id: "doc-editing",
    title: "Documentary & Storytelling Edits",
    description: "Compelling narrative development, historical feature editing, emotional pacing, and sound design for feature documentaries.",
    iconName: "Film",
    category: "doc",
    masteryLevel: 92,
    tags: ["Narrative Arc", "Sound Design", "Historical Feature", "Color Grading"],
    tools: ["Premiere Pro", "DaVinci Resolve", "Audition"],
    memojiType: "doc",
    youtubeId: "NW97ctQNaww"
  }
];

export const REELS_DATA: ReelItem[] = [
  // Motion Graphics
  {
    id: "reel-motion-1",
    youtubeId: "lDuLtXoI-e8",
    title: "Kinetic Motion Graphics & Visual Pacing",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/lDuLtXoI-e8/hqdefault.jpg",
    duration: "0:30",
    client: "Brand Motion",
    description: "Dynamic kinetic typography and smooth motion graphic transitions crafted with high-impact visual rhythm."
  },
  {
    id: "reel-motion-2",
    youtubeId: "6Ncn9TJOBxk",
    title: "3D Product Motion & Logo Animation",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/6Ncn9TJOBxk/hqdefault.jpg",
    duration: "0:45",
    client: "Tech Showcase",
    description: "Sleek 3D product animation, procedural lighting, and high-precision camera tracking in After Effects."
  },
  {
    id: "reel-motion-3",
    youtubeId: "7lCZQzgx-zY",
    title: "Commercial Ad Kinetic Typography",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/7lCZQzgx-zY/hqdefault.jpg",
    duration: "0:25",
    client: "Vibe Media",
    description: "High-retention social commercial edit featuring fast kinetic text overlays and custom sound sync."
  },
  {
    id: "reel-motion-4",
    youtubeId: "V6nuI_bsS6g",
    title: "Complex Visual FX & Layer Compositing",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/V6nuI_bsS6g/hqdefault.jpg",
    duration: "0:35",
    client: "Digital Vanguard",
    description: "Multi-layered visual compositing with custom shape morphing, glow effects, and spatial movement."
  },
  {
    id: "reel-motion-5",
    youtubeId: "FbqB2PklsB0",
    title: "Modern Brand Identity Motion Reel",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/FbqB2PklsB0/hqdefault.jpg",
    duration: "0:40",
    client: "Studio Elite",
    description: "Polished brand animation package showcasing vector morphs, logo stings, and elegant visual hierarchy."
  },
  {
    id: "reel-motion-6",
    youtubeId: "qIWCfv7jAzI",
    title: "High-Energy Social Video Motion Edit",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/qIWCfv7jAzI/hqdefault.jpg",
    duration: "0:30",
    client: "Apex Vision",
    description: "Rhythmic video editing, optical flares, and kinetic motion designed for maximum viewer engagement."
  },

  // Islamic Edits
  {
    id: "reel-islamic-1",
    youtubeId: "7rydyensAs0",
    title: "Islamic Spiritual Reflection & Gold Calligraphy",
    category: "islamic",
    thumbnail: "https://img.youtube.com/vi/7rydyensAs0/hqdefault.jpg",
    duration: "0:50",
    client: "Al-Noor Media",
    description: "Aesthetic spiritual reflections edit featuring gold calligraphy motion tracking and ambient lighting."
  },
  {
    id: "reel-islamic-2",
    youtubeId: "jOVIMcT0ojU",
    title: "Quranic Verse Motion & Devotional Edit",
    category: "islamic",
    thumbnail: "https://img.youtube.com/vi/jOVIMcT0ojU/hqdefault.jpg",
    duration: "0:45",
    client: "Peace & Light Network",
    description: "Minimalist and respectful Quranic verse typography paired with peaceful visual pacing and soft gradients."
  },
  {
    id: "reel-islamic-3",
    youtubeId: "tKI3KgJC6II",
    title: "Islamic Geometry & Sacred Illumination",
    category: "islamic",
    thumbnail: "https://img.youtube.com/vi/tKI3KgJC6II/hqdefault.jpg",
    duration: "0:55",
    client: "Deen Studios",
    description: "Complex geometric vector line-art motion tracking mixed with soft particle illumination and spiritual audio."
  },

  // AI Generated Reels
  {
    id: "reel-ai-1",
    youtubeId: "MPt4_ZmVTgo",
    title: "AI Sci-Fi Cinematic Concept Reel",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/MPt4_ZmVTgo/hqdefault.jpg",
    duration: "0:45",
    client: "Future Sphere",
    description: "Photorealistic AI video generation using Runway Gen-3 and Luma Dream Machine with custom color grading."
  },
  {
    id: "reel-ai-2",
    youtubeId: "OB-Ui7_lZPA",
    title: "Generative AI Avatar & Synthetic Voice Showcase",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/OB-Ui7_lZPA/hqdefault.jpg",
    duration: "0:40",
    client: "OmniAI SaaS",
    description: "Hyper-realistic synthetic character generation with seamless lip sync, custom motion, and AI B-roll."
  },
  {
    id: "reel-ai-3",
    youtubeId: "pr9rtpu-vkc",
    title: "AI World Building & Surreal VFX Environments",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/pr9rtpu-vkc/hqdefault.jpg",
    duration: "0:50",
    client: "Nexus AI Lab",
    description: "Cinematic world-building created with advanced generative AI models and manual post-compositing in After Effects."
  }
];

export const YOUTUBE_DATA: YouTubeItem[] = [
  // Motion Graphics
  {
    id: "yt-motion-1",
    youtubeId: "8Ggg7Nj1vaE",
    title: "Motion Graphics & Kinetic Animation",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/8Ggg7Nj1vaE/hqdefault.jpg",
    duration: "1:20",
    description: "Advanced motion graphics compositing, kinetic typography, and smooth transition workflows."
  },
  {
    id: "yt-motion-2",
    youtubeId: "oZbSxCK4mAw",
    title: "Dynamic Commercial Motion Graphics",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/oZbSxCK4mAw/hqdefault.jpg",
    duration: "2:05",
    description: "High-energy graphic overlays, character animation, and visual pacing for modern digital campaigns."
  },
  {
    id: "yt-motion-3",
    youtubeId: "xS_EvRGzMQ4",
    title: "Precision Kinetic Typography & Branding",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/xS_EvRGzMQ4/hqdefault.jpg",
    duration: "1:45",
    description: "Sleek brand typography animation synchronized with rhythmic sound design."
  },
  {
    id: "yt-motion-4",
    youtubeId: "O11aQTOOyQI",
    title: "Custom Motion Design & Visual Effects",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/O11aQTOOyQI/hqdefault.jpg",
    duration: "2:15",
    description: "Multi-layer After Effects composition featuring custom shape morphing and glowing particle effects."
  },
  {
    id: "yt-motion-5",
    youtubeId: "9l1XSRWm8Xc",
    title: "Creative Motion Graphics Showcase",
    category: "motion",
    thumbnail: "https://img.youtube.com/vi/9l1XSRWm8Xc/hqdefault.jpg",
    duration: "1:30",
    description: "Comprehensive showcase of creative vector animation, logo stings, and visual branding."
  },

  // Video Editing
  {
    id: "yt-editing-1",
    youtubeId: "27S-UVTCtOg",
    title: "Cinematic Video Editing & Storytelling",
    category: "editing",
    thumbnail: "https://img.youtube.com/vi/27S-UVTCtOg/hqdefault.jpg",
    duration: "3:40",
    description: "Expert narrative video editing with precise pacing, color grading, and audio mixing."
  },
  {
    id: "yt-editing-2",
    youtubeId: "yIIGjNvFFQ0",
    title: "High-Retention Commercial Edit",
    category: "editing",
    thumbnail: "https://img.youtube.com/vi/yIIGjNvFFQ0/hqdefault.jpg",
    duration: "2:10",
    description: "Fast-paced digital video editing designed for maximum viewer retention and engagement."
  },

  // Documentary
  {
    id: "yt-documentary-1",
    youtubeId: "NW97ctQNaww",
    title: "Documentary Feature & Narrative Edit",
    category: "documentary",
    thumbnail: "https://img.youtube.com/vi/NW97ctQNaww/hqdefault.jpg",
    duration: "8:15",
    description: "In-depth documentary editing, historical storytelling, tension building, and archival restoration."
  },

  // TV Ads
  {
    id: "yt-ads-1",
    youtubeId: "RJF05jF31Yk",
    title: "Commercial TV Ad Production",
    category: "ads",
    thumbnail: "https://img.youtube.com/vi/RJF05jF31Yk/hqdefault.jpg",
    duration: "0:30",
    description: "High-impact commercial advertisement spot designed for television and digital broadcast."
  },
  {
    id: "yt-ads-2",
    youtubeId: "mV-1hMJicV0",
    title: "Brand Promotional TV Campaign",
    category: "ads",
    thumbnail: "https://img.youtube.com/vi/mV-1hMJicV0/hqdefault.jpg",
    duration: "0:45",
    description: "Sleek promotional commercial spot with professional color grading and brand motion graphics."
  },

  // 3D Animation
  {
    id: "yt-3d-1",
    youtubeId: "Tk4TNF8Su4U",
    title: "3D Animation & Unreal Visuals",
    category: "threeD",
    thumbnail: "https://img.youtube.com/vi/Tk4TNF8Su4U/hqdefault.jpg",
    duration: "0:50",
    description: "Realistic 3D environment rendering, camera tracking, and lighting animation."
  },

  // AI Video Production
  {
    id: "yt-ai-1",
    youtubeId: "FUEtz2R6X2A",
    title: "Generative AI Video Production Showcase",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/FUEtz2R6X2A/hqdefault.jpg",
    duration: "2:30",
    description: "Cutting-edge AI video generation using advanced Runway and Midjourney pipelines with VFX post-processing."
  },
  {
    id: "yt-ai-2",
    youtubeId: "ai4eL1rNym0",
    title: "AI Cinematic Storytelling & Concept Reel",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/ai4eL1rNym0/hqdefault.jpg",
    duration: "3:10",
    description: "Photorealistic AI cinematic world-building, character generation, and post-compositing."
  },
  {
    id: "yt-ai-3",
    youtubeId: "dOd2oAreAJ0",
    title: "AI World Building & VFX Generation",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/dOd2oAreAJ0/hqdefault.jpg",
    duration: "1:55",
    description: "Synthetic environment creation and AI video synthesis combined with manual motion design."
  },
  {
    id: "yt-ai-4",
    youtubeId: "pXti2TQpwCE",
    title: "Next-Gen AI Visuals & Commercial Spot",
    category: "ai",
    thumbnail: "https://img.youtube.com/vi/pXti2TQpwCE/hqdefault.jpg",
    duration: "2:05",
    description: "Generative AI commercial project integrating synthetic characters, voice, and motion tracking."
  }
];

export const TESTIMONIALS_DATA: TestimonialItem[] = [
  {
    id: "test-1",
    quote: "Working with this studio completely changed our product launch. The combination of hyper-realistic 3D elements and advanced generative AI sequences delivered a commercial that felt 5 years ahead of our competition.",
    author: "Sarah Jenkins",
    role: "VP of Product",
    company: "Aether Dynamics",
    avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=100&auto=format&fit=crop"
  },
  {
    id: "test-2",
    quote: "The Islamic spiritual reflection edits were created with unmatched grace and cultural sensitivity. The gold calligraphy motion tracking and geometric visual pacing were elegant, polished, and profoundly moving for our audience.",
    author: "Hassan Al-Saeed",
    role: "Director of Media",
    company: "Noor Faith Network",
    avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=100&auto=format&fit=crop"
  },
  {
    id: "test-3",
    quote: "A rare breed of editor who masters both classic timing and the cutting edge of Generative AI. They saved us weeks of practical filming costs by generating highly-customized, cinematic B-roll assets of photorealistic quality.",
    author: "Elena Rostov",
    role: "Creative Director",
    company: "Neo-Gravity Studios",
    avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=100&auto=format&fit=crop"
  }
];

export const MARQUEE_TOOLS = [
  { name: "Higgsfield.AI", logo: "HF" },
  { name: "After Effects", logo: "Ae" },
  { name: "Figma UI", logo: "Fg" },
  { name: "Premiere Pro", logo: "Pr" },
  { name: "Rive / Lottie", logo: "Rv" },
  { name: "Photoshop", logo: "Ps" },
  { name: "Illustrator", logo: "Ai" },
  { name: "Blender", logo: "Bl" },
  { name: "Unreal Engine 5", logo: "Ue5" },
  { name: "Cinema 4D", logo: "C4D" },
  { name: "Runway Gen-3", logo: "Runway" },
  { name: "Luma Dream Machine", logo: "Luma" },
  { name: "Midjourney", logo: "MJ" },
  { name: "HeyGen Avatars", logo: "HeyGen" },
  { name: "Suno AI", logo: "Suno" },
  { name: "Gemini 1.5 Pro", logo: "Gemini" }
];
