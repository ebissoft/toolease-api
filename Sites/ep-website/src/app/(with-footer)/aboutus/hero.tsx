"use client"

import { useRef } from "react"
import Image from "next/image";
import Link from "next/link";
import { gsap } from "gsap";
import { useGSAP } from "@gsap/react";

gsap.registerPlugin(useGSAP);

import heroImg from "../../../../public/images/about/about-hero.png";
import { section } from "framer-motion/client";

export default function Hero() {
  return (
    <section className="container-hero-landing">
      <div className="absolute inset-0">
        <Image
          src={heroImg}
          alt="Hero Image"
          className="objet-cover"
          width={1920}
          height={970}
        />
      </div>
    </section>
  );
}