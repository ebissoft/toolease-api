"use client";

import Link from 'next/link';

import ViewPortSize from '@/components/Viewport/getViewportSizeOnResize';

export default function Footer() {
  return (
    <>
      <div className="flex bg-footer-background pt-40 pb-16">
        <div className="lg:w-10/12 2xl:w-8/12 mx-auto flex">
          <div className="w-1/4 flex flex-col flex-1 ">
            <p className="section-hdr text-accent">About Us</p>
            <p className="text-footer-foreground mt-1">Corporate profile</p>
            <p className="text-footer-foreground mt-1">Our clients</p>
            <p className="text-footer-foreground mt-1">Our team</p>
            <p className="text-footer-foreground mt-1">Why choose us</p>

            <div className="w-1/2">
              <Link href="/about">
                <button className="mt-8"><span>Contact Us</span></button>
              </Link>
            </div>

          </div>

          <div className="w-1/2 flex flex-col flex-1">
            <p className="section-hdr text-accent">Services</p>
            <p className="text-footer-foreground mt-1">Boiler installation with balance of plant</p>
            <p className="text-footer-foreground mt-1">Industrial boiler chimney</p>
            <p className="text-footer-foreground mt-1">Operation and maintenance</p>
            <p className="text-footer-foreground mt-1">Pipeline erection</p>
            <p className="text-footer-foreground mt-1">Water treatment chemicals</p>
            <p className="text-footer-foreground mt-1">Air compressor</p>
          </div>

          <div className="w-1/4 flex justify-end ">
            <div className="flex flex-col">
              <p className="section-hdr text-accent">Quick info</p>
              <p className="text-footer-foreground mt-1">CSR activity</p>
              <p className="text-footer-foreground mt-1">Case studies</p>
              <p className="text-footer-foreground mt-1">Quality and commitment</p>
              <p className="text-footer-foreground mt-1">Environment and safety</p>
            </div>
          </div>
        </div>
      </div>

      <div className="flex gap-4 justify-center items-center bg-amber-50">
        <div className="w-6 h-6 flex items-center justify-center rounded-full bg-accent font-medium text-sm">
          <div className="block sm:hidden">xs</div>
          <div className="hidden sm:block md:hidden">sm</div>
          <div className="hidden md:block lg:hidden">md</div>
          <div className="hidden lg:block xl:hidden">lg</div>
          <div className="hidden xl:block 2xl:hidden">xl</div>
          <div className="hidden 2xl:block">2xl</div>
        </div>
        <div className="">
          <ViewPortSize />
        </div>
      </div>
    </>
  );
}