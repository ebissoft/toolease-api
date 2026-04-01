"use client";

import { useState, useRef } from 'react';
import Image from 'next/image';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useGSAP } from '@gsap/react';

gsap.registerPlugin(ScrollTrigger);

import ecpImg from "../../../../../public/images/onm/electric-control-panel.jpg";

export default function EcpSpec() {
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
      "pnlDescription",
      { opacity: 0, y: 100 },
      { opacity: 1, y: 0, duration: 1.2, ease: "power3.out" }
    )
      .fromTo(
        ".desc-box",
        { x: -100, opacity: 0 },
        { x: 0, opacity: 1, duration: 1, ease: "power3.out" },
        "-=0.8"
      )
      .fromTo(
        ".desc-image",
        { x: 100, opacity: 0, scale: 0.9 },
        { x: 0, opacity: 1, scale: 1, duration: 1.2, ease: "power3.out" },
        "-=1"
      )
  }, { scope: sectionRef });

  return (
    <section ref={sectionRef} className="relative h-[calc(100dvh-6rem)] overflow-hidden ">
      <div className="absolute top-1/2 -translate-y-1/2 left-0 w-full bg-amber-100">
        <div className="pnlDescription relative w-full">
          <div className="desc-box w-7/12 absolute right-[8.33%] top-1/2 -translate-y-1/2 opacity-0 bg-amber-700">
            <div className="bg-secondary p-12 shadow-2xl">
              <p className="section-subhdr">Control Panels generally conform to the following specifications:</p>
              <ul className="list-disc space-y-0">
                <li className="list-disc ml-4 list-item-text">Panel made of 2mm thick CRCA steel sheet, totally enclosed, dust & vermin proof, free standing, floor mounted, cubicle non draw-out type, single front door, front/rear lockable hinge door with neoprene rubber gasket and top with canopy.</li>
                <li className="list-disc ml-4 list-item-text">Degree of protection of enclosure is IP-54.</li>
                <li className="list-disc ml-4 list-item-text">Insulated Busbarthrough PVC heat shrinkable colour coded sleeves.</li>
                <li className="list-disc ml-4 list-item-text">All incoming & outgoing Bus link is designed for smooth termination of cable.</li>
                <li className="list-disc ml-4 list-item-text">All control wiring shall be carried out by 2.5sq.mm copper flexible wire for current path & 1.5 sq mm copper flexible wire for voltage path.</li>
              </ul>
            </div>
          </div>

          {/* Full-width Image Background */}
          <div className="desc-image absolute top-1/2 -translate-y-1/2 left-0 w-7/12 -z-10 opacity-0 overflow-hidden flex justify-end">
            <Image
              src={ecpImg}
              alt="Electric Control Panel Image"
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
      </div>
    </section>
  );
}