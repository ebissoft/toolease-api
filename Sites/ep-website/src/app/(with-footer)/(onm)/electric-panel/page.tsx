import Hero from "./hero";
import EcpSpec from "./ecp-spec";

export default function Aboutus() {
  return (
    <>
      {/* Mobile version */}


      {/* Desktop version */}
      <div className="hiden lg:block">
        <Hero />
        <EcpSpec />
    </div>
    </>
  );
}