import type { Metadata } from "next";
import { Geologica } from "next/font/google";
import { cn } from "@/lib/utils";
import "../../app/globals.css";
import { siteConfig } from "@/config/site";

import Header from "@/components/custom/Header";
import Footer from "@/components/custom/footer";

const geologica = Geologica({
  variable: "--font-geologica",
  subsets: ["latin"]
});

export const metadata: Metadata = {
  title: {
    default: siteConfig.name,
    template: `%s - ${siteConfig.name}`,
  },
  description: siteConfig.description,
  icons: {
    icon: "/favicon.ico",
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"></meta>
      </head>
      <body
        className={`${geologica.variable}  antialiased ${cn("max-w-screen-sm lg:w-screen min-h-screen")}`}
      >
        <Header />

        <main className="">
          {children}
        </main>

        <Footer />

      </body>
    </html>
  );
}
