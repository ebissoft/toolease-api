"use client";

import { useState, useRef } from 'react';
import Image from 'next/image';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useGSAP } from '@gsap/react';

gsap.registerPlugin(ScrollTrigger);

import ceoImg from "../../../../public/images/about/ceo.jpg";

export default function CeoDesk() {
  const sectionRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: sectionRef.current,
        start: "top 60%",
        once: true, // animate only once
      }
    });

    tl.fromTo(
      "ceo-msg",
      { opacity: 0, y: 100 },
      { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" }
    )
      .fromTo(
        ".msg-box",
        { x: -100, opacity: 0 },
        { x: 0, opacity: 1, duration: 1, ease: "power3.out" },
        "-=0.8"
      )
      .fromTo(
        ".ceo-image",
        { x: 100, opacity: 0, scale: 0.9 },
        { x: 0, opacity: 1, scale: 1, duration: 1.2, ease: "power3.out" },
        "-=1"
      )
  }, { scope: sectionRef});

  return (
    <section ref={sectionRef} className="relative h-[calc(100dvh-6rem)] overflow-hidden ">
      <div className="absolute top-1/2 -translate-y-1/2 left-0 w-full">
        <div className="ceo-msg relative w-full">
          <div className="msg-box absolute left-[8.33%] top-1/2 -translate-y-1/2 opacity-0">
            <div className="w-7/12  bg-secondary p-12 shadow-2xl">
              <h2 className="section-hdr">From desk of CEO</h2>
              <p className="caption text-foreground/80 mt-6">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
              </p>
            </div>
          </div>
        </div>

        {/* Full-width Image Background */}
        <div className="ceo-image absolute top-1/2 -translate-y-1/2 right-0 w-7/12 -z-10 opacity-0 overflow-hidden flex justify-end">
          <Image
            src={ceoImg}
            alt="CEO Image"
            width={800}
            height={800}
            sizes="(max-width: 768px) 90vw, (max-width: 1366px) 500px, 800px"
            style={{
              maxWidth: "100%",
              height: "auto",
            }}
            priority
          />
        </div>
      </div>
    </section>
  );
}