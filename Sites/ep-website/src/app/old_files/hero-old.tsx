"use client";

import { useState, useEffect, useRef } from "react";
import Image from "next/image";
import Link from "next/link";
import { gsap } from 'gsap';
import {useGSAP} from "@gsap/react";

interface Slide {
  src: string;
  alt: string;
  title_line_1: string;
  title_line_2: string;
  caption: string;
}

const slides: Slide[] = [
  {
    src: "/images/landing/landing-hero-img-1.jpg",
    alt: "Hero Image 1",
    title_line_1: "When It Comes To Utility ",
    title_line_2: "All Roads Lead To Us",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ",
  },
  {
    src: "/images/landing/landing-hero-img-2.jpg",
    alt: "Hero Image 2",
    title_line_1: "Reliable Industrial Project ",
    title_line_2: "From Blueprint To Reality",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ",
  },
  {
    src: "/images/landing/landing-hero-img-3.jpg",
    alt: "Hero Image 3",
    title_line_1: "Drops Treated With Care ",
    title_line_2: "Ensuring The Flow Of Life",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ",
  },
  {
    src: "/images/landing/landing-hero-img-4.jpg",
    alt: "Hero Image 4",
    title_line_1: "Nothing Goes To Waste ",
    title_line_2: "Fuels Of A Greener Tomorrow",
    caption: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. ",
  },
]

export default function Hero() {
  const titleRef_1 = useRef<HTMLDivElement>(null);
  const titleRef_2 = useRef<HTMLDivElement>(null);
  const captionRef = useRef<HTMLDivElement>(null);

  const [currentIndex, setCurrentIndex] = useState(0);
  const [isHovered, setIsHovered] = useState(false);

  // Auto-slide effect
  useEffect(() => {
    const interval = setInterval(() => {
      if (!isHovered) {
        setCurrentIndex((prevIndex) =>
          prevIndex === slides.length - 1 ? 0 : prevIndex + 1
        );
      }
    }, 3000); // Slide every 3 seconds

    return () => clearInterval(interval);
  }, [isHovered]);

  // Animate Title and Caption
  useEffect(() => {
    // Check if both elements are available in the DOM
    if (titleRef_1.current && titleRef_2.current && captionRef.current) {

      // 1. Set the initial state (hidden)
      // Use gsap.set for instant property changes
      gsap.set([titleRef_1.current, titleRef_2.current, captionRef.current], {
        y: 20, // Start 20px below their final position
        opacity: 0, // Fully transparent
      });

      // 2. Create a GSAP Timeline
      // Timelines allow you to sequence multiple animations
      const tl = gsap.timeline({ defaults: { duration: 0.8, ease: "power3.out" } });

      // 3. Add the title animation
      tl.to(titleRef_1.current, {
        y: 0, // Move to final y position
        opacity: 1, // Fade in
      })

        .to(titleRef_2.current, {
          y: 0, 
          opacity: 1, 
        })
          
        // 4. Add the caption animation (this runs immediately after the title animation finishes)
        .to(captionRef.current, {
          y: 0,
          opacity: 1,
        });

      // Optional: Clean up the timeline when the component unmounts
      return () => {
        tl.kill();
      };
    }
  }, []);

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
    <div
      className="relative w-screen overflow-hidden"
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
    >
      <div className="container-hero "> {/* Adjust height as needed */}
        {slides.map((slide, index) => (
          <div
            key={index}
            className={`absolute top-0 left-0 w-full h-full transition-opacity duration-500 ${index === currentIndex ? "opacity-100" : "opacity-0"
              }`}
          >
            <Image
              src={slide.src}
              alt={slide.alt}
              fill
              className="object-cover "
              priority={index === 0}
            />
            {/* Caption Overlay */}
            <div className={`max-w-1/2 absolute top-1/2 -translate-y-1/2 left-28 bg-transparent transition-opacity duration-500 
              }`}>
              <p ref={titleRef_1} className="title text-left text-white">{slide.title_line_1}</p>
              <p ref={titleRef_2} className="title text-left text-white">{slide.title_line_2}</p>
              <p className="caption text-left text-white pr-8">{slide.caption}</p>
              <Link href="#">
                <button className="hero mt-10"><span>Learn More &rarr;</span></button>
              </Link>
            </div>
          </div>
        ))}
      </div>

      {/* Navigation Buttons */}
      <button
        onClick={goToPrevious}
        className="navigation absolute left-2 top-1/2 -translate-y-1/2 rounded-full transition-colors"
      >
        <span className="navigation">←</span>
      </button>

      <button
        onClick={goToNext}
        className="navigation absolute right-2 top-1/2 -translate-y-1/2 rounded-full transition-colors"
      >
        <span className="navigation">→</span>
      </button>



      {/* Indicators */}
      <div className="absolute bottom-16 left-1/2 -translate-x-1/2 flex space-x-2">
        {slides.map((_, index) => (
          <button
            key={index}
            onClick={() => setCurrentIndex(index)}
            className={`w-3 h-3 rounded-full transition-colors ${index === currentIndex ? "bg-white" : "bg-white/50"
              }`}
          />
        ))}
      </div>
    </div>
  );
}