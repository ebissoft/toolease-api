'use client'

import React, { useRef } from 'react'
import Image from 'next/image'
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import { useGSAP } from '@gsap/react'

export default function ProjPipeLine() {
  const heroContainerRef = useRef<HTMLDivElement>(null)
    const scopeOfWorkRef = useRef<HTMLDivElement>(null)
  const recentProjContainer1Ref = useRef<HTMLDivElement>(null)
  const recentProjContainer2Ref = useRef<HTMLDivElement>(null)
    const whyUsRef = useRef<HTMLDivElement>(null)
  
  gsap.registerPlugin(ScrollTrigger);
 
  useGSAP(() => {
    const tl = gsap.timeline();
    tl.fromTo(
      ".hero-img",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1.5, ease: 'power3.out' }
    )
    .fromTo(
      ".hero-text",
      { opacity: 0, x: 100 },
      { opacity: 1, x: 0, duration: 1.5, ease: 'power3.out' },
      "-=1"
    );
  }, { scope: heroContainerRef });

  useGSAP(() => {
    const tl1 = gsap.timeline({
      scrollTrigger: {
        trigger: scopeOfWorkRef.current,
        start: "top 80%",
        once: true,
      }
    });

    tl1.fromTo(
      ".cellScope1",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 }
    )
      .fromTo(
        ".cellScope2",
        { opacity: 0, y: -100 },
        { opacity: 1, y: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      )
      .fromTo(
        ".cellScope3",
        { opacity: 0, x: 100 },
        { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      );
  }, { scope: scopeOfWorkRef });

  useGSAP(() => {
    const tl2 = gsap.timeline({
      scrollTrigger: {
        trigger: recentProjContainer1Ref.current,
        start: "top 80%",
        once: true,
      }
    });

    tl2.fromTo(
      ".cell1",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 }
    )
    .fromTo(
      ".cell2, .cell3",
      { opacity: 0, y: -100 },
      { opacity: 1, y: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
      "-=1"
    )
    .fromTo(
      ".cell4",
      { opacity: 0, x: 100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
      "-=1"
    );
    
  }, { scope: recentProjContainer1Ref });

  useGSAP(() => {
    const tl3 = gsap.timeline({
      scrollTrigger: {
        trigger: recentProjContainer2Ref.current,
        start: "top 80%",
        once: true,
        // markers: true,
      }
    });

    tl3.fromTo(
      ".cell5",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 }
    )
    .fromTo(
      ".cell6, .cell7",
      { opacity: 0, y: 100 },
      { opacity: 1, y: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
      "-=1"
    )
    .fromTo(
      ".cell8",
      { opacity: 0, x: 100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
      "-=1"
    );
  }, { scope: recentProjContainer2Ref });

  useGSAP(() => {
    const tl4 = gsap.timeline({
      scrollTrigger: {
        trigger: whyUsRef.current,
        start: "top 80%",
        once: true,
      }
    });

    tl4.fromTo(
      ".cellWhyus1",
      { opacity: 0, x: -100 },
      { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 }
    )
      .fromTo(
        ".cellWhyus2",
        { opacity: 0, y: -100 },
        { opacity: 1, y: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      )
      .fromTo(
        ".cellWhyus3",
        { opacity: 0, x: 100 },
        { opacity: 1, x: 0, duration: 1, ease: "power3.out", stagger: 0.2 },
        "-=1"
      );
  }, { scope: whyUsRef });

  return (
    <>
    {/* Hero Section */}
    {/* --- Mobile */}
    <div className="block lg:hidden relative top-15 overflow-hidden bg-secondary">
      <div className="flex flex-col w-full">
        <div className="hero-img">
          <Image
              src="/images/mechanical-projects/proj-pipeline-hero.jpg"
            alt="Boiler Installation Header"
            width={1400}
            height={884}
            className="object-cover"
          />
        </div>
        <div className="hero-text p-8">
          <p className="title text-foreground">
              High-Performance Industrial Piping <br />
            STEAM - AIR - WATER
          </p>
          <p className="para-text">
              We design, fabricate and supply a qualitative array of Pipeline Erection, both IBR and non IBR. We offer supply and erection services of Steam, Air, Thermic Fluid, and Water, including Cooling, Utility, Hot and Process Pipeline.
          </p>
          <p className="para-text">
              We maintain the quality control standard of the following National and International Engineering Codes for fabrication and welding: IBR, BIS, ASTM, ASME, DIN, API.
          </p>
        </div>
      </div>
    </div>

    {/* --- Desktop */}
      <div ref={heroContainerRef} className="hidden lg:block relative h-[calc(100dvh-6rem)] top-20 overflow-hidden bg-secondary">
      <div className="relative flex w-full h-full">
        <div className="hero-img absolute w-4/5 2xl:w-full left-0 top-0">
          <Image
            src="/images/mechanical-projects/proj-pipeline-hero.jpg"
            alt="Boiler Installation Header"
            width={1400}
            height={884}
            className="object-cover"
          />
        </div>

        <div className="hero-text absolute w-1/2 right-[8.33%] top-1/2 -translate-y-1/2 bg-white shadow-2xl px-12 py-10">
          <p className="title text-foreground">
            High-Performance Industrial Piping <br/>
            STEAM - AIR - WATER 
          </p>
          <p className="para-text">
            We design, fabricate and supply a qualitative array of Pipeline Erection, both IBR and non IBR. We offer supply and erection services of Steam, Air, Thermic Fluid, and Water, including Cooling, Utility, Hot and Process Pipeline. 
          </p>
          <p className="para-text">
            We maintain the quality control standard of the following National and International Engineering Codes for fabrication and welding: IBR, BIS, ASTM, ASME, DIN, API.
          </p>
        </div>
      </div>
    </div>
    
    {/* Scope of work section */}
    <div className="relative w-screen bg-secondary mt-10 pb-10 lg:py-10">
      <div className="relative w-10/12 mx-auto ">
        <p className="section-hdr">
          Our Core Piping Solutions Service Areas
        </p>

        <div ref={scopeOfWorkRef} className="grid grid-cols-1 md:grid-cols-3 gap-8 mt-4 xl:mt-10 w-full ">
          <div className="cellScope1 relative flex flex-col w-full bg-white">
            <Image
              src="/images/mechanical-projects/boiler-installation-boiler-piping.jpg"
              alt="boiler-installation-boiler-piping"
              width={(550)}
              height={(250)}
              className="object-cover"
            />
            <div className="px-4 pb-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Steam & Condensate Systems</p>
              <p className="para-text mb-4">High-temperature, high-pressure solutions designed for thermal efficiency.</p>
              <ul className="list-disc space-y-0">
                  <li className="ml-4 list-item-text"><strong>Main Line Installation:</strong> Expert welding and fabrication of carbon steel and alloy piping (ASME B31.1/B31.3).</li>
                  <li className="ml-4 list-item-text"><strong>Condensate Management:</strong> Precision-sloped lines, steam trap station assembly, and flash tank integration to eliminate water hammer.</li>
                  <li className="ml-4 list-item-text"><strong>Thermal Protection:</strong> Professional insulation and cladding to minimize heat loss and ensure personnel safety.</li>
              </ul>
            </div>
          </div>
 
          <div className="cellScope2 relative flex flex-col w-full bg-white">
            <Image
              src="/images/mechanical-projects/boiler-installation-electrical-coordination.jpg"
              alt="boiler-installation-electrical-coordination"
              width={(550)}
              height={(250)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
                <p className="section-subhdr">Compressed Air Networks</p>
                <p className="para-text mb-4">Clean, dry, and consistent air delivery for your pneumatic tools and machinery.</p>
              <ul className="list-disc space-y-0">
                  <li className="list-disc ml-4 list-item-text"><strong>Leak-Free Distribution:</strong> Installation of aluminum, stainless steel, or galvanized piping systems.</li>
                  <li className="list-disc ml-4 list-item-text"><strong>Moisture Control:</strong> Integration of air dryers, drop-leg drains, and slope-to-drain designs to protect downstream equipment.</li>
                  <li className="list-disc ml-4 list-item-text"><strong>System Optimization:</strong> Strategic header sizing to reduce pressure drops and lower compressor energy costs.</li>
              </ul>
            </div>
          </div>

          <div className="cellScope3 relative flex flex-col w-full bg-white">
            <Image
              src="/images/mechanical-projects/boiler-installation-testing.jpg"
              alt="boiler-installation-testing"
              width={(550)}
              height={(250)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Industrial Water Services</p>
                <p className="para-text mb-4">Durable piping for cooling, process, and potable water applications.</p>
              <ul className="list-disc space-y-0">
                  <li className="list-disc ml-4 list-item-text"><strong>Process Water:</strong> Cooling towers, chilled water loops, and heat exchanger hookups.</li>
                  <li className="list-disc ml-4 list-item-text"><strong>Raw & Potable Water:</strong> Sanitary stainless steel or high-grade PVC/HDPE installations.</li>
                  <li className="list-disc ml-4 list-item-text"><strong>Pressure Management:</strong> Installation of booster pumps, backflow preventers, and high-point air release valves</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    {/* Recent Project Section */}
    <div className="relative w-10/12 mx-auto mt-10 pb-10 bg-white">
      <p className="section-hdr my-8 xl:mt-20">
        Some of Our Recent Projects
      </p>

      <div ref={recentProjContainer1Ref} className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mt-4 xl:mt-10 w-full">
        <div className="cell1 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj1.jpg"
            alt="Boiler Project 1"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Indian Explosives </p>
            <p className="caption">Gomia, Jharkhand</p>
            <p className="para-text">
              Supply of Piping & fitting for Steam line; Installation and Erection of 2km long steam pipeline.
            </p>
          </div>
        </div>

        <div className="cell2 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj2.jpg"
            alt="Boiler Project 2"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Coke Project  </p>
            <p className="caption">Pasakha, Bhutan</p>
            <p className="para-text">
              Supply & Erection, Installation, Testing & Commissioning of 1.5 km long Steam Pipe Line for 6 TPH Boiler on a hilly terrain.
            </p>
          </div>
        </div>

        <div className="cell3 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj3.jpg"
            alt="Boiler Project 2"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Oil Industry</p>
            <p className="caption">West Bengal</p>
            <p className="para-text">
              Installation of 6TPH IBR Steam Boiler and 10 Lac Kcal TF Heaters with its Pipeline at a major Oil Industry.
            </p>
          </div>
        </div>

        <div className="cell4 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj4.jpg"
            alt="Boiler Project 2"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Bengal Chemical Pharmaceuticals</p>
            <p className="caption">Kolkata, West Bengal</p>
            <p className="para-text">
              Supply & Installation of SS & MS Pipeline for Phenol project. 
            </p>
          </div>
        </div>
      </div> 

      <div ref={recentProjContainer2Ref} className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mt-4 xl:mt-10 w-full">
        <div className="cell5 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj1.jpg"
            alt="Pipeline Project 5"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Ellenbarie industries ltd </p>
            <p className="caption">Lorem Ipsum</p>
            <p className="para-text">
              Supply of Piping & fitting for Steam line; Installation and Erection of 2km long steam pipeline.
            </p>
          </div>
        </div>

        <div className="cell6 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj2.jpg"
            alt="Pipeline Project 6"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Lorem Ipsum  </p>
            <p className="caption">Lorem Ipsum</p>
            <p className="para-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas interdum, orci at euismod dapibus, massa ante pharetra tellus, sed suscipit justo augue sit amet erat.
            </p>
          </div>
        </div>

        <div className="cell7 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj3.jpg"
            alt="Pipeline Project 7"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Lorem Ipsum</p>
            <p className="caption">Lorem Ipsum</p>
            <p className="para-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas interdum, orci at euismod dapibus, massa ante pharetra tellus, sed suscipit justo augue sit amet erat.
            </p>
          </div>
        </div>

        <div className="cell8 relative flex flex-col w-full ">
          <Image
            src="/images/mechanical-projects/pipeline-proj4.jpg"
            alt="Pipeline Project 8"
            width={(400)}
            height={(400)}
            className="object-cover"
          />
          <div className="px-4 lg:px-8 mt-2 lg:mt-4">
            <p className="section-subhdr">Lorem Ipsum</p>
            <p className="caption">Lorem Ipsum</p>
            <p className="para-text">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas interdum, orci at euismod dapibus, massa ante pharetra tellus, sed suscipit justo augue sit amet erat. 
            </p>
          </div>
        </div>
      </div>
    </div>
    
    {/* Why Choose Us */}
    <div className="relative w-screen mt-20 bg-secondary">
      <div className="relative w-10/12 mx-auto py-10">
        <p className="section-hdr">Why Choose Our Piping Solutions Services?</p>

        <div ref={whyUsRef} className="grid grid-cols-1 md:grid-cols-3 mt-4 xl:mt-10 w-full ">
          <div className="cellWhyus1 relative flex flex-col p-4 lg:p-8 bg-white">
            <p className="para-text">
                From high-pressure steam loops to plant-wide compressed air networks, we provide end-to-end piping installation and retrofitting. We ensure your utility distribution is leak-free, code-compliant, and optimized for maximum energy efficiency.
            </p>
          </div>
          <div className="cellWhyus2 relative flex flex-col w-full bg-white">
            <Image
                src="/images/mechanical-projects/piping-why-us.jpg"
              alt="why us"
              width={(600)}
              height={(400)}
              className="object-cover"
            />
          </div>
          <div className="cellWhyus3 relative flex flex-col p-4 lg:p-8 bg-white">
            <ul className="list-disc space-y-0">
                <li className="list-disc ml-4 list-item-text"><strong>Certified Craftsmanship:</strong> Our welders and technicians are certified to industry standards, ensuring structural integrity in every joint.</li>
                <li className="list-disc ml-4 list-item-text"><strong>Safety First:</strong> We adhere strictly to safety protocols, providing comprehensive NDT (Non-Destructive Testing) and hydrostatic pressure testing.</li>
                <li className="list-disc ml-4 list-item-text"><strong>Turnkey Execution:</strong> From initial isometric drawings to the final system flushing and commissioning.</li>
                <li className="list-disc ml-4 list-item-text"><strong>Code Compliance:</strong> All installations meet or exceed ASME and local building codes.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    </>
  );
}


