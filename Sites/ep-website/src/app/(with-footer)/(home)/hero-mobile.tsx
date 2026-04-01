"use client";

import { useState, useEffect, useRef } from "react";
import Image from "next/image";
import Link from "next/link";
import { gsap } from "gsap";
import { useGSAP } from "@gsap/react";

gsap.registerPlugin(useGSAP);

const slides = [
  {
    src: "/images/landing/landing-hero-img-1-mobile.jpg",
    alt: "Hero Image 1",
    titleLine1: "When It Comes To Utility",
    titleLine2: "All Roads Lead To Us",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
  },
  {
    src: "/images/landing/landing-hero-img-2-mobile.jpg",
    alt: "Hero Image 2",
    titleLine1: "Reliable Industrial Project",
    titleLine2: "From Blueprint To Reality",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
  },
  {
    src: "/images/landing/landing-hero-img-3-mobile.jpg",
    alt: "Hero Image 3",
    titleLine1: "Drops Treated With Care",
    titleLine2: "Ensuring The Flow Of Life",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
  },
  {
    src: "/images/landing/landing-hero-img-4-mobile.jpg",
    alt: "Hero Image 4",
    titleLine1: "Nothing Goes To Waste",
    titleLine2: "Fuels Of A Greener Tomorrow",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
  },
];

export default function HeroMobile() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [isHovered, setIsHovered] = useState(false);

  // Refs for animated elements
  const title1Ref = useRef<HTMLHeadingElement>(null);
  const title2Ref = useRef<HTMLHeadingElement>(null);
  const captionRef = useRef<HTMLParagraphElement>(null);
  const contentRef = useRef<HTMLDivElement>(null);

  const currentSlide = slides[currentIndex];

  // Auto-play
  useEffect(() => {
    if (isHovered) return;
    const interval = setInterval(() => {
      setCurrentIndex((i) => (i + 1) % slides.length);
    }, 4000);
    return () => clearInterval(interval);
  }, [isHovered]);

  // GSAP Animation — runs every time currentIndex changes
  useGSAP(() => {
    const elements = [title1Ref.current, title2Ref.current, captionRef.current];

    // Kill any ongoing animations
    gsap.killTweensOf(elements);

    // Reset
    gsap.set(elements, { y: 40, opacity: 0 });

    // Animate in with stagger
    gsap.to(elements, {
      y: 0,
      opacity: 1,
      duration: 0.9,
      ease: "power3.out",
      stagger: 0.15, // title1 → title2 → caption
    });
  }, [currentIndex]); // This is the key!

  const goToSlide = (index: number) => setCurrentIndex(index);

  // Handle previous slide
  const goToPrevious = () => {
    setCurrentIndex((prevIndex) =>
      prevIndex === 0 ? slides.length - 1 : prevIndex - 1
    );
  };

  // Handle next slide
  const goToNext = () => {
    setCurrentIndex((prevIndex) =>
      prevIndex === slides.length - 1 ? 0 : prevIndex + 1
    );
  };

  return (
    <>
      {/* Mobile Version */}
      <section
        className="container-hero"
        onMouseEnter={() => setIsHovered(true)}
        onMouseLeave={() => setIsHovered(false)}
      >
        {/* Background Images */}
        {slides.map((slide, index) => (
          <div
            key={slide.src}
            className={`absolute inset-0 transition-opacity duration-1000 ${index === currentIndex ? "opacity-100" : "opacity-0"
              }`}
          >
            <Image
              src={slide.src}
              alt={slide.alt}
              fill
              className="object-cover"
              priority={index === 0}
              sizes="100vw"
            />
          </div>
        ))}

        {/* Dark overlay for readability */}
        <div className="absolute inset-0 bg-black/40" />

        {/* Content */}
        <div ref={contentRef} className="relative z-10 h-full flex items-center">
          <div className=" w-10/12 mx-auto">
            <div className="flex flex-col max-w-3xl text-white">
              <div className="relative">
                <h1 ref={title1Ref} className="title">
                  {currentSlide.titleLine1}
                </h1>
                <h1 ref={title2Ref} className="title mt-2">
                  {currentSlide.titleLine2}
                </h1>
                <p ref={captionRef} className="mt-8 caption">
                  {currentSlide.caption}
                </p>
              </div>

              <div className="relative">
                <Link href="/about" className="">
                  <button className="mt-16 ">
                    learn More →
                  </button>
                </Link>

                {/* Navigation Buttons */}
                <button
                  onClick={goToPrevious}
                  className="navigation right-12 bottom-0"
                >
                  ←
                </button>

                <button
                  onClick={goToNext}
                  className="navigation right-0 bottom-0"
                >
                  →
                </button>
              </div>
            </div>
          </div>
        </div>



        {/* Dots */}
        <div className="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-3 z-20">
          {slides.map((_, i) => (
            <button
              key={i}
              onClick={() => goToSlide(i)}
              className={`dot transition-all duration-300 ${i === currentIndex
                  ? "w-12 h-3 bg-white rounded-full"
                  : "w-3 h-3 bg-white/50 rounded-full hover:bg-white/80"
                }`}
              aria-label={`Slide ${i + 1}`}
            />
          ))}
        </div>
      </section>

    </>
  );
}