"use client"

import { useRef } from 'react'
import Image from 'next/image';
import { gsap } from 'gsap';
import { useGSAP } from '@gsap/react';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

import img_stat from "../../../../public/images/landing/ep-statistics.png"

const Statistics = () => {
    const containerRef = useRef<HTMLDivElement>(null);

    useGSAP(() => {
      const tl = gsap.timeline({
        scrollTrigger: {
          trigger: containerRef.current,
          start: "top 60%",
          once: true,
        }
      });

      tl.fromTo(
        ".hero-img",
      { x: -200, opacity: 0, scale: 0.9 },
      { x: 0, opacity: 1, scale: 1, duration: 1, ease: "power3.out" },
      )
    .fromTo(
      ".container-stat",
      { x: 100, opacity: 0, scale: 0.8 },
      { x: 0, opacity: 1, scale: 1, duration: 1.2, ease: "power3.out" },
      "-=1"
    )
    .fromTo(
      ".manpower",
      {y: 100, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5},
    )
    .fromTo(
      ".operating-hour",
      {y: 100, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5},
    )
    .fromTo(
      ".customer",
      {y: 100, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5},
    )
    .fromTo(
      ".location",
      {y: 100, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5},
    )
    }, {scope: containerRef});

  return (
    <>
      <div ref={containerRef} className="relative w-full h-screen bg-background">
        <Image
          src={img_stat}
          alt="statics"
          width="1140"
          height="600"
          className="hero-img absolute top-1/2 -translate-y-1/2 border border-border"
        />

        <div className="container-stat absolute w-1/3 top-1/2 -translate-y-1/2 lg:left-[60%] 2xl:left-[50%] px-8 lg:py-8 2xl:py-12 bg-background shadow-2xl z-10 flex flex-col">
          <p className="section-hdr">Energy Plus Statistics</p>
          <p className="caption text-foreground/70">A team of trained and skilled manpower with right blend of experience and youth has made us trusted partner of many leading brands in India.</p>

          <div className="manpower relative w-full border-b border-gray-300 flex justify-between items-center lg:mt-6 2xl:mt-8">
            <p className="caption">MANPOWER</p>
            <p className="text-accent">550</p>

            <div className="absolute left-0 -bottom-px w-[90%] h-2 flex items-center z-10 border-b border-r border-border-primary"></div>
          </div>

          <div className="operating-hour relative w-full border-b border-gray-300 flex justify-between lg:mt-6 2xl:mt-8">
            <p className="caption">OPERATING HOURS (in lakh)</p>
            <p className="text-accent">400</p>

            <div className="absolute left-0 -bottom-px w-[67%] h-2 flex items-center z-10 border-b border-r border-border-primary"></div>
          </div>

          <div className="customer relative w-full border-b border-gray-300 flex justify-between lg:mt-6 2xl:mt-8">
            <p className="caption">SATISFIED CUSTOMER</p>
            <p className="text-accent">300</p>

            <div className="absolute left-0 -bottom-px w-[55%] h-2 flex items-center z-10 border-b border-r border-border-primary"></div>
          </div>

          <div className="location relative w-full border-b border-gray-300 flex justify-between lg:mt-6 2xl:mt-8">
            <p className="caption">LOCATION</p>
            <p className="text-accent">30</p>

            <div className="absolute left-0 -bottom-px w-[20%] h-2 flex items-center z-10 border-b border-r border-border-primary"></div>
          </div>
        </div>
      </div>
    </>
  )
}

export default Statistics