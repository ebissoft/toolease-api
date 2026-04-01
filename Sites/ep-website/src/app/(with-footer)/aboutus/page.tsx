
import Hero from "./hero";
import About from "./about";
import Ceodesk from "./ceodesk";

export default function Aboutus() {
  return (
    <>
      {/* Mobile version */}


      {/* Desktop version */}
      <div className="hiden lg:block">
        <Hero />
        <About />
        <Ceodesk />
    </div>
    </>
  );
}