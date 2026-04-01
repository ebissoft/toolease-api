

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

const utilityPanels = [
  { 
    id: 1,
    caption: "Utility Operation and Maintenance Solutions",
    title: "Boiler Overhauling and Annual Maintenance",
    text_para_1: "Our boiler overhauling services include thorough inspections, cleaning, and repairs of all critical components. We meticulously assess the boiler&apos;s condition, replace worn parts, and optimize settings to restore optimal functionality.",
    text_para_2: "Regular maintenance is essential to ensure the longevity and efficiency of your boiler systems. Our annual maintenance programs are designed to prevent breakdowns, enhance performance, and ensure compliance with safety standards.",
    imageUrl: "/images/onm/utility-boiler-overhauling.jpg",
    alt: "Boiler Overhauling and Annual Maintenance"
  },
  { 
    id: 2,
    caption: "Utility Operation and Maintenance Solutions",
    title: "Boiler Operation",
    text_para_1: "team of certified technicians ensures that your boiler runs smoothly by monitoring key parameters, adjusting controls, and performing regular inspections. We focus on optimizing fuel efficiency, maintaining ideal pressure levels, and ensuring proper ventilation to prevent hazardous conditions.",
    text_para_2: "Understanding the unique requirements of various industries, we customize our boiler operation services to meet specific needs, whether for industrial, commercial, or residential applications. By adhering to strict safety standards and best practices, we ensure the reliability and efficiency of your boiler system, helping you avoid downtime and reduce operational costs.",
    imageUrl: "/images/onm/utility-boiler-operation.jpg",
    alt: "Boiler Operation"
  },
  {
    id: 3,
    caption: "Utility Operation and Maintenance Solutions",
    title: "Boiler Tube Replacement & Repair ",
    text_para_1: "Our Boiler Tube Replacement & Repair services ensure the longevity and efficiency of your boiler system. We specialize in identifying and addressing issues such as tube leaks, corrosion, and wear. Our skilled technicians use advanced techniques and high-quality materials to replace or repair boiler tubes, restoring optimal performance and safety. Our skilled technicians use state-of-the-art equipment to perform precise repairs and replacements, minimizing downtime and maximizing performance.",
    text_para_2: "We adhere to industry standards and safety protocols to ensure that all work is completed to the highest quality. Whether it&apos;s a routine maintenance task or an emergency repair, we are committed to providing reliable and efficient boiler tube services that keep your operations running smoothly.",
    imageUrl: "/images/onm/utility-boiler-tube.jpg",
    alt: "Boiler Tube Replacement & Repair"    
  },
  {
    id: 4,
    caption: "Utility Operation and Maintenance Solutions",
    title: "Electrical Equipment & Instruments",
    text_para_1: "To ensure the reliability and efficiency of your industrial operations with our expert services in the operation and maintenance of electrical equipment and instruments. Our skilled technicians handle everything from routine inspections and preventive maintenance to troubleshooting and repairs, ensuring minimal downtime and optimal performance. We service a wide range of equipment, including motors, generators, control panels, and instrumentation.",
    text_para_2: "Regular maintenance is crucial to prevent unexpected failures and extend the lifespan of your electrical assets. We adhere to industry best practices and safety standards, providing you with peace of mind and confidence in your operations.",
    imageUrl: "/images/onm/utility-electrical.jpg",
    alt: "Electrical Equipment & Instruments"    
  },
  {
    id: 5,
    caption: "Utility Operation and Maintenance Solutions",
    title: "Industrial Chiller Plant and Cooling Towers",
    text_para_1: "Maximize efficiency and reliability with our Industrial Chiller Plant and Cooling Towers services. We offer comprehensive solutions for the design, installation, maintenance, and repair of chiller plants and cooling towers, ensuring optimal performance and energy savings. ",
    text_para_2: "Our team of experts conducts regular inspections, preventive maintenance, and prompt repairs to keep your systems running smoothly. We specialize in addressing common issues such as scaling, corrosion, and refrigerant leaks, helping to extend the lifespan of your equipment and reduce operational costs.",
    imageUrl: "/images/onm/utility-chiller.jpg",
    alt: "Industrial Chiller Plant and Cooling Towers"    
  },
  { 
    id: 6,
    caption: "Utility Operation and Maintenance Solutions",
    title: "HVAC Systems",
    text_para_1: "We ensure your HVAC systems run efficiently and reliably with our expert operation and maintenance services. Our skilled technicians provide comprehensive care, including regular inspections, cleaning, and servicing of all components. ",
    text_para_2: "We focus on optimizing system performance, improving energy efficiency, and extending equipment lifespan. Our services include filter replacements, duct cleaning, thermostat calibration and etc.",
    imageUrl: "/images/onm/utility-hvac.jpg",
    alt: "HVAC Systems"
}
]

export default function Utility() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState("forward");
  const isForward = direction === "forward";

  const textRefs = useRef<(HTMLDivElement | null)[]>([]);
  const imageRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Handle previous panel
  const goToPrevious = () => {
    setDirection("backward");
    setCurrentIndex((i) => (i === 0 ? utilityPanels.length - 1 : i - 1));
  };

  // Handle next panel
  const goToNext = () => {
    setDirection("forward");
    setCurrentIndex((i) => (i === utilityPanels.length - 1 ? 0 : i + 1));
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
      {utilityPanels.map((panel, index) => {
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
              className={`container-panel-text-dsk pr-4 xl:pr-6 2xl:pr-16 pb-4 xl:pb-6 2xl:pb-12 ${isEven ? 'container-panel-text-dsk-even' : 'bg-linear-to-br from-rose-600 to-amber-50'} `}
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

