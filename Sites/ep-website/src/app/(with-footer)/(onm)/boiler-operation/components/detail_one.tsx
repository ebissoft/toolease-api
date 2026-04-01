"use client";

import { useRef } from "react";
import Image from "next/image";
import { gsap } from "gsap";
import { useGSAP } from "@gsap/react";
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(useGSAP, ScrollTrigger);

export default function DetailOne() {
  const detailContainerRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: detailContainerRef.current,
        start: "top 80%",
        once: true,
      }
    });

    tl.fromTo(
      ".detail-img",
      { x: 100, opacity: 0 },
      { x: 0, opacity: 1, duration: 1, ease: "power2.out" }
    )
      .fromTo(
        ".detail-text",
        { opacity: 0, x: -100 },
        { opacity: 1, x: 0, duration: 1.5, ease: 'power3.out' },
        "-=1"
      );
  }, { scope: detailContainerRef });

  return (
    <>
      <div ref={detailContainerRef} className="container-detail-onm">
        <div className="hero-text relative w-1/2 pl-[8.33%] bg-primary">
          <div className="absolute top-1/2 -translate-y-1/2 flex flex-col pr-8 xl:pr-24">
            <p className="section-hdr">
              Daily Operation and Monitoring
            </p>
            <p className="caption">
              Daily tasks are the first line of defense against operational failure. 
            </p>

            <div className="">
              <p className="font-bold pt-2">&#9989;&nbsp;&nbsp;Water Level Verification</p>
              <p className="para-text">
                Operators must check the gauge glass (sight glass) to ensure water is at the Normal Operating Water Level (NOWL).
              </p>

              <p className="font-bold pt-2">&#9989;&nbsp;&nbsp;Safety Device Testing</p>
              <p className="para-text">
                Operators must check the gauge glass (sight glass) to ensure water is at the Normal Operating Water Level (NOWL).
              </p>

              <p className="font-bold pt-2">&#9989;&nbsp;&nbsp;Flame Quality Inspection</p>
              <p className="para-text">
                Observe the burner flame for stability and color; irregular flames or smoke can indicate fuel-air mixture issues.
              </p>

              <p className="font-bold pt-2">&#9989;&nbsp;&nbsp;Pressure and Temperature Logs</p>
              <p className="para-text">
                Record operating pressure, exhaust temperature, and feedwater parameters to detect trends or abnormalities.
              </p>

              <p className="font-bold pt-2">&#9989;&nbsp;&nbsp;Bottom Blowdown</p>
              <p className="para-text">
                Perform daily to remove accumulated sludge, sediment, and dissolved solids from the bottom of the boiler drum to prevent scaling.
              </p>
            </div>
          </div>
        </div>

        <div className="detail-img w-1/2">
          <Image
            src="/images/onm/boiler/boiler-water-level-verification.jpg"
            alt="Detail One"
            width={960}
            height={1080}
            className="object-cover"
          />
        </div>
      </div>
    </>
  );
}