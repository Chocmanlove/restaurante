import type { Metadata } from "next";
import { AboutPage } from "@/features/about/pages/about-page";

export const metadata: Metadata = {
  title: "Nuestra historia",
  description: "La historia, misión, visión y valores de Rincón Criollo, cocina peruana desde 2015.",
};

export default function Page() {
  return <AboutPage />;
}
