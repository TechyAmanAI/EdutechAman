/**
 * Shared Type Definitions for the Cinematic Motion Graphics & AI Video Portfolio
 */

export interface ReelItem {
  id: string;
  title: string;
  category: "motion" | "islamic" | "ai" | "vfx";
  youtubeId?: string;
  videoUrl?: string; // Direct video stream or fallback embed
  thumbnail: string;
  duration: string;
  client?: string;
  description: string;
}

export interface YouTubeItem {
  id: string;
  youtubeId: string; // e.g. "dQw4w9WgXcQ"
  title: string;
  category: "motion" | "editing" | "documentary" | "ads" | "threeD" | "ai";
  thumbnail: string;
  duration: string;
  description: string;
}

export interface ServiceItem {
  id: string;
  title: string;
  description: string;
  iconName: string; // Lucide icon lookup string
  category: "saas-ui" | "ai" | "motion" | "threeD" | "commercials" | "doc";
  isAI?: boolean;
  isSignatureSkill?: boolean;
  masteryLevel: number; // 0 to 100 percentage
  tags: string[];
  tools: string[];
  memojiType: "saas" | "ai" | "motion" | "threeD" | "ads" | "doc";
  youtubeId?: string;
}

export interface StatItem {
  id: string;
  value: number;
  suffix: string;
  label: string;
}

export interface TestimonialItem {
  id: string;
  quote: string;
  author: string;
  role: string;
  company?: string;
  avatar: string;
}

export interface ContactFormData {
  name: string;
  email: string;
  projectType: string;
  budget: string;
  message: string;
  honeypot?: string;
}
