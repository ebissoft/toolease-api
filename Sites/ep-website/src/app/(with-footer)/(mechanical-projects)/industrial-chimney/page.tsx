'use client'

import React, { useRef } from 'react'
import Image from 'next/image'
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import { useGSAP } from '@gsap/react'

export default function ProjBoiler() {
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
      <div className="block lg:hidden relative top-20 overflow-hidden bg-secondary">
        <div className="flex flex-col w-full">
          <div className="hero-img">
            <Image
              src="/images/mechanical-projects/chimney-hero.jpg"
              alt="Boiler Installation Header"
              width={1400}
              height={884}
              className="object-cover"
            />
          </div>
          <div className="hero-text p-8">
            <p className="title text-foreground">
              High-Performance Industrial Chimney <br /> Durable, Efficient and Cost-Effective
            </p>
            <p className="para-text">
              Energy Plus is one of the leading organizations in india engaged in boiler installation and erection of industrial boiler, IBR and non-IBR boiler, with balance of plant.
            </p>
            <p className="para-text">
              The company has the required competence and skill to take charge of installation of Industrial Process & Package Boilers, along with the entire balance of Plant accessories like Chimney, Storage Tank, IBR and NIBR Pipeline etc. Our long association with leading Boiler makers Thermax and Forbes Marshall has earned us widespread reputation as a leading service provider of Boiler Installation, Boiler O&M, Boiler Maintenance and repair.
            </p>
            <p className="para-text">
              We are approved by Boiler Directorate in West Bengal and Jharkhand and can work with any Boiler Directorate in India.
            </p>
          </div>
        </div>
      </div>

      {/* --- Desktop */}
      <div ref={heroContainerRef} className="hidden lg:block relative h-[calc(100dvh-6rem)] top-20 overflow-hidden bg-secondary">
        <div className="relative flex w-full h-full">
          <div className="hero-img absolute w-4/5 2xl:w-full left-0 top-0">
            <Image
              src="/images/mechanical-projects/chimney-hero.jpg"
              alt="Boiler Installation Header"
              width={1400}
              height={884}
              className="object-cover"
            />
          </div>

          <div className="hero-text absolute w-3/5 right-[8.33%] top-1/2 -translate-y-1/2 bg-white shadow-2xl px-12 py-10">
            <p className="title text-foreground">
              High-Performance Industrial Chimney <br /> Durable, Efficient and Cost-Effective
            </p>
            <p className="para-text">
              Our mild steel industrial chimneys are fabricated using high-grade MS plates and advanced welding techniques to ensure superior structural integrity. These chimneys offer excellent resistance to heat, corrosion (with proper coating), and harsh weather conditions, making them ideal for continuous industrial operations.
            </p>
            <p className="para-text">
              We design chimneys in various heights and diameters to meet site-specific requirements and comply with environmental norms set by pollution control authorities. Options such as <strong>self-supported chimneys</strong>, <strong>guyed chimneys</strong>, and <strong>lattice-supported chimneys</strong> are available based on plant layout and emission needs.
            </p>
          </div>
        </div>
      </div>

      {/* Scope of work section */}
      <div className="relative w-screen bg-secondary mt-10 py-10">
        <div className="relative w-10/12 mx-auto ">
          <p className="section-hdr">
            Our Chimney Installation Services Include
          </p>

          <div ref={scopeOfWorkRef} className="grid grid-cols-1 md:grid-cols-3 gap-8 mt-4 xl:mt-10 w-full">
            <div className="cellScope1 relative flex flex-col w-full bg-white">
              <Image
                src="/images/mechanical-projects/chimney-draft-engineering.jpg"
                alt="boiler-installation-boiler-piping"
                width={(550)}
                height={(250)}
                className="object-cover"
              />
              <div className="px-4 lg:px-8 mt-2 lg:mt-4">
                <p className="section-subhdr">Design Calculations & Draft Engineering</p>
                <ul className="list-disc space-y-0">
                  <li className="ml-4 list-item-text">Conduct structural analysis for wind loads, seismic loads, thermal stresses from high-temperature flue gases, and dead loads.</li>
                  <li className="ml-4 list-item-text">Create detailed CAD drawings, including the foundation, shell, lining, and attachments.</li>
                </ul>
              </div>
            </div>

            <div className="cellScope2 relative flex flex-col w-full bg-white">
              <Image
                src="/images/mechanical-projects/chimney-foundation.jpg"
                alt="boiler-installation-electrical-coordination"
                width={(550)}
                height={(250)}
                className="object-cover"
              />
              <div className="px-4 lg:px-8 mt-2 lg:mt-4">
                <p className="section-subhdr">Site Preparation and Foundation</p>
                <ul className="list-disc space-y-0">
                  <li className="list-disc ml-4 list-item-text">Clear the site and conduct geotechnical investigations to determine soil load capacity.</li>
                  <li className="list-disc ml-4 list-item-text">Build a reinforced concrete raft or pile foundation, ensuring it is deep enough to withstand wind and seismic forces.</li>
                </ul>
              </div>
            </div>

            <div className="cellScope3 relative flex flex-col w-full bg-white">
              <Image
                src="/images/mechanical-projects/chimney-inspection-commissioning.jpg"
                alt="boiler-installation-testing"
                width={(550)}
                height={(250)}
                className="object-cover"
              />
              <div className="px-4 lg:px-8 mt-2 lg:mt-4">
                <p className="section-subhdr">Inspection and Commissioning</p>
                <ul className="list-disc space-y-0">
                  <li className="list-disc ml-4 list-item-text">Non-destructive testing of concrete, weld inspections, and lining inspections.</li>
                  <li className="list-disc ml-4 list-item-text">Verify that the finished chimney meets all design specifications and emission control requirements.</li>
                  <li className="list-disc ml-4 list-item-text">Test the operational performance, including draft efficiency, before putting the chimney into service.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Recent Project Section */}
      <div className="relative w-10/12 mx-auto mt-10 bg-white">
        <p className="section-hdr">
          Some of Our Recent Projects
        </p>

        <div ref={recentProjContainer1Ref} className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 xl:mt-10 w-full ">
          <div className="cell1 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/chimney-proj-1.jpg"
              alt="Boiler Project 1"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Lorem Ipsum </p>
              <p className="caption">Lorem Ipsum</p>
              <p className="para-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </p>
            </div>
          </div>

          <div className="cell2 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/chimney-proj-2.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Lorem Ipsum </p>
              <p className="caption">Lorem Ipsum</p>
              <p className="para-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </p>
            </div>
          </div>

          <div className="cell3 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/chimney-proj-3.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Lorem Ipsum</p>
              <p className="caption">Lorem Ipsum</p>
              <p className="para-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </p>
            </div>
          </div>

          <div className="cell4 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/chimney-proj-4.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Lorem Ipsum</p>
              <p className="caption">Lorem Ipsum</p>
              <p className="para-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </p>
            </div>
          </div>
        </div>

        {/* <div ref={recentProjContainer2Ref} className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 my-8 2xl:mt-10 ">
          <div className="cell5 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/boiler-proj2.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">BATA India</p>
              <p className="caption">West Bengal</p>
              <p className="para-text">
                Installed Forbes Marshall make 4 TPH Oil fired IBR boiler.
              </p>
            </div>
          </div>

          <div className="cell6 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/boiler-steam-proj4.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Kaaiser Oil</p>
              <p className="caption">West Bengal</p>
              <p className="para-text">
                Installed of Thermax’make 6TPH IBR Steam Boiler and 10 Lac Kcal TF Heater with its Pipeline.
              </p>
            </div>
          </div>

          <div className="cell7 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/Thermic-Heater-proj3.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">XYZ Company</p>
              <p className="caption">India</p>
              <p className="para-text">
                Installed Thermax make two nos. Boilers along with chimney & ‘Thermic fluid line ,one no, ‘Thermax’ make High temperature T. F. heater (310 Deg C)
              </p>
            </div>
          </div>

          <div className="cell8 relative flex flex-col w-full bg-secondary">
            <Image
              src="/images/mechanical-projects/Thermic-Heater-proj3.jpg"
              alt="Boiler Project 2"
              width={(400)}
              height={(400)}
              className="object-cover"
            />
            <div className="px-4 lg:px-8 mt-2 lg:mt-4">
              <p className="section-subhdr">Lorem Ipsum</p>
              <p className="caption">Lorem Ipsum</p>
              <p className="para-text">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas interdum, orci at euismod dapibus, massa ante pharetra tellus, sed suscipit justo augue sit amet erat. Cras at nunc porta, lobortis est eget.
              </p>
            </div>
          </div>
        </div> */}
      </div>

      {/* Why Choose Us */}
      <div className="relative w-screen mt-10 bg-secondary">
        <div className="relative w-10/12 mx-auto py-10">
          <p className="section-hdr">Why Choose Our Mild Steel Chimneys?</p>

          <div ref={whyUsRef} className="grid grid-cols-1 md:grid-cols-3 mt-4 xl:mt-10 w-full ">
            <div className="cellWhyus1 relative flex flex-col p-4 lg:p-8 bg-white">
              <p className="para-text">
                Our industrial chimneys are engineered to enhance operational safety while ensuring efficient emission control. Whether you need a chimney for a small boiler unit or a large industrial plant, we deliver reliable, customized solutions that meet international quality standards.
              </p>
            </div>
            <div className="cellWhyus2 relative flex flex-col w-full bg-white">
              <Image
                src="/images/mechanical-projects/chimney-why-us.jpg"
                alt="Boiler Project 1"
                width={(600)}
                height={(400)}
                className="object-cover"
              />
            </div>
            <div className="cellWhyus3 relative flex flex-col p-4 lg:p-8 bg-white">
              <ul className="list-disc space-y-0">
                <li className="list-disc ml-4 list-item-text">High capacity.</li>
                <li className="list-disc ml-4 list-item-text">Cost-effective.</li>
                <li className="list-disc ml-4 list-item-text">Custom design & fabrication.</li>
                <li className="list-disc ml-4 list-item-text">Easy installation & maintenance.</li>
                <li className="list-disc ml-4 list-item-text">Long service life with anti-corrosion coatings.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}


