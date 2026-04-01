"use client";

import { useState, useRef } from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useGSAP } from '@gsap/react';

import BtnText from '../../../components/ui/btn-text';

gsap.registerPlugin(ScrollTrigger);

interface Service {
  id: number;
  imageUrl: string;
  alt: string;
  hdr: string;
  txt: string;
  ref: string;
}

const services: Service[] = [
  {
    id: 1, imageUrl: '/images/landing/landing-whatwedo-forbes-marshall-dsg-boiler.jpg', alt: 'Slide 1',
    hdr: 'Boiler Installation',
    txt: 'Leading organizations in eastern India engaged in quality installation and erection of both IBR and non IBR boiler.',
    ref: '/boiler-installation'
  },
  {
    id: 2,
    imageUrl: '/images/landing/landing-whatwedo-boiler-piping.jpg',
    alt: 'Slide 2',
    hdr: 'Boiler Piping',
    txt: 'We design, fabricate and supply a qualitative array of pipeline erection, both IBR and non IBR.',
    ref: '/boiler-piping'
  },
  {
    id: 3,
    imageUrl: '/images/landing/landing-whatwedo-industrial-chimney.jpg',
    alt: 'Slide 3',
    hdr: 'Industrial Chimney',
    txt: 'We are one of the leading supplier of industrial chimney required for boiler, furnace and generator.',
    ref: '/industrial-chimney'
  },
  {
    id: 4,
    imageUrl: '/images/landing/landing-whatwedo-boiler-operation.jpg',
    alt: 'Slide 4',
    hdr: 'Boiler Operation',
    txt: 'Over 16 years, Energy plus is the leading brand providing services related to boiler operation & maintenance.',
    ref: '/boiler-operation'
  },
  {
    id: 5,
    imageUrl: '/images/landing/landing-whatwedo-boiler-overhauling.jpg',
    alt: 'Slide 5',
    hdr: 'Boiler Overhauling',
    txt: 'We take adequate measures to service to preserve and prevent any kind of operational hazards.',
    ref: '/boiler-overhauling'
  },
  {
    id: 6,
    imageUrl: '/images/landing/landing-whatwedo-wtp-installation.jpg',
    alt: 'Slide 6',
    hdr: 'WTP Installation',
    txt: 'Energy plus offers WTP and ETP plants along with RO plant, Softener, Dm plant.',
    ref: '/wtp-installation'
  },
  {
    id: 7,
    imageUrl: '/images/landing/landing-whatwedo-wtp-operation.jpg',
    alt: 'Slide 7',
    hdr: 'WTP Operation',
    txt: 'We operate and maintain Water Treatment Plants (WTP), Waste Water treatment Plant (ETP/STP), RO/DM.',
    ref: '/wtp-operation'
  },
  {
    id: 8,
    imageUrl: '/images/landing/landing-whatwedo-hvac-operation.jpg',
    alt: 'Slide 8',
    hdr: 'HVAC Operation',
    txt: 'Regular maintenance of AHU. Operation and maintenance of the ac unit, plant, and electrical points.',
    ref: '/hvac-operation'
  },
];

export default function WhatWeDo() {
  const sectionRef = useRef<HTMLDivElement>(null);
  const [currentIndex, setCurrentIndex] = useState(0);

  const goToPrevious = () => {
    setCurrentIndex((prev) => (prev === 0 ? services.length - 1 : prev - 1));
  };

  const goToNext = () => {
    setCurrentIndex((prev) => (prev === services.length - 1 ? 0 : prev + 1));
  };

  // GSAP Animation - Only runs once when section enters viewport
  useGSAP(() => {
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: sectionRef.current,
        start: "top 60%",
        once: true, // animate only once
        // markers: true,
      }
    });

    // Animate the entire section container
    tl.fromTo(
      ".whatwedo-main",
      { opacity: 0, y: 100 },
      { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" }
    )
      .fromTo(
        ".description-box",
        { x: -100, opacity: 0 },
        { x: 0, opacity: 1, duration: 1, ease: "power3.out" },
        "-=0.8"
      )
      .fromTo(
        ".service-image",
        { x: 100, opacity: 0, scale: 0.9 },
        { x: 0, opacity: 1, scale: 1, duration: 1.2, ease: "power3.out" },
        "-=1"
      )
      .fromTo(
        ".nav-arrow",
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.8, stagger: 0.2 },
        "-=0.6"
      );

  }, { scope: sectionRef });

  const currentService = services[currentIndex];

  return (
    <section ref={sectionRef} className="relative h-[calc(100dvh-6rem)] overflow-hidden ">
      <div className="absolute top-1/2 -translate-y-1/2 left-0 w-full">
        <div className="whatwedo-main relative w-full"> {/* GSAP targets this */}
          {/* Fixed Description (Left Side) */}
          <div className="description-box absolute left-[8.33%] top-1/2 -translate-y-1/2 opacity-0 flex gap-0">
            {/* General Description */}
            <div className="w-4/12  bg-secondary p-12 shadow-2xl">
              <h2 className="section-hdr">What We Do</h2>
              <p className="caption text-foreground/80 mt-6">
                Energy Plus contributes towards every utility equipment like Boiler, Chiller, Air Compressor, DG Set, Cooling Tower, HVAC, AHU, ETP/STP/WTP under a single roof.
              </p>

              {/* Navigation Arrows */}
              <div className="flex gap-6 mt-12">
                <button
                  onClick={goToPrevious}
                  className="nav-arrow rect-black text-4xl hover:bg-black/90 transition"
                  aria-label="Previous service"
                >
                  ←
                </button>
                <button
                  onClick={goToNext}
                  className="nav-arrow rect-red text-4xl hover:bg-red-600 transition"
                  aria-label="Next service"
                >
                  →
                </button>
              </div>
            </div>

            {/* Dynamic Service Card (Right Side) */}
            <div className="w-3/12 bg-white shadow-2xl p-8 flex flex-col justify-center">
              <h3 className="text-2xl font-bold text-foreground caption-image">
                {currentService.hdr}
              </h3>
              <p className="text-foreground/80 my-6 caption leading-relaxed">
                {currentService.txt}
              </p>
              <Link
                href={currentService.ref}
                className="inline-block"
              >
                <BtnText caption="Learn More" />
              </Link>
            </div>
          </div>

          {/* Full-width Image Background */}
          <div className="service-image absolute top-1/2 -translate-y-1/2 right-0 w-7/12 -z-10 opacity-0 overflow-hidden flex justify-end">
            <Image
              src={currentService.imageUrl}
              alt={currentService.alt}
              width={800}
              height={800}
              sizes="(max-width: 768px) 90vw, (max-width: 1366px) 500px, 800px"
              style={{
                maxWidth: "100%",
                height: "auto",
              }}
              priority
            />
          </div>

          {/* Optional: Dots Indicator */}
          {/* <div className="flex justify-center gap-3 mt-12">
            {services.map((_, idx) => (
              <button
                key={idx}
                onClick={() => setCurrentIndex(idx)}
                className={`w-3 h-3 rounded-full transition-all ${
                  idx === currentIndex ? 'bg-accent w-12' : 'bg-foreground/30'
                }`}
              />
            ))}
          </div> */}
        </div>
      </div>

    </section>
  );
}