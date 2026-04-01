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
    eyebrow: "Chiller Operation and Maintenance",
    titleLine1: "All Chiller Related Services",
    titleLine2: "Under One Roof ",
    caption:
      "Over 14 years, Energy Plus is providing reliable and efficient cooling at the lowest possible cost while ensuring safety, long equipment life, and environmental compliance.",
    src: "/images/onm/chiller-operation-hero.jpg",
    alt: "Chiller Operation and maintenance",
  }
]

export default function ChillerOperation() {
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

  useGSAP(() => {
    const tl2 = gsap.timeline({
      scrollTrigger: {
        trigger: detailContainerRef.current,
        start: "top 80%",
        once: true,
      }
    });

    tl2.fromTo(
      ".cell1",
      { opacity: 0, x: -200 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 }
    )
      .fromTo(
        ".cell2",
        { opacity: 0, y: 200 },
        { opacity: 1, y: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      )
      .fromTo(
        ".cell3",
        { opacity: 0, x: 200 },
        { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      );

  }, { scope: detailContainerRef });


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

        {/* Detail Section */}
        <div className="relative w-10/12 mx-auto">
          <div ref={detailContainerRef} className="grid grid-cols-1 xl:grid-cols-3 gap-0 my-4 xl:my-14 2xl:my-16 w-full ">
            <div className="cell1 p-4 xl:p-10 bg-secondary">
              <p className="caption-para-text">
                Objective
              </p>
              <p className="para-text mt-4">
                The primary objective of chiller operation is to ensure efficient, reliable, and safe cooling operation while minimizing energy consumption, preventing breakdowns, and extending the equipment&apos;s service life.
              </p>
            </div>

            <div className="cell2 p-4 xl:p-10 bg-primary">
              <p className="caption-para-text">
                Our Role
              </p>
              <p className="para-text mt-4">
                1. Ensure efficient cooling performance by maintaining required chilled water temperature and load conditions.
              </p>
              <p className="para-text">
                2. Minimize energy consumption through proper operation and regular maintenance.
              </p>
              <p className="para-text">
                3. Prevent breakdowns and downtime by conducting routine inspections and preventive maintenance.
              </p>
              <p className="para-text">
                4. Extend equipment life by maintaining proper lubrication, refrigerant levels, and clean heat transfer surfaces.
              </p>
              <p className="para-text">
                5. Ensure safe and reliable operation while complying with environmental and safety standards.
              </p>
            </div>

            <div className="cell3 p-4 xl:p-10 bg-secondary">
              <p className="caption-para-text">
                Our Presence In Industry
              </p>
              <p className="para-text mt-4">
                We have our chiller operation & maintenance contracts across major segment of industries like Pharmaceuticals, Chemicals, Food & Beverages, Breweries, Iron & Steel, Dyeing & Hosiery etc.
              </p>
              <p className="para-text">
                We offer O & M services for all the industrial utility equipments – mechanical or electrical. Our operators & technicians are experienced, skilled & most importantly dedicated.
              </p>
            </div>
          </div>
        </div>
      </div>

    </>
  )
}
