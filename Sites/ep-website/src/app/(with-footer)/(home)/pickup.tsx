"use client";

import { useRef } from "react";
import Link from 'next/link';
import Image from 'next/image';
import { gsap } from 'gsap';
import { useGSAP } from '@gsap/react';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const images = [
  { src: '/images/landing/pickup-company.jpg', alt: 'Corporate Profile Movie', href: '/corporate-profile' },
  { src: '/images/landing/pickup-team.jpg', alt: 'Our Team', href: '/our-team' },
  { src: '/images/landing/pickup-achievements.jpg', alt: 'Our Achievements', href: '/our-achievements' },
  { src: '/images/landing/pickup-clients.jpg', alt: 'Our Clients', href: '/our-clients' },
];

export default function Pickup() {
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
      ".section-hdr", 
      {y: 80, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5}
    )
    .fromTo(
      ".caption", 
      {y: 80, opacity: 0},
      {y: 0, opacity: 1, duration: 0.5}
    )
    .fromTo(
      ".pickup-card",
      {
        y: 10, 
        opacity: 0
      },
      {
        y: 0,
        opacity: 1,
        duration: 0.5,
        ease: "power3.out",
        stagger: 0.15,
      }
    )
  }, {scope: containerRef});

  return (
    <>
      <div className="relative w-full lg:h-150 bg-background">
        <div className="absolute w-full top-1/2 -translate-y-1/2">
          <div ref={containerRef} className="w-10/12 mx-auto">
            <div className="w-11/12 mx-auto flex flex-col">
              {/* Section Header  */}
              <p className='section-hdr '>
                Pick Up
              </p>

              {/* Section sub-Header  */}
              <p className="caption text-foreground/80">
                Learn about us, know our team, explore our achievements ...
              </p>

              <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                {images.map((image, index) => (
                  <Link
                    key={index}
                    href={image.href}
                    className="flex flex-col transition-all duration-500"
                  >
                    <div className="border-accent border-t-2 pt-2 mt-8">
                      <p className="caption-image text-foreground mb-2">{image.alt}</p>
                    </div>
                    <Image
                      src={image.src}
                      alt={image.alt}
                      width={400}
                      height={300}
                      className="pickup-card  w-full transition-transform duration-300 ease-in-out"
                    />
                  </Link>
                ))}
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </>

  );
}