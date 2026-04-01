"use client";

import { useRef } from "react";
import Link from "next/link";
import Image from "next/image";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";

import BtnText from "../../../components/ui/btn-text";

gsap.registerPlugin(ScrollTrigger);

const images = [
  {
    src: '/images/landing/competence-mechanical-projects.jpg',
    alt: 'Mechanical Project',
    caption: 'Mechanical Project',
    txt: "Solutions meet highest standards of quality, safety, and efficiency.",
    href: '/projects'
  },
  {
    src: '/images/landing/competence-utility-onm.jpg',
    alt: 'Utility O&M',
    caption: 'Utility O&M',
    txt: "Customized utility operation and maintenance services",
    href: '/utility'
  },
  {
    src: '/images/landing/competence-maintenance.jpg',
    alt: 'Maintenance',
    caption: 'Maintenance',
    txt: "Routine inspections, preventive maintenance, repairs.",
    href: '/maintenance'
  },
  {
    src: '/images/landing/competence-water-treatment.jpg',
    alt: 'Water Treatment',
    caption: 'Water Treatment',
    txt: "Highest quality water for industrial processes.",
    href: '/water'
  },
  {
    src: '/images/landing/competence-bio-fuel.jpg',
    alt: 'Bio Fuel',
    caption: 'Bio Fuel',
    txt: "Clean Green Biomass Briquettes, an alternate to fossil fuel.",
    href: '/biofuel'
  },
];

export default function CoreCompetence() {
  const containerRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    // Animate each card individually with stagger
    gsap.fromTo(
      ".competence-card",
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
    <section className="relative -mt-12 min-h-[calc(100dvh-6rem)] w-10/12  mx-auto bg-background pt-16">
      <div className="w-11/12 min-h-[calc((100dvh-6rem)*60/100)] mx-auto -mt-8 pb-2">
        {/* Header */}
        <div className="h-5/12 ">
          <h2 className="section-hdr ">Our Core Competence</h2>
          <p className="caption text-foreground/80 mt-8 max-w-5xl">
            Energy Plus is a team of 300+ young and experienced professionals, having vast experience in the field of Erection, Operation, Maintenance, IBR Overhauling and Servicing for over 16 years.
          </p>
        </div>

        {/* Cards Grid */}
        <div
          ref={containerRef}
          className="container-competence-cards h-100"
        >
          {images.map((image, index) => (
            <div
              key={index}
              className="competence-card h-full pb-4 bg-primary/60 transition-all duration-500"
            >
              <div className="relative w-full">
                <Image
                  src={image.src}
                  alt={image.alt}
                  width={400}
                  height={300}
                  className="rounded-t-lg"
                />

                <div className="relative mt-2 h-20 px-4 pt-2">
                  <p className="caption-image">{image.caption}</p>
                  <p className="para-text mt-2">{image.txt}</p>
                </div>
              </div>

              <div className="flex items-center justify-center">
                <Link href={image.href}>
                  <BtnText caption="Learn More" />
                </Link>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}