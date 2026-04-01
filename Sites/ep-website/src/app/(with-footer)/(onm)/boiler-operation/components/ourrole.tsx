"use client";

import { useRef } from "react";
import { gsap } from "gsap";
import {useGSAP} from "@gsap/react";
import { ScrollTrigger } from 'gsap/ScrollTrigger'

gsap.registerPlugin(useGSAP, ScrollTrigger);

export default function OurRole() {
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
      <div className="relative w-10/12 mx-auto">
        <div ref={detailContainerRef} className="grid grid-cols-1 xl:grid-cols-3 gap-0 my-4 xl:my-14 2xl:my-16 w-full ">
          <div className="cell1 p-4 xl:p-10 bg-secondary">
            <p className="caption-para-text">
              Objective
            </p>
            <p className="para-text mt-4">
              The primary objective of boiler operation is to achieve optimum operating efficiency of the equipment, consistent with high reliability and low cost. Good boiler operation relies on performing necessary maintenance on a daily and periodic basis. Low maintenance cost depends on good and daily operating controls.
            </p>
          </div>

          <div className="cell2 p-4 xl:p-10 bg-primary">
            <p className="caption-para-text">
              Our Role
            </p>
            <p className="para-text mt-4">
              With the thrust of Saving Energy For The Future, Savings from energy-efficient O&M strategies can be thought of as the “Avoidable Consumption.” This is where Energy Plus steps with its expertise.
            </p>
            <p className="para-text">
              We constantly monitor fuel consumption patterns and compare the same with design consumption. Necessary preventive maintenance is carried out to ensure that a unit is healthy, efficient and component wear-and-tear is low.
            </p>
            <p className="para-text">
              We achieve very good fuel ratio and low spare consumption in each of our operation site due to our continuous effort.
            </p>
          </div>

          <div className="cell3 p-4 xl:p-10 bg-secondary">
            <p className="caption-para-text">
              Our Presence In Industry
            </p>
            <p className="para-text mt-4">
              We have our boiler operation & maintenance contracts across major segment of industries like Pharmaceuticals, Chemicals, Food & Beverages, Breweries, Iron & Steel, Dyeing & Hosiery etc.
            </p>
            <p className="para-text">
              We offer O & M services for all the industrial utility equipments – mechanical or electrical. Our operators & technicians are experienced, skilled & most importantly dedicated.
            </p>
          </div>
        </div>
      </div>
    </>
  )
}