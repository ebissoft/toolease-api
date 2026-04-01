

"use client"

import React, { useState, useEffect, useRef } from 'react'
import Image from "next/image";
import Link from "next/link";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import {useGSAP} from "@gsap/react";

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

const waterPanels = [
  { 
    id: 1,
    caption: "Water Management Solutions",
    title: "Water Treatment Plants",
    text_para_1: "At Energy Plus, we understand the importance of clean and safe water for your health, well-being, and the environment. We are dedicated to providing top-quality water treatment solutions tailored to meet your specific needs.",
    text_para_2: " Our team of experienced professionals utilizes advanced technologies and industry best practices to design, install, and maintain water treatment systems that effectively remove contaminants, improve water quality, and ensure compliance with regulatory standards. Whether you require residential, commercial, or industrial water treatment services, we are committed to delivering reliable and efficient solutions that exceed your expectations.",
    imageUrl: "/images/water/water-plant.jpg",
    alt: "Water Treatment Plants"
  },
  { 
    id: 2,
    caption: "Water Management Solutions",
    title: "Waste Water Treatment",
    text_para_1: "Proper treatment of waste water prevents the spread of diseases and protects aquatic ecosystems. Secondly, it allows for the recycling and reuse of water, which is crucial in areas facing water scarcity. Treated waste water can be used for irrigation and industrial processes. Additionally, effective waste water treatment helps in complying with regulatory standards, avoiding legal penalties, and promoting sustainable development.",
    text_para_2: "At Energy Plus, we provide comprehensive waste water treatment solutions that are tailored to meet the specific needs of our clients. Our team of experts utilizes advanced technologies and industry best practices to design, install, and maintain efficient waste water treatment systems. We are committed to delivering reliable and sustainable solutions that protect public health and the envirwaterent.",
    imageUrl: "/images/water/waste-water-treatment.jpg",
    alt: "Waste Water Treatment"
  },
  {
    id: 3,
    caption: "Water Management Solutions",
    title: "Water Treatment Chemicals",
    text_para_1: "Water treatment chemicals are used to remove impurities and contaminants from water, making it safe for various applications. These chemicals can be categorized into various types, such as coagulants, flocculants, disinfectants, corrosion inhibitors, and pH adjusters.",
    text_para_2: " At Energy Plus, we provide high-quality water treatment chemicals that are specifically formulated to meet the unique needs of our clients. Our team of experts works closely with customers to understand their requirements and recommend the most suitable chemicals for their water treatment processes. We are committed to delivering reliable and effective solutions that ensure the safety and quality of water for various applications.",
    imageUrl: "/images/water/water-treatment-chemicals.jpg",
    alt: "Water Treatment Chemicals"    
  },
  {
    id: 4,
    caption: "Water Management Solutions",
    title: "WTP Overhauling and Service",
    text_para_1: "Ensure the optimal performance and longevity of your Water Treatment Plant (WTP) with our comprehensive overhauling and service solutions. Our team of skilled technicians specializes in inspecting, repairing, and upgrading various components of WTPs, including pumps, filters, membranes, and control systems.",
    text_para_2: "We conduct thorough assessments to identify potential issues and implement preventive maintenance strategies to minimize downtime and enhance efficiency. Our services include equipment calibration, system optimization, and replacement of worn-out parts, ensuring that your WTP operates at peak performance and meets regulatory standards.",
    imageUrl: "/images/water/wtp-overhauling.jpg",
    alt: "WTP Overhauling and Service"    
  },
  {
    id: 5,
    caption: "Water Management Solutions",
    title: "Spares and Utility Water Management Services",
    text_para_1: "At Energy Plus, we offer a comprehensive range of water treatment plant spares and resins to meet your operational needs with utmost efficiency and reliability. Our extensive inventory includes high-quality components such as filters, membranes, pumps, valves, and control systems, all sourced from reputable manufacturers. ",
    text_para_2: "We understand the critical role that spares play in maintaining the performance and longevity of your water treatment systems. Our team of experts is dedicated to providing prompt and efficient service, ensuring that you have access to the right spares when you need them most. Additionally, we offer utility water management services to optimize your water usage and enhance overall system efficiency.",
    imageUrl: "/images/water/water-management-spares.jpg",
    alt: "wtp spares"    
  },
]

export default function Water() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState("forward");
  const isForward = direction === "forward";

  const textRefs = useRef<(HTMLDivElement | null)[]>([]);
  const imageRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Handle previous panel
  const goToPrevious = () => {
    setDirection("backward");
    setCurrentIndex((i) => (i === 0 ? waterPanels.length - 1 : i - 1));
  };

  // Handle next panel
  const goToNext = () => {
    setDirection("forward");
    setCurrentIndex((i) => (i === waterPanels.length - 1 ? 0 : i + 1));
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
    <div className="">
      {waterPanels.map((panel, index) => {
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
              className={`container-panel-text-dsk pr-4 xl:pr-6 2xl:pr-16 pb-4 xl:pb-6 2xl:pb-12 ${isEven ? 'bg-linear-to-bl from-blue-800 to-blue-50' : 'bg-linear-to-br from-blue-900 to-blue-200'} `}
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

