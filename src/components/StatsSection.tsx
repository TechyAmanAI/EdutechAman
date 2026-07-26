import { useEffect, useRef, useState } from "react";
import { STATS_DATA } from "../data";

interface CounterProps {
  key?: string;
  value: number;
  suffix: string;
  label: string;
}

function StatCounter({ value, suffix, label }: CounterProps) {
  const [count, setCount] = useState(0);
  const elementRef = useRef<HTMLDivElement>(null);
  const [hasAnimated, setHasAnimated] = useState(false);

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        const [entry] = entries;
        if (entry.isIntersecting && !hasAnimated) {
          setHasAnimated(true);
          let start = 0;
          const end = value;
          const duration = 1500; // ms
          const stepTime = Math.max(Math.floor(duration / end), 12);
          
          const timer = setInterval(() => {
            start += Math.ceil(end / (duration / stepTime));
            if (start >= end) {
              setCount(end);
              clearInterval(timer);
            } else {
              setCount(start);
            }
          }, stepTime);

          return () => clearInterval(timer);
        }
      },
      { threshold: 0.3 }
    );

    if (elementRef.current) {
      observer.observe(elementRef.current);
    }

    return () => observer.disconnect();
  }, [value, hasAnimated]);

  return (
    <div
      ref={elementRef}
      className="flex flex-col items-center justify-center p-6 bg-surface-card border border-border-divider/30 rounded-xl relative overflow-hidden group hover:border-gold/30 transition-all duration-300"
    >
      <div className="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-gold/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
      <span className="font-display font-extrabold text-4xl md:text-5xl lg:text-6xl text-gold select-none tracking-tight">
        {count}
        {suffix}
      </span>
      <span className="font-display font-medium text-[10px] md:text-xs uppercase tracking-widest text-txt-secondary mt-2 text-center">
        {label}
      </span>
    </div>
  );
}

export default function StatsSection() {
  return (
    <section id="stats" className="py-12 bg-bg-base border-y border-border-divider/40 relative z-10">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
          {STATS_DATA.map((stat) => (
            <StatCounter
              key={stat.id}
              value={stat.value}
              suffix={stat.suffix}
              label={stat.label}
            />
          ))}
        </div>
      </div>
    </section>
  );
}
