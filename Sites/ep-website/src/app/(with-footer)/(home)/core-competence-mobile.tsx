"use client";

import { useRef } from "react";
import Link from "next/link";
import Image from "next/image";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";

gsap.registerPlugin(ScrollTrigger);

const images = [
  {
    src: '/images/landing/competence-mechanical-projects.jpg',
    alt: 'Mechanical Projects',
    caption: 'Mechanical Projects',
    txt: "Our extensive experience and cutting-edge technology ensure that we deliver solutions that meet the highest standards of quality, safety, and efficiency.",
    href: '/projects'
  },
  {
    src: '/images/landing/competence-utility-onm.jpg',
    alt: 'Utility O&M',
    caption: 'Utility O&M',
    txt: "Understanding the unique requirements of various industries, we customize utility operation and maintenance services",
    href: '/utility'
  },
  {
    src: '/images/landing/competence-maintenance.jpg',
    alt: 'Maintenance',
    caption: 'Maintenance',
    txt: "Our skilled technicians handle everything from routine inspections and preventive maintenance to troubleshooting and repairs.",
    href: '/maintenance'
  },
  {
    src: '/images/landing/competence-water-treatment.jpg',
    alt: 'Water Treatment',
    caption: 'Water Treatment',
    txt: "Our water treatment plants ensure that the water used in industrial processes is of the highest quality.",
    href: '/water'
  },
  {
    src: '/images/landing/competence-bio-fuel.jpg',
    alt: 'Bio Fuel',
    caption: 'Bio Fuel',
    txt: "With an objective to provide industries an alternate to fossil fuel, Energy Plus has established a manufacturing plant to manufacture Clean Green Biomass Briquettes.",
    href: '/biofuel'
  },
]; 

export default function CoreCompetenceMobile() {
  const containerRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    // Animate each card individually with stagger
    gsap.fromTo(
      ".competence-card-mobile",
      {
        y: 150,
        opacity: 0,
      },
      {
        y: 0,
        opacity: 1,
        duration: 1,
        ease: "power3.out",
        stagger: 0.15, // beautiful sequential reveal
        scrollTrigger: {
          trigger: containerRef.current,
          start: "top 90%",     // start when top of section hits 70% from top of viewport
          end: "bottom bottom",
          scrub: true,         // set to true if you want scrub (smooth follow scroll)
          // markers: true,     // remove in production
        },
      }
    );
  }, { scope: containerRef });

  return (
    <section className="relative mt-4 h-100dvh w-full mx-auto bg-background py-2">
      <div className="w-11/12 mx-auto">
        {/* Header */}
        <h2 className="section-hdr">Our Core Competence</h2>
        <p className="caption text-foreground/80 mt-2 max-w-5xl">
          Energy Plus is a team of 300+ young and experienced professionals, having vast experience in the field of Erection, Operation, Maintenance, IBR Overhauling and Servicing for over 16 years.
        </p>

        {/* Cards Grid */}
        <div
          ref={containerRef}
          className="container-competence-cards-mobile h-full"
        >
          {images.map((image, index) => (
            <Link
              key={index}
              href={image.href}
              className="competence-card-mobile group h-full bg-primary/60 transition-all duration-500"
            >
              <div className="relative w-full">
                <Image
                  src={image.src}
                  alt={image.alt}
                  width={400}
                  height={300}
                  className="rounded-t-lg"
                />

                <div className="relative mt-2 px-4 pt-2">
                  <p className="caption-image-mobile">{image.caption}</p>
                  {/* <p className="text-sm mt-2">{image.txt}</p> */}
                </div>
              </div>

              <div className="p-6 flex flex-col ">
                <p className="text-sm text-center text-accent font-medium mt-1 group-hover:text-accent/80 transition-colors">
                  Learn More →
                </p>
              </div>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}