import { UtilityProcessPiping, BoilerInstallation, IndustrialChimney, PressureVessel } from "./links";
import { BoilerOperation, ChillerOperation, HvacOperation, ElectricPanel } from "./links";
import { WaterTreatmentPlant, WtpChemicals, WtpOverhauling, WtpSpares } from "./links";
import { Briquette, BiofuelGallery } from "./links";
import { BoilerMaintenance, ChillerPlantMaintenance, HvacMaintenance, WtpMaintenance, ChimneyMaintenance } from "./links";
 
export const mnuProject: { id: number; title: string; href: string; description: string }[] = [
  
  {
    id: 1,
    title: "Boiler Installation and BOP",
    href: BoilerInstallation,
    description:
      "IBR and Non IBR boiler installation with balance of plant.",
  },
  {
    id: 2,
    title: "Industrial Chimney",
    href: IndustrialChimney,
    description:
      "Supply and installation of industrial boiler chimneys.",
  },
  {
    id: 3,
    title: "Pipeline Erection",
    href: UtilityProcessPiping,
    description: "Design, fabrication and erection, both IBR and non IBR.",
  },
  {
    id: 4,
    title: "Pressure Vessel",
    href: PressureVessel,
    description:
      "Lorem ipsum dolor sit amet.",
  },
]

export const mnuONM: { id: number; title: string; href: string; description: string }[] = [
  {
    id: 1,
    title: "Boiler",
    href: BoilerOperation,
    description:
      "1st Class IBR approved Boiler Operation & Maintenance service provider.",
  },
  {
    id: 2,
    title: "Chiller",
    href: ChillerOperation,
    description:
      "Operation & Maintenance service of Chiller plants.",
  },
  {
    id: 3,
    title: "HVAC",
    href: HvacOperation,
    description:
      "Operation & Maintenance service of HVAC systems for last 15 years.",
  },
  {
    id: 4,
    title: "Electric Control Panel",
    href: ElectricPanel,
    description: "Fabrication and installation of Electrical & Instrumentation Control Panels.",
  },
]

export const mnuWater: { id: number; title: string; href: string; description: string }[] = [
  {
    id: 1,
    title: "Water Treatment Plant",
    href: WaterTreatmentPlant,
    description:
      "highest quality water for crucial applications in industrial processes.",
  },
  {
    id: 2,
    title: "WTP Chemicals",
    href: WtpChemicals,
    description:
      "Chemicals include treatment for cooling water, boiler water, and fireside.",
  },
  {
    id: 3,
    title: "WTP Overhauling",
    href: WtpOverhauling,
    description:
      "Water treatment plant maintenance and service.",
  },
  {
    id: 4,
    title: "WTP Spares",
    href: WtpSpares,
    description: "Water Treatment Plant Spares, Resin and Media.",
  },
]

export const mnuBiofuel: { id: number; title: string; href: string; description: string }[] = [
  {
    id: 1,
    title: "Biomass Briquettes",
    href: Briquette,
    description:
      "Biomass Briquettes, an alternate to fossil fuel at affordable price.",
  },
  {
    id: 2,
    title: "Biofuel Gallery",
    href: BiofuelGallery,
    description:
      "Explore our biofuel plant.",
  },
]    

export const mnuMaintenance: { id: number; title: string; href: string; description: string }[] = [
  {
    id: 1,
    title: "Boiler",
    href: BoilerMaintenance,
    description:
      "Biomass Briquettes, an alternate to fossil fuel at affordable price.",
  },
  {
    id: 2,
    title: "Chiller Plant",
    href: ChillerPlantMaintenance,
    description:
      "Explore our biofuel plant.",
  },
  {
    id: 3,
    title: "Chimney Repair & Painting",
    href: ChimneyMaintenance,
    description:
      "Explore our biofuel plant.",
  },
  {
    id: 4,
    title: "WTP",
    href: WtpMaintenance,
    description:
      "Explore our biofuel plant.",
  },
  {
    id: 5,
    title: "HVAC",
    href: HvacMaintenance,
    description:
      "Explore our biofuel plant.",
  },

]  

