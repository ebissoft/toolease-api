"use client";

import Hero from "./components/hero";
import OurRole from "./components/ourrole";
import DetailOne from "./components/detail_one";

export default function Page() {
  return (
    <>
    <div className="main-container">
      {/* Hero Section */}
      <Hero />

        {/* Our Role Section */}
        <OurRole />

        {/* Detail Section */}
        <DetailOne />
    </div>
      
    </>
  )
}
