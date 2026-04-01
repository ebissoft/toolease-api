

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

const maintenancePanels = [
  { 
    id: 1,
    caption: "Maintenance Solutions",
    title: "",
    text_para_1: ".",
    text_para_2: "",
    imageUrl: "/images/water/.jpg",
    alt: ""
  },
  { 
    id: 2,
    caption: "Maintenance Solutions",
    title: "",
    text_para_1: "",
    text_para_2: "",
    imageUrl: "/images/water/.jpg",
    alt: ""
  },
  {
    id: 3,
    caption: "Maintenance Solutions",
    title: "",
    text_para_1: "",
    text_para_2: " ",
    imageUrl: "/images/water/.jpg",
    alt: ""    
  },
  {
    id: 4,
    caption: "Maintenance Solutions",
    title: "",
    text_para_1: "",
    imageUrl: "/images/water/.jpg",
    alt: ""    
  },
]

export default function Maintenance() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [direction, setDirection] = useState("forward");
  const isForward = direction === "forward";

  const textRefs = useRef<(HTMLDivElement | null)[]>([]);
  const imageRefs = useRef<(HTMLDivElement | null)[]>([]);

  // Handle previous panel
  const goToPrevious = () => {
    setDirection("backward");
    setCurrentIndex((i) => (i === 0 ? maintenancePanels.length - 1 : i - 1));
  };

  // Handle next panel
  const goToNext = () => {
    setDirection("forward");
    setCurrentIndex((i) => (i === maintenancePanels.length - 1 ? 0 : i + 1));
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
    <div className="relative h-[calc(100dvh-6rem)] top-20 overflow-hidden bg-secondary">
      <div className="absolute w-1/4 h-60 mx-auto top-1/2 left-0 right-0 transform -translate-y-1/2 flex flex-col justify-center items-center border border-accent">
        <h1 className="font-bold text-3xl">&#10071;</h1>
        <p className="caption mt-8">Content Not Available</p>
        <p className="para-text">Please provide content.</p>
      </div>
    </div>
    // <div className="">
    //   {maintenancePanels.map((panel, index) => {
    //     const isEven = index % 2 === 0;
    //     return (
    //       <div
    //         key={panel.id}
    //         className={`container-panel-dsk transition-opacity duration-600 z-10 ${
    //           index === currentIndex ? "opacity-100 pointer-events-auto" : "opacity-0 pointer-events-none"
    //         } flex`}
    //       >
    //         {/* TEXT PANEL */}
    //         <div
    //           ref={(el) => {
    //             textRefs.current[index] = el;
    //           }}
    //           className={`container-panel-text-dsk pr-4 xl:pr-6 2xl:pr-16 pb-4 xl:pb-6 2xl:pb-12 ${isEven ? 'bg-linear-to-bl from-blue-800 to-blue-50' : 'bg-linear-to-br from-blue-900 to-blue-200'} `}
    //         >
    //           <p className={`uppercase tracking-widest ${isEven ? 'text-white' : 'text-white'} `}>
    //             {panel.caption}
    //           </p>
    //           <h2 className="text-3xl font-bold mt-12">{panel.title}</h2>
    //           <p className="mt-6 opacity-80">{panel.text_para_1}</p>
    //           <p className="mt-4 opacity-80">{panel.text_para_2}</p>
    //         </div>

    //         {/* IMAGE PANEL */}
    //         <div
    //           ref={(el) => {
    //             imageRefs.current[index] = el;
    //           }}
    //           className="container-panel-img-dsk"
    //         >
    //           <Image
    //             src={panel.imageUrl}
    //             alt={panel.alt}
    //             fill
    //             className="object-cover"
    //           />
    //         </div>
    //       </div>
    //     );
    //   })}
    // </div>
  );
}

