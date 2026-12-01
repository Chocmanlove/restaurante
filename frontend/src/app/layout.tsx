import type { Metadata } from "next";
import { Fraunces, Source_Sans_3 } from "next/font/google";
import { siteConfig } from "@/core/config/site.config";
import { MainLayout } from "@/layout/main-layout/main-layout";
import "@/styles/globals.css";

const fraunces = Fraunces({ subsets: ["latin"], variable: "--font-fraunces" });
const sourceSans = Source_Sans_3({ subsets: ["latin"], variable: "--font-source-sans" });

export const metadata: Metadata = {
  title: {
    default: `${siteConfig.name} | Cocina criolla peruana`,
    template: `%s | ${siteConfig.name}`,
  },
  description: siteConfig.description,
};

export default function RootLayout({ children }: LayoutProps<"/">) {
  return (
    <html lang="es" className={`${fraunces.variable} ${sourceSans.variable}`}>
      <body>
        <MainLayout>{children}</MainLayout>
      </body>
    </html>
  );
}
