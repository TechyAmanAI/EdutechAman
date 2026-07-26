import { useEffect, useState, useRef } from "react";

export default function CustomCursor() {
  const [position, setPosition] = useState({ x: -100, y: -100 });
  const followerRef = useRef<HTMLDivElement>(null);
  const [isHovered, setIsHovered] = useState(false);
  const [isHidden, setIsHidden] = useState(true);

  useEffect(() => {
    // Flag to skip rendering on mobile/touch interfaces
    const isTouchDevice = "ontouchstart" in window || navigator.maxTouchPoints > 0;
    if (isTouchDevice) {
      setIsHidden(true);
      return;
    }

    const moveCursor = (e: MouseEvent) => {
      setPosition({ x: e.clientX, y: e.clientY });
      setIsHidden(false);

      if (followerRef.current) {
        // Apply smooth transition style manually for organic tail drag effect
        followerRef.current.style.left = `${e.clientX}px`;
        followerRef.current.style.top = `${e.clientY}px`;
      }
    };

    const handleMouseOver = (e: MouseEvent) => {
      // Expand cursor on hovering over buttons, anchors, or items flagged with 'cursor-pointer'
      const target = e.target as HTMLElement | null;
      if (!target || typeof target.closest !== "function") {
        setIsHovered(false);
        return;
      }

      try {
        if (
          target.tagName === "A" ||
          target.tagName === "BUTTON" ||
          target.closest("button") ||
          target.closest("a") ||
          (target.classList && target.classList.contains("cursor-pointer")) ||
          target.closest(".interactive-hover")
        ) {
          setIsHovered(true);
        } else {
          setIsHovered(false);
        }
      } catch (err) {
        setIsHovered(false);
      }
    };

    const handleMouseLeaveWindow = () => {
      setIsHidden(true);
    };

    const handleMouseEnterWindow = () => {
      setIsHidden(false);
    };

    window.addEventListener("mousemove", moveCursor);
    window.addEventListener("mouseover", handleMouseOver);
    document.addEventListener("mouseleave", handleMouseLeaveWindow);
    document.addEventListener("mouseenter", handleMouseEnterWindow);

    return () => {
      window.removeEventListener("mousemove", moveCursor);
      window.removeEventListener("mouseover", handleMouseOver);
      document.removeEventListener("mouseleave", handleMouseLeaveWindow);
      document.removeEventListener("mouseenter", handleMouseEnterWindow);
    };
  }, []);

  if (isHidden) return null;

  return (
    <>
      {/* Target Dot */}
      <div
        id="cursor-dot"
        className="custom-cursor"
        style={{
          left: `${position.x}px`,
          top: `${position.y}px`,
          width: isHovered ? "12px" : "8px",
          height: isHovered ? "12px" : "8px",
          backgroundColor: isHovered ? "#7B61FF" : "#E8B44C",
        }}
      />
      {/* Trailing follower circle */}
      <div
        ref={followerRef}
        id="cursor-follower"
        className="custom-cursor-follower"
        style={{
          width: isHovered ? "56px" : "32px",
          height: isHovered ? "56px" : "32px",
          borderColor: isHovered ? "rgba(123, 97, 255, 0.6)" : "rgba(232, 180, 76, 0.3)",
          backgroundColor: isHovered ? "rgba(123, 97, 255, 0.05)" : "transparent",
        }}
      />
    </>
  );
}
