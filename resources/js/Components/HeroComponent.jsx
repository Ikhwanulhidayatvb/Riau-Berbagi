import React, { useEffect, useState } from "react";

export default function HeroComponent({ data = [] }) {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [textVisible, setTextVisible] = useState(false);

  /* ── Image slider ----------------------------------------- */
  useEffect(() => {
    if (data.length > 1) {
      const timer = setInterval(
        () => setCurrentIndex((i) => (i === data.length - 1 ? 0 : i + 1)),
        5000
      );
      return () => clearInterval(timer);
    }
  }, [data.length]);

  /* ── Trigger text animation once ---------------------------- */
  useEffect(() => {
    const id = requestAnimationFrame(() => setTextVisible(true));
    return () => cancelAnimationFrame(id);
  }, []);

  const slides = data.length > 0 ? data : [{}, {}, {}];

  return (
    <section className="relative w-full">
      {/* 🖼️ Background slider */}
      <div className="relative w-full h-[60vh] max-h-[400px] overflow-hidden">
        {slides.map((item, idx) => (
          <img
            key={item.id || idx}
            src={item.img}
            alt={item.title || "Hero Image"}
            className={`absolute inset-0 w-full h-full object-cover transition-opacity duration-[1500ms] ease-in-out ${idx === currentIndex ? "opacity-100" : "opacity-0"
              }`}
          />
        ))}

        {/* 🔤 Elegant text overlay */}
        <div
          className={`absolute inset-0 flex items-center justify-center bg-black/40 backdrop-blur-[2px] transition-all duration-[2000ms] ease-[cubic-bezier(.25,.8,.25,1)] ${textVisible ? "opacity-100" : "opacity-0 translate-y-10"
            }`}
        >
          <div className="text-center text-white px-4">
            <h1 className="text-4xl md:text-5xl font-extrabold drop-shadow-lg tracking-wide">
              Saya Sedang Ujian Kompre
            </h1>
            <p className="mt-3 text-lg md:text-xl font-light text-gray-200 max-w-2xl mx-auto leading-relaxed">
              Setiap donasi adalah cahaya harapan. Jadilah bagian dari perubahan,
              karena kebahagiaan sejati lahir dari berbagi.
            </p>
          </div>
        </div>
      </div>
    </section>
  );
}
