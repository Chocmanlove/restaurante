import type { Metadata } from "next";
import { MenuPage } from "@/features/menu/pages/menu-page";

export const metadata: Metadata = {
  title: "Carta",
  description: "Entradas, platos de fondo y postres criollos de Rincón Criollo.",
};

export default function Page() {
  return <MenuPage />;
}
