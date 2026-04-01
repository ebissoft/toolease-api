"use client";

import React, { useRef } from 'react'
import Image from 'next/image'
import Link from 'next/link';
import { gsap } from 'gsap';
import { useGSAP } from '@gsap/react';

import { Services } from '@/config/links';
import { CaseStudies } from '@/config/links';

interface Client {
  id: number;
  logoUrl: string;
  alt: string;
}

const clients: Client[] = [
  { id: 1, logoUrl: '/logo/logo-thermax.jpg', alt: 'thermax' },
  { id: 2, logoUrl: '/logo/logo-sunpharma.jpg', alt: 'sun pharma' },
  { id: 3, logoUrl: '/logo/logo-keventer.jpg', alt: 'keventer' },
  { id: 4, logoUrl: '/logo/logo-itc.jpg', alt: 'itc' },
  { id: 5, logoUrl: '/logo/logo-bata.jpg', alt: 'bata' },
  { id: 6, logoUrl: '/logo/logo-tatasteel.jpg', alt: 'tatasteel' },
];

const Clients = () => {
  const containerRef = useRef<HTMLDivElement>(null);
  const scrollContentRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    const content = scrollContentRef.current;
    const container = containerRef.current;

    // Check if content exists before proceeding
    if (!content || !container) return;

    // 1. Clone the content to ensure seamless looping
    // This allows the animation to reset instantly before the user notices the gap.
    const clone = content.cloneNode(true);
    container.appendChild(clone);

    // 2. Calculate the total width of the original content
    // We use getBoundingClientRect().width to get the layout width
    const contentWidth = content.getBoundingClientRect().width;

    // 3. Create the infinite scroll animation
    // We animate both the original and the cloned content
    gsap.to([content, clone], {
      x: `-=${contentWidth}px`, // Move left by the content's total width
      duration: 10,            // Duration controls the speed (lower is faster)
      ease: 'none',            // Important: Use 'none' for smooth, linear motion
      repeat: -1,              // Repeat infinitely
      modifiers: {
        // This modifier makes the content instantly jump back 
        // by the total width when it finishes, creating the loop
        x: (x) => {
          return parseFloat(x) % contentWidth + 'px';
        }
      }
    });

  }, { scope: containerRef }); // Scope ensures the animation is cleaned up correctly
  return (
    <>
      <div className="relative w-10/12 mx-auto flex flex-col my-20">
        {/* Section Header  */}
        <div className="flex gap-4 items-center justify-start">
          {/* <span className="title text-accent">|</span> */}
          <p className='caption-large border-l-4 border-border-primary pl-4'>
            300 satisfied customers in over 30 pan India locations with 400 Lakh operating hours of Utility Equipment
          </p>
        </div>

        {/* Clients Logos Marquee */}
        <div className="marquee-container my-20" ref={containerRef}>
          <div className="scroll-content" ref={scrollContentRef}>
            {clients.map((client) => (
              // In a real app, use the Next.js <Image> component
              <img
                key={client.id}
                src={client.logoUrl}
                alt={client.alt}
                className="marquee-image"
              />
            ))}
          </div>
        </div>

        {/* CTA Section */}
        <div className="flex gap-4 justify-center items-center">
          <Link href={CaseStudies} >
            <button><span>Case Studies &rarr;</span></button>
          </Link>

          <Link href={Services}>
            <button className='outline'><span className='outline'>Explore Our Services &rarr;</span></button>
          </Link>
        </div>
      </div>
    </>
  )
}

export default Clients