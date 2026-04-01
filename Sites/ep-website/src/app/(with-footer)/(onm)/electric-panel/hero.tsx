"use client";

import { useState, useEffect, useRef } from "react";
import Image from "next/image";
import Link from "next/link";
import { gsap } from "gsap";
import { useGSAP } from "@gsap/react";
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(useGSAP, ScrollTrigger);

const heroElements = [
  {
    eyebrow: "Electric Control Panels",
    titleLine1: "Electric Control Panel Services",
    titleLine2: "Under One Roof ",
    caption:
      "We fabricate, install& commission different types of Electrical & Instrumentation Control Panels.",
    src: "/images/onm/electric-control-panel-hero.jpg",
    alt: "Electric Control Panel",
  }
]

export default function Hero() {
  const heroContainerRef = useRef<HTMLDivElement>(null);
  const detailContainerRef = useRef<HTMLDivElement>(null);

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
      <div className="main-container">
        {/* Hero Section */}
        <div ref={heroContainerRef} className="container-hero">
          <div className="hero-text relative w-1/2 pl-[8.33%] bg-primary">
            <div className="absolute top-1/2 -translate-y-1/2 pr-8 xl:pr-24">
              <p className="eyebrow text-accent">{heroElements[0].eyebrow}</p>
              <p className="title mt-16">{heroElements[0].titleLine1}</p>
              <p className="title">{heroElements[0].titleLine2}</p>
              <p className="caption">{heroElements[0].caption}</p>
            </div>

          </div>

          <div className="hero-img w-1/2 bg-amber-200">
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
  )
}
