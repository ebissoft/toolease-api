'use client';

import { useRef } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useGSAP } from '@gsap/react';
import {ReactLenis} from 'lenis/react';
import Image from 'next/image';

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger, useGSAP);

const projectPanels = [
  { 
    id: 1, 
    caption: 'Mechanical Projects',
    title: 'Green & Brown Field Project', 
    text_para_1: 'A Greenfield project refers to a venture where a company builds its operations from scratch on undeveloped land. This means there are no existing facilities, infrastructure, or buildings, giving the company the freedom to design and construct everything according to its specific needs and goals.',
    text_para_2: 'In contrast, a Brownfield project involves the redevelopment or improvement of existing facilities or infrastructure. These projects typically take place on sites that were previously developed and may have been used for industrial or commercial purposes.',
    imageUrl: '/images/mechanical-projects/Mechaniacl_greenfield_Brownfield_project-300x300.webp' 
  },
  { 
    id: 2, 
    caption: 'Mechanical Projects',
    title: 'Supply, Installation and Balance of Plant', 
    text_para_1: 'Supply, Installation, and Balance of Plant involve a comprehensive process ensuring efficient and effective operations. Supply includes procuring high-quality materials and machinery essential for production. Installation entails setting up the equipment, integrating it within the existing infrastructure, and ensuring all systems function correctly.',
    text_para_2: 'Balancing focuses on fine-tuning the plant operations, ensuring all components work harmoniously, maximizing efficiency, and minimizing downtime.',
    imageUrl: '/images/mechanical-projects/mechanical-bop.jpg' // Placeholder, update path
  },
  { 
    id: 3, 
    caption: 'Mechanical Projects',
    title: 'Utility & Process Piping', 
    text_para_1: 'We specialize in the design, fabrication, and installation of industrial utility and process pipelines. Our extensive experience and cutting-edge technology ensure that we deliver solutions that meet the highest standards of quality, safety, and efficiency.',
    text_para_2: 'We serve a diverse range of industries, including oil and gas, chemical processing, food and beverage, pharmaceuticals, and more.',
    imageUrl: '/images/mechanical-projects/mechanical-utility-pipeline.jpg' // Placeholder, update path
  },
  { 
    id: 4, 
    caption: 'Mechanical Projects',
    title: 'Installation Of Boiler', 
    text_para_1: 'We are committed to being your trusted partner in industrial boiler installation and supply. Let us help you power your operations with our reliable and innovative boiler solutions.we specialize in the supply and installation of high-efficiency industrial boilers tailored to meet the unique demands of various industries. ',
    text_para_2: 'With decades of experience and a commitment to quality, we provide solutions that ensure optimal performance, energy efficiency, and compliance with stringent safety standards.',
    imageUrl: '/images/mechanical-projects/mechanical-boiler-inst.jpg' // Placeholder, update path
  },
  { 
    id: 5, 
    caption: 'Mechanical Projects',
    title: 'Pollution Control Equipment', 
    text_para_1: 'Industrial pollution control equipment is essential for minimizing the environmental impact of manufacturing and production processes. These systems are designed to manage and reduce emissions of pollutants such as particulate matter, gases, and chemicals.',
    text_para_2: 'Advanced technologies like biofilters and activated carbon systems enhance efficiency in capturing and neutralizing harmful substances.',
    imageUrl: '/images/mechanical-projects/Pollution_control_system-1-250x250.webp' 
  },
  { 
    id: 6, 
    caption: 'Mechanical Projects',
    title: 'Mechanical Equipment Fabrication', 
    text_para_1: 'Mechanical equipment fabrication involves the design, creation, and assembly of machinery and components for various industrial applications.',
    text_para_2: '',
    imageUrl: '/images/mechanical-projects/Storage_tank_pressure_vessel-300x300.webp' 
  },
  { 
    id: 7, 
    caption: 'Mechanical Projects',
    title: 'Energy Saving Project', 
    text_para_1: 'An Energy Saving Project aims to enhance energy efficiency and reduce consumption in residential, commercial, and industrial settings.',
    text_para_2: 'By implementing innovative technologies and practices, the project focuses on optimizing energy use, lowering costs, and minimizing environmental impact.',
    imageUrl: '/images/mechanical-projects/Condensate_recovery_system-1-300x300.webp' 
  },
  { 
    id: 8, 
    caption: 'Mechanical Projects',
    title: 'Fire Fighting Equipment', 
    text_para_1: 'Supply and installation of industrial fire fighting instruments involve procuring and setting up advanced fire safety systems.This involves careful planning and integration with the existing infrastructure, ensuring compliance with safety standards and regulations.',
    text_para_2: 'Professional technicians oversee the installation, performing tests and adjustments to guarantee functionality. This comprehensive approach ensures the industrial facility is well-protected against fire hazards, safeguarding both personnel and property.',
    imageUrl: '/images/mechanical-projects/Fire_fighting_system-300x300.webp' 
  },
];

export default function Projects() {
  const containerRef = useRef<HTMLDivElement>(null);

  useGSAP(() => {
    // Wait for DOM + images to be ready
    gsap.delayedCall(0.1, () => {
      const panels = gsap.utils.toArray('.project-panel') as HTMLElement[];

      panels.forEach((panel, index) => {
        const isEven = index % 2 === 0;
        const textCard = panel.querySelector('.text-card-project') as HTMLElement;
        const imageCard = panel.querySelector('.image-card-project') as HTMLElement;

        // Reset initial state
        gsap.set([textCard, imageCard], { opacity: 0, xPercent: isEven ? -50 : 50 });

        // Create individual ScrollTrigger for each panel
        ScrollTrigger.create({
          trigger: panel,
          start: 'top 70%',
          once: true,
          onEnter: () => {
            gsap.to(textCard, {
              xPercent: 0,
              opacity: 1,
              duration: 1.2,
              ease: 'power3.out'
            });
            gsap.to(imageCard, {
              xPercent: 0,
              opacity: 1,
              duration: 1.2,
              ease: 'power3.out',
              delay: 0.2
            });
          }
        });
      });
    });
  }, { scope: containerRef });

  return (
    <ReactLenis root>
      <section ref={containerRef} className="main-container bg-secondary py-4">
        {projectPanels.map((panel, index) => {
          const isEven = index % 2 === 0;

          return (
            <div
              key={panel.id}
              className="project-panel"
            >
              {/* Text Card */}
                <div className={`text-card-project ${isEven ? 'order-1' : 'order-2'}`}>
                  <p className="caption uppercase tracking-widest text-accent">
                    {panel.caption}
                  </p>
                  <p className="title text-foreground">
                    {panel.title}
                  </p>
                  <p className="para-text">
                    {panel.text_para_1}
                  </p>
                  {panel.text_para_2 && (
                    <p className="para-text">
                      {panel.text_para_2}
                    </p>
                  )}
                </div>

                {/* Image Card */}
                <div
                  className={`image-card-project ${isEven ? 'order-2' : 'order-1'}`}
                >
                  <Image
                    src={panel.imageUrl}
                    alt={panel.title}
                    fill
                    className="object-cover transition-transform duration-1000 hover:scale-105"
                    sizes="(max-width: 960px) 100vw, 50vw"
                  />
                </div>
            </div>
          );
        })}
      </section>
    </ReactLenis>
  );
}







