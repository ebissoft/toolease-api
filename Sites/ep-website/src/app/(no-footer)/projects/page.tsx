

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

const projectPanels = [
  { 
    id: 1, 
    caption: 'Mechanical Projects',
    title: 'Green & Brown Field Project', 
    text_para_1: 'A Greenfield project refers to a venture where a company builds its operations from scratch on undeveloped land. This means there are no existing facilities, infrastructure, or buildings, giving the company the freedom to design and construct everything according to its specific needs and goals.',
    text_para_2: 'In contrast, a Brownfield project involves the redevelopment or improvement of existing facilities or infrastructure. These projects typically take place on sites that were previously developed and may have been used for industrial or commercial purposes.',
    imageUrl: '/images/mechanical-projects/proj-green-brown-field.jpg', 
    alt: 'Green & Brown Field Project'
  },
  { 
    id: 2, 
    caption: 'Mechanical Projects',
    title: 'Supply, Installation and Balance of Plant', 
    text_para_1: 'Supply, Installation, and Balance of Plant involve a comprehensive process ensuring efficient and effective operations. Supply includes procuring high-quality materials and machinery essential for production. Installation entails setting up the equipment, integrating it within the existing infrastructure, and ensuring all systems function correctly.',
    text_para_2: 'Balancing focuses on fine-tuning the plant operations, ensuring all components work harmoniously, maximizing efficiency, and minimizing downtime.',
    imageUrl: '/images/mechanical-projects/proj-bop.jpg',
    alt: 'Supply, Installation and Balance of Plant'
  },
  { 
    id: 3, 
    caption: 'Mechanical Projects',
    title: 'Utility & Process Piping', 
    text_para_1: 'We specialize in the design, fabrication, and installation of industrial utility and process pipelines. Our extensive experience and cutting-edge technology ensure that we deliver solutions that meet the highest standards of quality, safety, and efficiency.',
    text_para_2: 'We serve a diverse range of industries, including oil and gas, chemical processing, food and beverage, pharmaceuticals, and more.',
    imageUrl: '/images/mechanical-projects/proj-utility-pipeline.jpg',
    alt: 'Utility & Process Piping'
  },
  { 
    id: 4, 
    caption: 'Mechanical Projects',
    title: 'Installation Of Boiler', 
    text_para_1: 'We are committed to being your trusted partner in industrial boiler installation and supply. Let us help you power your operations with our reliable and innovative boiler solutions.we specialize in the supply and installation of high-efficiency industrial boilers tailored to meet the unique demands of various industries. ',
    text_para_2: 'With decades of experience and a commitment to quality, we provide solutions that ensure optimal performance, energy efficiency, and compliance with stringent safety standards.',
    imageUrl: '/images/mechanical-projects/proj-boiler-inst.jpg',
    alt: 'Installation Of Boiler'
  },
  { 
    id: 5, 
    caption: 'Mechanical Projects',
    title: 'Pollution Control Equipment', 
    text_para_1: 'Industrial pollution control equipment is essential for minimizing the environmental impact of manufacturing and production processes. These systems are designed to manage and reduce emissions of pollutants such as particulate matter, gases, and chemicals.',
    text_para_2: 'Advanced technologies like biofilters and activated carbon systems enhance efficiency in capturing and neutralizing harmful substances.',
    imageUrl: '/images/mechanical-projects/proj-pollution-control.jpg', 
    alt: 'Pollution Control Equipment'
  },
  { 
    id: 6, 
    caption: 'Mechanical Projects',
    title: 'Mechanical Equipment Fabrication', 
    text_para_1: 'Mechanical equipment fabrication involves the design, creation, and assembly of machinery and components for various industrial applications.',
    text_para_2: '',
    imageUrl: '/images/mechanical-projects/proj-fabrication.jpg', 
    alt: 'Mechanical Equipment Fabrication'
  },
  { 
    id: 7, 
    caption: 'Mechanical Projects',
    title: 'Energy Saving Project', 
    text_para_1: 'An Energy Saving Project aims to enhance energy efficiency and reduce consumption in residential, commercial, and industrial settings.',
    text_para_2: 'By implementing innovative technologies and practices, the project focuses on optimizing energy use, lowering costs, and minimizing environmental impact.',
    imageUrl: '/images/mechanical-projects/proj-energy-saving.jpg', 
    alt: 'Energy Saving Project'
  },
  { 
    id: 8, 
    caption: 'Mechanical Projects',
    title: 'Fire Fighting Equipment', 
    text_para_1: 'Supply and installation of industrial fire fighting instruments involve procuring and setting up advanced fire safety systems.This involves careful planning and integration with the existing infrastructure, ensuring compliance with safety standards and regulations.',
    text_para_2: 'Professional technicians oversee the installation, performing tests and adjustments to guarantee functionality. This comprehensive approach ensures the industrial facility is well-protected against fire hazards, safeguarding both personnel and property.',
    imageUrl: '/images/mechanical-projects/proj-fire-fighting.jpg', 
    alt: 'Fire Fighting Equipment'
  },
];

export default function Project() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState("forward");
  const isForward = direction === "forward";

  const textRefs = useRef<(HTMLDivElement | null)[]>([]);
  const imageRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Handle previous panel
  const goToPrevious = () => {
    setDirection("backward");
    setCurrentIndex((i) => (i === 0 ? projectPanels.length - 1 : i - 1));
  };

  // Handle next panel
  const goToNext = () => {
    setDirection("forward");
    setCurrentIndex((i) => (i === projectPanels.length - 1 ? 0 : i + 1));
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
      {projectPanels.map((panel, index) => {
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
              className={`container-panel-text-dsk pr-4 xl:pr-6 2xl:pr-16 pb-4 xl:pb-6 2xl:pb-12 ${isEven ? 'bg-linear-to-br from-yellow-600 to-gray-300' : 'bg-linear-to-bl from-yellow-800 to-grey-200'} `}
            >
              <p className={`uppercase tracking-widest ${isEven ? 'text-white' : 'text-white'} `}>
                {panel.caption}
              </p>
              <h2 className="text-3xl font-bold mt-12">{panel.title}</h2>
              <p className="mt-6 ">{panel.text_para_1}</p>
              <p className="mt-4 ">{panel.text_para_2}</p>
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

