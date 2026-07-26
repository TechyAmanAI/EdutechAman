import { useEffect, useRef } from "react";
import * as THREE from "three";

export default function Interactive3D() {
  const containerRef = useRef<HTMLDivElement>(null);
  const rendererRef = useRef<THREE.WebGLRenderer | null>(null);

  useEffect(() => {
    if (!containerRef.current) return;

    // Detect media query for reduced motion or low performance devices
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const isMobile = window.innerWidth < 768;

    if (prefersReducedMotion) {
      // Do not render heavy WebGL scenes if the user prefers reduced motion
      return;
    }

    const width = containerRef.current.clientWidth;
    const height = containerRef.current.clientHeight;

    // Scene
    const scene = new THREE.Scene();

    // Camera
    const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
    camera.position.z = 8;

    // Renderer (with alpha for transparent background)
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    containerRef.current.appendChild(renderer.domElement);
    rendererRef.current = renderer;

    // Create particles geometry
    const particleCount = isMobile ? 300 : 800;
    const geometry = new THREE.BufferGeometry();
    const positions = new Float32Array(particleCount * 3);
    const colors = new Float32Array(particleCount * 3);

    // Form particles into a Torus Knot shape
    const p = 2; // torus knot parameters
    const q = 3;
    const radius = 2.0;

    for (let i = 0; i < particleCount; i++) {
      // Stagger points along a torus knot curve
      const t = (i / particleCount) * Math.PI * 2 * q;
      
      // Torus knot equation
      const r = radius + 0.6 * Math.cos(p * t);
      const x = r * Math.cos(q * t);
      const y = r * Math.sin(q * t);
      const z = 0.6 * Math.sin(p * t);

      // Add slight random dispersion
      const dispersion = 0.15;
      positions[i * 3] = x + (Math.random() - 0.5) * dispersion;
      positions[i * 3 + 1] = y + (Math.random() - 0.5) * dispersion;
      positions[i * 3 + 2] = z + (Math.random() - 0.5) * dispersion;

      // Color interpolation: Blend gold (#E8B44C) and violet (#7B61FF)
      const ratio = i / particleCount;
      const color1 = new THREE.Color("#E8B44C"); // gold
      const color2 = new THREE.Color("#7B61FF"); // violet
      const finalColor = color1.clone().lerp(color2, ratio);

      colors[i * 3] = finalColor.r;
      colors[i * 3 + 1] = finalColor.g;
      colors[i * 3 + 2] = finalColor.b;
    }

    geometry.setAttribute("position", new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute("color", new THREE.BufferAttribute(colors, 3));

    // Custom glowing particle texture (draw circular dot inside canvas)
    const canvas = document.createElement("canvas");
    canvas.width = 16;
    canvas.height = 16;
    const ctx = canvas.getContext("2d");
    if (ctx) {
      const gradient = ctx.createRadialGradient(8, 8, 0, 8, 8, 8);
      gradient.addColorStop(0, "rgba(255, 255, 255, 1)");
      gradient.addColorStop(0.3, "rgba(255, 255, 255, 0.8)");
      gradient.addColorStop(1, "rgba(255, 255, 255, 0)");
      ctx.fillStyle = gradient;
      ctx.fillRect(0, 0, 16, 16);
    }
    const texture = new THREE.CanvasTexture(canvas);

    // Material
    const material = new THREE.PointsMaterial({
      size: isMobile ? 0.08 : 0.12,
      map: texture,
      vertexColors: true,
      transparent: true,
      blending: THREE.AdditiveBlending,
      depthWrite: false,
    });

    // Points mesh
    const points = new THREE.Points(geometry, material);
    scene.add(points);

    // Soft ambient light
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.2);
    scene.add(ambientLight);

    // Mouse interactive tracking
    const mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };

    const handleMouseMove = (event: MouseEvent) => {
      // Standardized coordinates: -1 to 1
      mouse.targetX = (event.clientX / window.innerWidth) * 2 - 1;
      mouse.targetY = -(event.clientY / window.innerHeight) * 2 + 1;
    };

    window.addEventListener("mousemove", handleMouseMove);

    // Animation loop
    let animationFrameId: number;
    let clock = new THREE.Clock();

    const animate = () => {
      animationFrameId = requestAnimationFrame(animate);

      const elapsedTime = clock.getElapsedTime();

      // Slow elegant base rotation
      points.rotation.y = elapsedTime * 0.12;
      points.rotation.x = elapsedTime * 0.06;

      // Smooth mouse tracking interpolation (easing)
      mouse.x += (mouse.targetX - mouse.x) * 0.05;
      mouse.y += (mouse.targetY - mouse.y) * 0.05;

      // Apply mouse influence on rotation
      points.rotation.y += mouse.x * 0.4;
      points.rotation.x += -mouse.y * 0.4;

      // Soft breathing scale animation
      const scale = 1 + Math.sin(elapsedTime * 1.5) * 0.04;
      points.scale.set(scale, scale, scale);

      renderer.render(scene, camera);
    };

    animate();

    // Resize Handler
    const handleResize = () => {
      if (!containerRef.current) return;
      const w = containerRef.current.clientWidth;
      const h = containerRef.current.clientHeight;

      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h);
    };

    const resizeObserver = new ResizeObserver(() => {
      handleResize();
    });
    resizeObserver.observe(containerRef.current);

    // Clean up
    return () => {
      window.removeEventListener("mousemove", handleMouseMove);
      resizeObserver.disconnect();
      cancelAnimationFrame(animationFrameId);
      
      if (rendererRef.current && containerRef.current) {
        try {
          containerRef.current.removeChild(renderer.domElement);
        } catch (e) {
          // Fallback if node was already removed
        }
      }
      geometry.dispose();
      material.dispose();
      texture.dispose();
    };
  }, []);

  return (
    <div
      ref={containerRef}
      id="hero-3d-canvas"
      className="absolute inset-0 w-full h-full pointer-events-none z-0"
    />
  );
}
