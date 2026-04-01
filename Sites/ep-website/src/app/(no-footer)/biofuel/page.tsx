

"use client"

import React, { useState, useEffect, useRef } from 'react'
import Image from "next/image";
import Link from "next/link";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import {useGSAP} from "@gsap/react";
import ReactLenis from 'lenis/react';

gsap.registerPlugin(ScrollTrigger, useGSAP);

// Debounce for wheel scroll
function debounce(func: Function, delay: number) {
  let timeout: any;
  return (...args: any[]) => {
    if (timeout) return;
    timeout = setTimeout(() => {
      timeout = null;
    }, delay);
    func(...args);
  };
}

const biofuelPanels = [
  { 
    id: 1,
    caption: "Biomass Briquette",
    title: "Why Biomass Briquette",
    text_para_1: "India, a signatory of Kyoto protocol 2002, is committed to reduce carbon emission and become carbon neutral by year 2050 to fight global warming. During the recent G20 summit, the primary focus was on tackling global warming. The G20 nations have set a goal to triple the world’s renewable energy capacity by 2030 and expedite efforts to phase out the use of fossil fuels.",
    text_para_2: "As fossil fuel remains the primary source of carbon emission in the globe, Energy plus has come forward to do its part in this mission by providing clean green carbon neutral fuel to the industry.",
    imageUrl: "/images/biofuel/Biomass-Wood-Briquettes.jpg",
    alt: "Why Biomass Briquette"
  },
  { 
    id: 2,
    caption: "Biomass Briquette",
    title: "Our Mission and Goal",
    text_para_1: "With an objective to provide industries an alternate to fossil fuel at afordable price to reduce the menace of CO2 emission, Energy plus group has established a manufacturing plant at the outskirt of Kolkata to manufacture &apos;Clean Green Biomass Briquette&apos;, a carbon neutral renewable fuel from agricultural and forestry waste. ",
    text_para_2: "Our mission is to promote the use of biomass briquette as a sustainable and eco-friendly alternative to conventional fossil fuels, thereby contributing to a cleaner and healthier environment. We are committed to innovation, quality, and customer satisfaction, striving to meet the diverse energy needs of our clients while minimizing environmental impact.",
    imageUrl: "/images/biofuel/biomass-briquette-factory.jpg",
    alt: "Energy Plus Biomass Briquette Factory"
  },
  {
    id: 3,
    caption: "Biomass Briquette",
    title: "Our Product",
    text_para_1: "Our biomass briquettes are manufactured using high-quality 100% agro waste, ensuring a sustainable and eco-friendly fuel source. With a low moisture content of less than 10%, our briquettes offer superior combustion efficiency and energy output. ",
    text_para_2: "Each briquette is precisely sized at 90 mm, making them easy to handle and suitable for various industrial applications. With a gross calorific value (GCV) exceeding 4000 kcal/kg, our biomass briquettes provide a reliable and cost-effective alternative to traditional fossil fuels, helping industries reduce their carbon footprint while maintaining optimal performance.",
    imageUrl: "/images/biofuel/biomass-briquette-raw-material.jpg",
    alt: "Energy Plus Biomass Briquette"    
  },
]

export default function Biofuel() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState("forward");
  const isForward = direction === "forward";

  const textRefs = useRef<(HTMLDivElement | null)[]>([]);
  const imageRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Handle previous panel
  const goToPrevious = () => {
    setDirection("backward");
    setCurrentIndex((i) => (i === 0 ? biofuelPanels.length - 1 : i - 1));
  };

  // Handle next panel
  const goToNext = () => {
    setDirection("forward");
    setCurrentIndex((i) => (i === biofuelPanels.length - 1 ? 0 : i + 1));
  };

  const handleScroll = debounce((e: WheelEvent) => {
    if (e.deltaY > 0) goToNext();
    else goToPrevious();
  }, 900);

  useEffect(() => {
    window.addEventListener("wheel", handleScroll, { passive: false });
    return () => window.removeEventListener("wheel", handleScroll);
  }, []);

  useEffect(() => {
    const textRef = textRefs.current[currentIndex];
    const imageRef = imageRefs.current[currentIndex];

    if (textRef) {
      gsap.fromTo(
        textRef,
        isForward ? { y: -400, opacity: 0 } : { y: 400, opacity: 0 },
        { y: 1, opacity: 1, duration: 1.5, ease: "power3.out" }
      );
    }

    if (imageRef) {
      gsap.fromTo(
        imageRef,
        isForward ? { y: 400, opacity: 0 } : { y: -400, opacity: 0 },
        { y: 0, opacity: 1, duration: 1.5, ease: "power3.out" }
      );
    }
  }, [currentIndex, direction, isForward]);

  // const goToPanel = (index: number) => setCurrentIndex(index);

  return (
    <div className="bg-black">
      {biofuelPanels.map((panel, index) => {
        const isEven = index % 2 === 0;
        return (
          <div
            key={panel.id}
            className={`container-panel-dsk transition-opacity duration-600 z-10 ${
              index === currentIndex ? "opacity-100 pointer-events-auto" : "opacity-0 pointer-events-none"
            } flex`}
          >
            {/* TEXT PANEL */}
            <div
              ref={(el) => {
                textRefs.current[index] = el;
              }}
              className={`container-panel-text-dsk pr-4 xl:pr-6 2xl:pr-16 pb-4 xl:pb-6 2xl:pb-12 ${isEven ? 'bg-linear-to-br from-green-700 to-green-50' : 'bg-linear-to-bl from-green-900 to-green-100'} `}
            >
              <p className={`uppercase tracking-widest ${isEven ? 'text-white' : 'text-white'} `}>
                {panel.caption}
              </p>
              <h2 className="text-3xl font-bold mt-12">{panel.title}</h2>
              <p className="mt-6 opacity-80">{panel.text_para_1}</p>
              <p className="mt-4 opacity-80">{panel.text_para_2}</p>
            </div>

            {/* IMAGE PANEL */}
            <div
              ref={(el) => {
                imageRefs.current[index] = el;
              }}
              className="container-panel-img-dsk"
            >
              <Image
                src={panel.imageUrl}
                alt={panel.alt}
                fill
                className="object-cover"
              />
            </div>
          </div>
        );
      })}
    </div>
  );
}

