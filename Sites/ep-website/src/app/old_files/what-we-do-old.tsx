"use client"

import React, { useState, useRef } from 'react'
import Image from 'next/image'
import Link from 'next/link';
import { gsap } from 'gsap';
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from '@gsap/react';

gsap.registerPlugin(ScrollTrigger);

interface Service {
  id: number;
  imageUrl: string;
  alt: string;
  hdr: string;
  txt: string;
  ref: string;
}

const services: Service[] = [
  {
    id: 1, imageUrl: '/images/landing/landing-whatwedo-forbes-marshall-dsg-boiler.jpg', alt: 'Slide 1',
    hdr: 'Boiler Installation',
    txt: 'Leading organizations in eastern India engaged in quality installation and erection of both IBR and non IBR boiler.',
    ref: '/boiler-installation'
  },
  {
    id: 2,
    imageUrl: '/images/landing/landing-whatwedo-boiler-piping.jpg',
    alt: 'Slide 2',
    hdr: 'Boiler Piping',
    txt: 'We design, fabricate and supply a qualitative array of pipeline erection, both IBR and non IBR.',
    ref: '/boiler-piping'
  },
  {
    id: 3,
    imageUrl: '/images/landing/landing-whatwedo-industrial-chimney.jpg',
    alt: 'Slide 3',
    hdr: 'Industrial Chimney',
    txt: 'We are one of the leading supplier of industrial chimney required for boiler, furnace and generator.',
    ref: '/industrial-chimney'
  },
  {
    id: 4,
    imageUrl: '/images/landing/landing-whatwedo-boiler-operation.jpg',
    alt: 'Slide 4',
    hdr: 'Boiler Operation',
    txt: 'Over 16 years, Energy plus is the leading brand providing services related to boiler operation & maintenance.',
    ref: '/boiler-operation'
  },
  {
    id: 5,
    imageUrl: '/images/landing/landing-whatwedo-boiler-overhauling.jpg',
    alt: 'Slide 5',
    hdr: 'Boiler Overhauling',
    txt: 'We take adequate measures to service to preserve and prevent any kind of operational hazards.',
    ref: '/boiler-overhauling'
  },
  {
    id: 6,
    imageUrl: '/images/landing/landing-whatwedo-wtp-installation.jpg',
    alt: 'Slide 6',
    hdr: 'WTP Installation',
    txt: 'Energy plus offers WTP and ETP plants along with RO plant, Softener, Dm plant.',
    ref: '/wtp-installation'
  },
  {
    id: 7,
    imageUrl: '/images/landing/landing-whatwedo-wtp-operation.jpg',
    alt: 'Slide 7',
    hdr: 'WTP Operation',
    txt: 'We operate and maintain Water Treatment Plants (WTP), Waste Water treatment Plant (ETP/STP), RO/DM.',
    ref: '/wtp-operation'
  },
  {
    id: 8,
    imageUrl: '/images/landing/landing-whatwedo-hvac-operation.jpg',
    alt: 'Slide 8',
    hdr: 'HVAC Operation',
    txt: 'Regular maintenance of AHU. Operation and maintenance of the ac unit, plant, and electrical points.',
    ref: '/hvac-operation'
  },
];

const WhatWeDo = () => {
  const sectionRef = useRef<HTMLDivElement>(null);
  const [currentIndex, setCurrentIndex] = useState(0);

  // Handle previous slide
  const goToPrevious = () => {
    setCurrentIndex((prevIndex) =>
      prevIndex === 0 ? services.length - 1 : prevIndex - 1
    );
  };

  // Handle next slide
  const goToNext = () => {
    setCurrentIndex((prevIndex) =>
      prevIndex === services.length - 1 ? 0 : prevIndex + 1
    );
  };

  useGSAP(() => {
    // Animate description container
    gsap.fromTo(
      ".description-container",
      {
        x: -200,
        opacity: 0
      },
      {
        x: 0,
        opacity: 1,
        duration: 1,
        ease: "power3.out",
        scrollTrigger: {
          trigger: sectionRef.current,
          start: "top 70%",
          end: "bottom bottom",
          scrub: true,
          markers: true,
        },
      }
    );
  }, { scope: sectionRef });

  return (
    <>
      <div 
        ref={sectionRef}
        className="relative w-10/12 2xl:w-8/12 lg:h-[600px] 2xl:h-[800px] mx-auto"
      >
        {services.map((service, index) => (
          <div
            key={index}
            className={`absolute w-full top-0 left-0 h-full flex transition-opacity duration-500 ${index === currentIndex ? "opacity-100" : "opacity-0"} `}
          >
            {/* Description Section */}
            <div className="description-container absolute top-1/2 -translate-y-1/2 w-3/4 bg-white z-10">
              {/* Section Description */}
              <div className="w-3/5 flex flex-col bg-secondary shadow">
                <p className="section-hdr px-[8.33%]">What We Do</p>
                <p className="caption text-foreground/80 px-[8.33%]">
                  Energy Plus contributes towards every utility equipment like Boiler, Chiller, Air Compressor, DG Set, Cooling Tower, HVAC, AHU, ETP/STP/WTP under a single roof.
                </p>

                <div className="flex w-full">
                  <button
                    onClick={goToPrevious}
                    className='rect-black text-2xl'
                  >
                    <span>&larr;</span>
                  </button>

                  <button
                    onClick={goToNext}
                    className='rect-red text-2xl'
                  >
                    <span>&rarr;</span>
                  </button>
                </div>
              </div>

              {/* Service Description */}
              <div className="w-2/5 flex flex-col justify-center px-8 shadow">
                <p className="caption-image">{service.hdr}</p>
                <p className="text-sm my-4">{service.txt}</p>

                <div className="">
                  <Link href={service.ref}>
                    <p className="text-left text-sm font-medium mt-4 mb-4 group-hover:font-bold text-accent">Learn More <span className="text-foreground">→</span></p></Link>
                </div>
              </div>
            </div>

            {/* Image Section */}
            <Image
              src={service.imageUrl}
              alt={service.alt}
              width={400}
              height={400}
              priority={index === 0}
              className='absolute top-1/2 -translate-y-1/2 right-0'
            />
          </div>
        ))}
      </div>
      
    </>
  )
}

export default WhatWeDo