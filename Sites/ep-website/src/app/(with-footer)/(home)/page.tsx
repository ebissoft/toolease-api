
import Hero from "./hero";
import HeroMobile from "./hero-mobile";
import CoreCompetence from "./core-competence";
import CoreCompetenceMobile from "./core-competence-mobile";
import WhatWeDo from "./what-we-do";
import WhatWeDoMobile from "./what-we-do-mobile";
import Statistics from "./statistics";
import StatisticsMobile from "./statistics-mobile";
import Pickup from "./pickup";
import PickupMobile from "./pickup-mobile";

export default function Home() {
  return (
    <>
    {/* Mobile version */}
    <div className="block lg:hidden ">
      <div className="main-container-mobile">
        <HeroMobile />
          <CoreCompetenceMobile />
          <WhatWeDoMobile />
          <PickupMobile />
          <StatisticsMobile />
      </div>
    </div>

    {/* Desktop Version */}
    <div className="hidden lg:block ">
      <div className="main-container">
        <Hero />
        <CoreCompetence />
        <WhatWeDo />
        <Pickup />
        <Statistics />
      </div>
    </div>
    </>
  );
}
