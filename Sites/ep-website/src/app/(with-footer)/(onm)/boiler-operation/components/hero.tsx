"use client";

import { useRef } from "react";
import Image from "next/image";
import { gsap } from "gsap";
import {useGSAP} from "@gsap/react";
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(useGSAP, ScrollTrigger);

const heroElements = [
  {
    eyebrow: "Boiler Operation and Maintenance",
    titleLine1: "All Boiler Related Services",
    titleLine2: "Under One Roof ",
    caption:
      "Over 18 years, Energy Plus is the leading brand providing mechanical services related to Boiler Operation & Maintenance. We are 1st Class IBR approved boiler operation and maintenance services provider for optimal performance and safety.",
    description:
      "Boiler Operation and Maintenance (O&M) focuses on ensuring the safety, reliability, and thermal efficiency of the system through rigorous daily monitoring and scheduled preventative tasks.",
    src: "/images/onm/boiler/boiler-operation-hero.jpg",
    alt: "Boiler Operation and maintenance",
  }
]

export default function Hero() {
  const heroContainerRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    const tl = gsap.timeline();
    tl.fromTo(
      ".hero-img",
      { x: 100, opacity: 0 },
      { x: 0, opacity: 1, duration: 1, ease: "power2.out" }
    )
    .fromTo(
      ".hero-text",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1.5, ease: 'power3.out' },
      "-=1"
    );
  }, { scope: heroContainerRef });

  return (
    <>
      {/* MOBILE & TAB */}
      <div className="md:hidden">
        <div className="hero-img w-full ">
          <Image
            src={heroElements[0].src}
            alt={heroElements[0].alt}
            width={960}
            height={1080}
            className="object-cover"
          />
        </div>
      </div>

      {/* WIDTH >= 1024 */}
      <div className="hidden md:block">
        <div ref={heroContainerRef} className="container-hero flex flex-col lg:flex-row">
          <div className="hero-text relative w-full lg:w-1/2 px-8 lg:pl-[8.33%] bg-primary">
            <div className="absolute top-1/2 -translate-y-1/2 pr-8 xl:pr-24">
              <p className="eyebrow text-accent">{heroElements[0].eyebrow}</p>
              <p className="title mt-16">{heroElements[0].titleLine1}</p>
              <p className="title">{heroElements[0].titleLine2}</p>
              <p className="caption">{heroElements[0].caption}</p>
              <p className="caption">{heroElements[0].description}</p>
            </div>
          </div>

          <div className="hero-img w-full lg:w-1/2 bg-amber-200">
            <Image
              src={heroElements[0].src}
              alt={heroElements[0].alt}
              width={960}
              height={1080}
              className="object-cover"
            />
          </div>
        </div>
      </div>


      
    </>
  );
}