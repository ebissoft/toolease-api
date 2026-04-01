"use client";
import { useEffect } from "react";

export default function EventCatcher() {
  useEffect(() => {
    // Handle mouse wheel
    const onWheel = (e: WheelEvent) => {
      if (e.deltaY < 0) {
        console.log("Scroll Up");
      } else if (e.deltaY > 0) {
        console.log("Scroll Down");
      }
      e.preventDefault(); // block default scrolling if you want
    };

    // Handle arrow keys
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === "ArrowUp") {
        console.log("Key Up");
        e.preventDefault();
      }
      if (e.key === "ArrowDown") {
        console.log("Key Down");
        e.preventDefault();
      }
    };

    // Register listeners
    window.addEventListener("wheel", onWheel, { passive: false });
    window.addEventListener("keydown", onKeyDown);

    // Cleanup
    return () => {
      window.removeEventListener("wheel", onWheel);
      window.removeEventListener("keydown", onKeyDown);
    };
  }, []);

  return (
    <div className="relative h-[calc(100dvh-6rem)] top-20 overflow-hidden bg-secondary">
      <div className="absolute w-1/4 h-60 mx-auto top-1/2 left-0 right-0 transform -translate-y-1/2 flex flex-col justify-center items-center border border-accent">
        <h1 className="font-bold text-3xl">&#10071;</h1>
        <p className="caption mt-8">Content Not Available.</p>
        <p className="para-text">Please provide content.</p>
      </div>
    </div>
  );
}